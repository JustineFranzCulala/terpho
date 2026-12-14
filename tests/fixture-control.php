<?php
if(PHP_SAPI!=='cli')exit(1);
require __DIR__.'/../config/database.php';$db=(new Database())->getConnection();
$employee=$argv[2]??'';if(!preg_match('/^ST[0-9a-z]+$/',$employee))exit(2);
if(($argv[1]??'')==='correction'){
 $date=date('Y-m-d',strtotime('yesterday'));
 $stmt=$db->prepare('INSERT INTO tbl_emp_info(Employee_ID,First_Name,PicPath) VALUES (?,?,?)');$stmt->execute([$employee,'Temporary correction test','']);
 $stmt=$db->prepare('INSERT INTO tbl_attendance(Employee_ID,Log_In_Date,Log_In_Time) VALUES (?,?,?)');$stmt->execute([$employee,$date,'09:00:00']);$attendance=$db->lastInsertId();
 $stmt=$db->prepare('INSERT INTO app_clock(employee_id,work_date,time_in,attendance_id) VALUES (?,?,?,?)');$stmt->execute([$employee,$date,$date.' 09:00:00',$attendance]);$clock=$db->lastInsertId();
 $stmt=$db->prepare("INSERT INTO app_mail(employee_id,recipient,subject,body,kind,status,created_at) VALUES (?,'test@example.invalid','Fixture','','verification','Failed',?)");$stmt->execute([$employee,date('Y-m-d H:i:s')]);
 echo json_encode(['employee'=>$employee,'clock'=>$clock,'mail'=>$db->lastInsertId(),'time_out'=>$date.'T17:00']);exit;
}
if(($argv[1]??'')==='token'){
 $stmt=$db->prepare("SELECT body FROM app_mail WHERE employee_id=? AND kind='verification' ORDER BY id DESC LIMIT 1");$stmt->execute([$employee]);preg_match('/email_token=([a-f0-9]{64})/',$stmt->fetchColumn()?:'',$matches);echo $matches[1]??'';exit;
}
if(($argv[1]??'')==='cleanup'){
 foreach(['app_faces','app_clock','app_leave','app_verified_email','app_mail','app_audit'] as $table){$stmt=$db->prepare("DELETE FROM `$table` WHERE employee_id=?");$stmt->execute([$employee]);}
 foreach(['tbl_attendance','tbl_payslip','tbl_emp_info'] as $table){$stmt=$db->prepare("DELETE FROM `$table` WHERE Employee_ID IN (?,?)");$stmt->execute([$employee,$employee.'X']);}
}
