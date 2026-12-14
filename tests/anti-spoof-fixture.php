<?php
if(PHP_SAPI!=='cli')exit;
require __DIR__.'/../config/database.php';require __DIR__.'/../backend/study-functions.php';
$db=(new Database())->getConnection();$path=__DIR__.'/../storage/anti-spoof-fixture.json';
if(($argv[1]??'')==='cleanup'){
 if(!file_exists($path))exit;
 $fixture=json_decode(file_get_contents($path),true);$employee=$fixture['employee'];if(!preg_match('/^AS[a-f0-9]{8}$/',$employee)||!preg_match('/^spoof_test_[a-f0-9]{8}$/',$fixture['username']))throw new Exception('Invalid fixture identifier');
 foreach(['app_faces','app_clock','app_audit'] as $table){$stmt=$db->prepare("DELETE FROM `$table` WHERE employee_id=?");$stmt->execute([$employee]);}
 foreach(['tbl_attendance','tbl_emp_info'] as $table){$stmt=$db->prepare("DELETE FROM `$table` WHERE Employee_ID=?");$stmt->execute([$employee]);}
 $stmt=$db->prepare('DELETE FROM app_admin WHERE username=? AND employee_id=?');$stmt->execute([$fixture['username'],$employee]);unlink($path);echo "Temporary anti-spoof fixture removed.\n";exit;
}
if(file_exists($path))throw new Exception('Clean up the previous test fixture before starting another.');
$image='data:image/jpeg;base64,'.base64_encode(file_get_contents(__DIR__.'/../storage/spoof-tests/image_T1.jpg'));
$result=studyPython('face_worker.py',['image'=>$image,'require_live'=>true]);if(empty($result['ok']))throw new Exception($result['message']);
$suffix=bin2hex(random_bytes(4));$employee='AS'.$suffix;$username='spoof_test_'.$suffix;$password=bin2hex(random_bytes(16));
$db->beginTransaction();$stmt=$db->prepare('INSERT INTO tbl_emp_info(Employee_ID,First_Name,Last_Name,PicPath) VALUES (?,?,?,?)');$stmt->execute([$employee,'Temporary','Anti-spoof test','']);
$stmt=$db->prepare("INSERT INTO app_admin(username,password_hash,role,employee_id) VALUES (?,?,'user',?)");$stmt->execute([$username,password_hash($password,PASSWORD_DEFAULT),$employee]);
$stmt=$db->prepare('INSERT INTO app_faces(employee_id,encrypted_feature,enrolled_by,enrolled_at) VALUES (?,?,0,?)');$stmt->execute([$employee,studyCrypt($result['feature']),date('Y-m-d H:i:s')]);$db->commit();
file_put_contents($path,json_encode(['employee'=>$employee,'username'=>$username,'password'=>$password]),LOCK_EX);echo "Isolated anti-spoof fixture ready.\n";
