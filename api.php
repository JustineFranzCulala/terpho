<?php
require __DIR__.'/config/database.php';
appAuth();
$db=(new Database())->getConnection();
try {
    $action=$_GET['action'] ?? 'modules';
    $identity=$db->prepare('SELECT role, employee_id FROM app_admin WHERE id=?');
    $identity->execute([$_SESSION['admin_id']]);$identity=$identity->fetch();
    if(!$identity) appJson(['message'=>'Please sign in again.'],401);
    $isAdmin=$identity['role']==='admin';
    // Read-only requests do not change session state. Release PHP's per-session
    // lock before record queries so parallel dashboard/table reads can proceed.
    if($_SERVER['REQUEST_METHOD']==='GET') session_write_close();
    if(strpos($action,'study_')===0) require __DIR__.'/backend/study-api.php';
    $userTables=['tbl_emp_info','tbl_attendance','tbl_payslip'];
    if($action==='users') {
        if(!$isAdmin) appJson(['message'=>'Administrator access required.'],403);
        if($_SERVER['REQUEST_METHOD']==='GET') {
            $employees=$db->query("SELECT Employee_ID,MAX(First_Name) AS First_Name,MAX(Last_Name) AS Last_Name FROM tbl_emp_info WHERE Employee_ID IS NOT NULL AND TRIM(Employee_ID)<>'' GROUP BY Employee_ID HAVING COUNT(*)=1 ORDER BY Last_Name,First_Name,Employee_ID")->fetchAll();
            appJson(['users'=>$db->query("SELECT id,username,employee_id FROM app_admin WHERE role='user' ORDER BY username")->fetchAll(),'employees'=>$employees]);
        }
        if($_SERVER['REQUEST_METHOD']!=='POST') appJson(['message'=>'Method not allowed.'],405);
        $data=json_decode(file_get_contents('php://input'),true) ?: [];
        $username=trim($data['username'] ?? '');$employee=trim($data['employee_id'] ?? '');
        if(!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/',$username)) appJson(['message'=>'Username must be 3-50 letters, numbers, dots, hyphens, or underscores.'],422);
        if($employee!=='') {
            $check=$db->prepare('SELECT COUNT(*) FROM tbl_emp_info WHERE Employee_ID=?');$check->execute([$employee]);
            $matches=(int)$check->fetchColumn();
            if($matches===0) appJson(['message'=>'This Employee ID does not exist. Create the employee under Employee records first, select an existing employee, or choose No employee linked.'],422);
            if($matches!==1) appJson(['message'=>'Multiple employee profiles share this Employee ID. Correct the duplicate IDs under Employee records before linking a login.'],422);
            $check=$db->prepare('SELECT COUNT(*) FROM app_admin WHERE employee_id=? AND id<>?');$check->execute([$employee,$data['id'] ?? 0]);
            if($check->fetchColumn()) appJson(['message'=>'That employee is already linked to a login.'],422);
        }
        $password=$data['password'] ?? '';
        if((!isset($data['id']) || $password!=='') && strlen($password)<10) appJson(['message'=>'Use a password with at least 10 characters.'],422);
        $check=$db->prepare('SELECT COUNT(*) FROM app_admin WHERE username=? AND id<>?');$check->execute([$username,$data['id'] ?? 0]);
        if($check->fetchColumn()) appJson(['message'=>'That username is already in use.'],422);
        if(isset($data['id'])) {
            $stmt=$db->prepare("UPDATE app_admin SET username=?,employee_id=?".($password!==''?',password_hash=?':'')." WHERE id=? AND role='user'");
            $params=[$username,$employee===''?null:$employee];if($password!=='')$params[]=password_hash($password,PASSWORD_DEFAULT);$params[]=$data['id'];$stmt->execute($params);
        } else {
            $stmt=$db->prepare("INSERT INTO app_admin(username,password_hash,role,employee_id) VALUES (?,?,'user',?)");$stmt->execute([$username,password_hash($password,PASSWORD_DEFAULT),$employee===''?null:$employee]);
        }
        appJson(['message'=>'User login saved.']);
    }
    if ($action==='logout' && $_SERVER['REQUEST_METHOD']==='POST') { $_SESSION=[];session_destroy();appJson(['message'=>'Signed out.']); }
    if ($action==='password' && $_SERVER['REQUEST_METHOD']==='POST') {
        $data=json_decode(file_get_contents('php://input'),true) ?: [];
        $stmt=$db->prepare('SELECT password_hash FROM app_admin WHERE id=?');$stmt->execute([$_SESSION['admin_id']]);
        if(!password_verify($data['current'] ?? '',$stmt->fetchColumn())) appJson(['message'=>'Current password is incorrect.'],422);
        if(strlen($data['password'] ?? '')<10) appJson(['message'=>'Use at least 10 characters.'],422);
        $stmt=$db->prepare('UPDATE app_admin SET password_hash=? WHERE id=?');$stmt->execute([password_hash($data['password'],PASSWORD_DEFAULT),$_SESSION['admin_id']]);
        session_regenerate_id(true);
        appJson(['message'=>'Password updated.']);
    }
    if ($action==='notifications') {
        if ($_SERVER['REQUEST_METHOD']!=='GET') appJson(['message'=>'Method not allowed.'],405);
        if($isAdmin || empty($identity['employee_id'])) appJson(['notifications'=>[]]);
        $stmt=$db->prepare('SELECT id,message,created_at,read_at FROM app_notifications WHERE employee_id=? ORDER BY id DESC LIMIT 20');
        $stmt->execute([$identity['employee_id']]);
        appJson(['notifications'=>$stmt->fetchAll()]);
    }
    if ($action==='notifications_read') {
        if ($_SERVER['REQUEST_METHOD']!=='POST') appJson(['message'=>'Method not allowed.'],405);
        if($isAdmin || empty($identity['employee_id'])) appJson(['message'=>'No employee notifications to mark as read.'],403);
        $data=json_decode(file_get_contents('php://input'),true);
        $ids=[];
        foreach(is_array($data['ids']??null)?$data['ids']:[] as $id){$validId=filter_var($id,FILTER_VALIDATE_INT);if($validId!==false && $validId>0)$ids[$validId]=$validId;}
        $ids=array_values($ids);
        if(!$ids) appJson(['message'=>'Select at least one notification.'],422);
        $marks=implode(',',array_fill(0,count($ids),'?'));
        $stmt=$db->prepare("UPDATE app_notifications SET read_at=CURRENT_TIMESTAMP WHERE employee_id=? AND read_at IS NULL AND id IN ($marks)");
        $stmt->execute(array_merge([$identity['employee_id']],$ids));
        appJson(['message'=>'Notifications marked as read.']);
    }
    if ($action==='distribute_payslip') {
        if(!$isAdmin) appJson(['message'=>'Administrator access required.'],403);
        if($_SERVER['REQUEST_METHOD']!=='POST') appJson(['message'=>'Method not allowed.'],405);
        $data=json_decode(file_get_contents('php://input'),true);
        if(!is_array($data)) appJson(['message'=>'Invalid payslip distribution request.'],400);
        $payslipId=filter_var($data['id'] ?? null,FILTER_VALIDATE_INT);
        if(!$payslipId || $payslipId<1) appJson(['message'=>'A valid payslip ID is required.'],422);
        $stmt=$db->prepare('SELECT Employee_ID FROM tbl_payslip WHERE id=?');
        $stmt->execute([$payslipId]);$employeeId=$stmt->fetchColumn();
        if(!$employeeId) appJson(['message'=>'Payslip not found.'],404);
        $stmt=$db->prepare("SELECT COUNT(*) FROM app_admin WHERE role='user' AND employee_id=?");
        $stmt->execute([$employeeId]);
        if(!$stmt->fetchColumn()) appJson(['message'=>'This employee does not have a linked portal login, so the payslip cannot be delivered.'],422);
        $message='A new payslip is available in My Payslips.';
        $stmt=$db->prepare('INSERT INTO app_notifications (employee_id,payslip_id,message) VALUES (?,?,?) ON DUPLICATE KEY UPDATE message=VALUES(message),created_at=CURRENT_TIMESTAMP,read_at=NULL');
        $stmt->execute([$employeeId,$payslipId,$message]);
        appJson(['message'=>'Payslip notification sent or refreshed for '.$employeeId.'.']);
    }
    if ($action==='distribute_all_payslips') {
        if(!$isAdmin) appJson(['message'=>'Administrator access required.'],403);
        if($_SERVER['REQUEST_METHOD']!=='POST') appJson(['message'=>'Method not allowed.'],405);
        require_once __DIR__.'/backend/study-functions.php';
        require_once __DIR__.'/backend/study-mail.php';
        $config=studyMailConfig();
        if(!$config) appJson(['message'=>'Configure Gmail SMTP in Email delivery before sending payslips.'],422);
        $payslips=$db->query('SELECT * FROM tbl_payslip')->fetchAll();
        $emailed=0;$notified=0;$skipped=0;$failed=0;$employees=[];
        $loginCheck=$db->prepare("SELECT COUNT(*) FROM app_admin WHERE role='user' AND employee_id=?");
        $insert=$db->prepare('INSERT INTO app_notifications (employee_id,payslip_id,message) VALUES (?,?,?) ON DUPLICATE KEY UPDATE message=VALUES(message),created_at=CURRENT_TIMESTAMP,read_at=NULL');
        $message='A new payslip is available in My Payslips.';
        foreach($payslips as $payslip){
            $employeeId=trim((string)($payslip['Employee_ID']??''));
            if($employeeId===''){$skipped++;continue;}
            $loginCheck->execute([$employeeId]);
            if(!(int)$loginCheck->fetchColumn()){$skipped++;continue;}
            $insert->execute([$employeeId,(int)$payslip['id'],$message]);
            $notified++;

            $profile=$db->prepare('SELECT Employee_ID,First_Name,Last_Name,Company_Email,Personal_Email FROM tbl_emp_info WHERE Employee_ID=?');
            $profile->execute([$employeeId]);$person=$profile->fetch();
            $email=trim(($person['Company_Email']??'')?:($person['Personal_Email']??''));
            if(!$person || !filter_var($email,FILTER_VALIDATE_EMAIL)){
                $skipped++;
                continue;
            }
            $html='<h2>Terpho International, Inc.</h2><h3>Payslip</h3><p>'.htmlspecialchars(trim(($person['First_Name']??'').' '.($person['Last_Name']??'')),ENT_QUOTES).'</p><table>';
            foreach($payslip as $key=>$value){
                if($value!==null && $key!=='id'){
                    $html.='<tr><th style="text-align:left;padding:6px">'.htmlspecialchars(str_replace('_',' ',$key),ENT_QUOTES).'</th><td>'.htmlspecialchars((string)$value,ENT_QUOTES).'</td></tr>';
                }
            }
            $html.='</table><p>Prepared and reviewed by HR. For questions, contact your HR department.</p>';
            $mailId=studyQueue($db,$employeeId,$email,'Terpho payslip - '.($payslip['Payroll_ID']??$payslip['id']),$html,'payslip',(int)$payslip['id']);
            studyAudit($db,'payslip_queued',$employeeId,(string)$payslip['id']);
            $delivery=studySendNext($db,$mailId);
            if(!empty($delivery['sent'])){$emailed++;$employees[$employeeId]=true;}
            else {$failed++;}
        }
        appJson([
            'message'=>$emailed.' payslip email(s) sent through Gmail, '.$notified.' portal notification(s) sent, '.$failed.' failed, '.$skipped.' skipped.',
            'sent'=>$emailed,
            'notified'=>$notified,
            'failed'=>$failed,
            'skipped'=>$skipped,
            'employees'=>count($employees)
        ]);
    }
    $tables=array_values(array_filter($db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN),function($name){return preg_match('/^tbl[a-z_0-9]*$/i',$name);}));
    if(!$isAdmin) $tables=array_values(array_intersect($tables,$userTables));
    if ($action==='modules') {
        $modules=[];
        foreach($tables as $table) $modules[]=['table'=>$table,'name'=>ucwords(str_replace('_',' ',preg_replace('/^tbl_?/','',$table)))];
        if(!$isAdmin) {
            $labels=['tbl_emp_info'=>'My profile','tbl_attendance'=>'My attendance','tbl_payslip'=>'My payslips','tbl_leave_request'=>'My leave records'];
            foreach($modules as &$module)$module['name']=$labels[$module['table']];
            unset($module);
        }
        appJson(['modules'=>$modules,'username'=>$_SESSION['username'],'csrf'=>$_SESSION['csrf'],'role'=>$identity['role'],'linked'=>!empty($identity['employee_id'])]);
    }
    $table=$_GET['table'] ?? '';
    if (!in_array($table,$tables,true)) appJson(['message'=>'Unknown module.'],404);
    if(!$isAdmin && $_SERVER['REQUEST_METHOD']!=='GET') appJson(['message'=>'Your records are read-only. Contact your administrator for changes.'],403);
    $schema=$db->query("DESCRIBE `$table`")->fetchAll();
    $fields=[];$primary=null;
    foreach($schema as $column) {
        if ($column['Key']==='PRI') $primary=$column['Field'];
        if (preg_match('/password/i',$column['Field']) || preg_match('/blob|binary/i',$column['Type'])) continue;
        $fields[]=['name'=>$column['Field'],'type'=>$column['Type'],'nullable'=>$column['Null']==='YES','required'=>$column['Null']==='NO' && $column['Default']===null && $column['Extra']!=='auto_increment','auto'=>$column['Extra']==='auto_increment'];
    }
    $names=array_column($fields,'name');
    $select=implode(',',array_map(function($name){return "`$name`";},$names));
    if ($_SERVER['REQUEST_METHOD']==='GET') {
        $page=max(1,(int)($_GET['page'] ?? 1));$offset=($page-1)*25;
        $query=trim($_GET['q'] ?? '');$params=[];$conditions=[];
        if(!$isAdmin) { $conditions[]='Employee_ID=?';$params[]=$identity['employee_id'] ?? ''; if(empty($identity['employee_id']))$conditions[]='1=0'; }
        if($query!=='') { $conditions[]='('.implode(' OR ',array_map(function($name){return "CAST(`$name` AS CHAR) LIKE ?";},$names)).')';$params=array_merge($params,array_fill(0,count($names),'%'.$query.'%')); }
        $where=$conditions?' WHERE '.implode(' AND ',$conditions):'';
        $count=$db->prepare("SELECT COUNT(*) FROM `$table`$where");$count->execute($params);
        $order=$primary ? " ORDER BY `$primary` DESC" : '';
        $stmt=$db->prepare("SELECT $select FROM `$table`$where$order LIMIT 25 OFFSET $offset");$stmt->execute($params);
        $pageRecords=$stmt->fetchAll();
        $response=['fields'=>$fields,'primary'=>$primary,'records'=>$pageRecords,'total'=>(int)$count->fetchColumn(),'page'=>$page];
        if($isAdmin && $table==='tbl_payslip' && $pageRecords) {
            $ids=array_column($pageRecords,$primary);
            $marks=implode(',',array_fill(0,count($ids),'?'));
            $stmt=$db->prepare("SELECT payslip_id FROM app_notifications WHERE payslip_id IN ($marks)");
            $stmt->execute($ids);
            $response['distributed_payslips']=array_map('intval',$stmt->fetchAll(PDO::FETCH_COLUMN));
        }
        appJson($response);
    }
    if ($_SERVER['REQUEST_METHOD']!=='POST') appJson(['message'=>'Method not allowed.'],405);
    $data=json_decode(file_get_contents('php://input'),true);
    if(!is_array($data)) appJson(['message'=>'Invalid form data.'],400);
    if($action==='delete') {
        if(!$primary || !isset($data['id'])) appJson(['message'=>'A record ID is required.'],400);
        if($table==='tbl_emp_info'){
            $db->beginTransaction();
            $stmt=$db->prepare("SELECT Employee_ID FROM tbl_emp_info WHERE `$primary`=? FOR UPDATE");$stmt->execute([$data['id']]);$employeeId=$stmt->fetchColumn();
            if($employeeId===false){$db->rollBack();appJson(['message'=>'Employee record was already removed.'],404);}
            $uniqueEmployee=false;
            if($employeeId!==null && $employeeId!==''){
                $stmt=$db->prepare('SELECT COUNT(*) FROM tbl_emp_info WHERE Employee_ID=?');$stmt->execute([$employeeId]);$uniqueEmployee=(int)$stmt->fetchColumn()===1;
            }
            $stmt=$db->prepare("DELETE FROM tbl_emp_info WHERE `$primary`=?");$stmt->execute([$data['id']]);
            $deletedPayslips=0;
            $deletedLogins=0;
            if($uniqueEmployee){
                $stmt=$db->prepare("SELECT id FROM app_admin WHERE role='user' AND employee_id=? FOR UPDATE");$stmt->execute([$employeeId]);$loginIds=$stmt->fetchAll(PDO::FETCH_COLUMN);
                if($loginIds){
                    $marks=implode(',',array_fill(0,count($loginIds),'?'));
                    $stmt=$db->prepare("DELETE FROM app_admin WHERE role='user' AND id IN ($marks)");$stmt->execute($loginIds);$deletedLogins=$stmt->rowCount();
                }
                $stmt=$db->prepare('SELECT id FROM tbl_payslip WHERE Employee_ID=? FOR UPDATE');$stmt->execute([$employeeId]);$payslipIds=$stmt->fetchAll(PDO::FETCH_COLUMN);
                if($payslipIds){
                    $marks=implode(',',array_fill(0,count($payslipIds),'?'));
                    $stmt=$db->prepare("DELETE FROM app_notifications WHERE payslip_id IN ($marks)");$stmt->execute($payslipIds);
                    $stmt=$db->prepare('DELETE FROM tbl_payslip WHERE Employee_ID=?');$stmt->execute([$employeeId]);$deletedPayslips=$stmt->rowCount();
                }
            }
            $db->commit();
            appJson(['message'=>'Employee record deleted; '.$deletedLogins.' linked login(s), '.$deletedPayslips.' associated payslip record(s), and their in-app payslip notifications deleted. Payroll periods were kept.']);
        }
        if($table==='tbl_attendance'){
            require_once __DIR__.'/backend/study-functions.php';
            $db->beginTransaction();
            $stmt=$db->prepare('SELECT * FROM tbl_attendance WHERE id=? FOR UPDATE');$stmt->execute([$data['id']]);$attendance=$stmt->fetch();
            if(!$attendance){$db->rollBack();appJson(['message'=>'Attendance record was already removed.'],404);}
            $stmt=$db->prepare('SELECT * FROM app_clock WHERE attendance_id=? FOR UPDATE');$stmt->execute([$data['id']]);$clocks=$stmt->fetchAll();
            studyAudit($db,'attendance_deleted',$attendance['Employee_ID'],json_encode(['attendance'=>$attendance,'clocks'=>$clocks]));
            $stmt=$db->prepare('DELETE FROM app_clock WHERE attendance_id=?');$stmt->execute([$data['id']]);
            $stmt=$db->prepare('DELETE FROM tbl_attendance WHERE id=?');$stmt->execute([$data['id']]);
            $db->commit();appJson(['message'=>'Attendance and linked clock record deleted.']);
        }
        $stmt=$db->prepare("DELETE FROM `$table` WHERE `$primary`=?");$stmt->execute([$data['id']]);appJson(['message'=>'Record deleted.']);
    }
    if($action!=='save') appJson(['message'=>'Unknown action.'],400);
    $values=[];
    foreach($fields as $field) {
        $name=$field['name'];if($field['auto'] || !array_key_exists($name,$data['values'] ?? [])) continue;
        $value=$data['values'][$name];
        if(!is_scalar($value) && $value!==null) appJson(['message'=>'Invalid field value.'],422);
        if($field['required'] && ($value==='' || $value===null)) appJson(['message'=>str_replace('_',' ',$name).' is required.'],422);
        $values[$name]=$value==='' && $field['nullable'] ? null : $value;
    }
    if(!$values) appJson(['message'=>'Enter record details.'],422);
    $assign=implode(',',array_map(function($name){return "`$name`=?";},array_keys($values)));
    if(isset($data['id'])) {
        if(!$primary) appJson(['message'=>'This module has no editable record ID.'],422);
        $stmt=$db->prepare("UPDATE `$table` SET $assign WHERE `$primary`=?");$stmt->execute(array_merge(array_values($values),[$data['id']]));
    } else {
        $columns=implode(',',array_map(function($name){return "`$name`";},array_keys($values)));
        $marks=implode(',',array_fill(0,count($values),'?'));
        $stmt=$db->prepare("INSERT INTO `$table` ($columns) VALUES ($marks)");$stmt->execute(array_values($values));
    }
    appJson(['message'=>'Record saved.']);
} catch(PDOException $e) {
    if($db->inTransaction())$db->rollBack();
    error_log($e->getMessage());
    appJson(['message'=>'Unable to save or load this record. Check field formats and linked record IDs.'],422);
}
