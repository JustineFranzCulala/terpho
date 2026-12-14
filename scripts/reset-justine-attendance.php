<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../config/database.php';
$db = (new Database())->getConnection();
$stmt = $db->prepare('SELECT id, employee_id FROM app_admin WHERE username = ?');
$stmt->execute(['justine']);
$users = $stmt->fetchAll();
if (count($users) !== 1 || trim((string)$users[0]['employee_id']) === '') {
    throw new RuntimeException('Expected one justine login with a linked employee.');
}
$employee = $users[0]['employee_id'];
$db->beginTransaction();
try {
    $rows = [];
    foreach (['app_clock'=>'employee_id', 'tbl_attendance'=>'Employee_ID'] as $table=>$column) {
        $stmt = $db->prepare("SELECT * FROM `$table` WHERE `$column` = ? FOR UPDATE");
        $stmt->execute([$employee]);
        $rows[$table] = $stmt->fetchAll();
    }
    $counts = array_map('count', $rows);
    if (!in_array('--apply', $argv, true)) {
        $db->rollBack();
        echo json_encode(['employee_id'=>$employee, 'records'=>$counts, 'dry_run'=>true], JSON_PRETTY_PRINT).PHP_EOL;
        exit;
    }
    $backup = __DIR__.'/../storage/justine-attendance-backup-'.date('Ymd-His').'-'.bin2hex(random_bytes(4)).'.json';
    $json = json_encode(['username'=>'justine', 'employee_id'=>$employee, 'created_at'=>date(DATE_ATOM), 'rows'=>$rows], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    if (file_put_contents($backup, $json, LOCK_EX) !== strlen($json)) {
        throw new RuntimeException('Backup failed; no records removed.');
    }
    foreach (['app_clock'=>'employee_id', 'tbl_attendance'=>'Employee_ID'] as $table=>$column) {
        $stmt = $db->prepare("DELETE FROM `$table` WHERE `$column` = ?");
        $stmt->execute([$employee]);
        if ($stmt->rowCount() !== $counts[$table]) throw new RuntimeException('Record count changed.');
        $stmt = $db->prepare("SELECT COUNT(*) FROM `$table` WHERE `$column` = ?");
        $stmt->execute([$employee]);
        if ((int)$stmt->fetchColumn() !== 0) throw new RuntimeException('Attendance reset verification failed.');
    }
    $stmt = $db->prepare('INSERT INTO app_audit(actor_id,event,employee_id,detail,created_at) VALUES (?,?,?,?,?)');
    $stmt->execute([$users[0]['id'], 'attendance_reset', $employee, json_encode(['requested_by'=>'justine', 'source'=>'local CLI maintenance', 'removed'=>$counts, 'backup'=>basename($backup)]), date('Y-m-d H:i:s')]);
    $db->commit();
    echo json_encode(['employee_id'=>$employee, 'removed'=>$counts, 'remaining'=>0, 'backup'=>$backup], JSON_PRETTY_PRINT).PHP_EOL;
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    throw $e;
}
