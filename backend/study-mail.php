<?php
function studySendNext(PDO $db,$mailId=null){
    $config=studyMailConfig();if(!$config)return ['message'=>'Configure SMTP before sending queued emails.','sent'=>false];
    $db->beginTransaction();
    if($mailId!==null){$stmt=$db->prepare("SELECT * FROM app_mail WHERE status='Queued' AND id=? FOR UPDATE");$stmt->execute([$mailId]);$row=$stmt->fetch();}
    else $row=$db->query("SELECT * FROM app_mail WHERE status='Queued' ORDER BY id LIMIT 1 FOR UPDATE")->fetch();
    if(!$row){$db->commit();return ['message'=>'No queued email.','sent'=>false];}
    $stmt=$db->prepare("UPDATE app_mail SET status='Sending',attempts=attempts+1,last_error=NULL WHERE id=?");$stmt->execute([$row['id']]);$db->commit();
    $profile=$db->prepare('SELECT Company_Email,Personal_Email FROM tbl_emp_info WHERE Employee_ID=?');$profile->execute([$row['employee_id']]);$profiles=$profile->fetchAll();
    $email=count($profiles)===1?trim($profiles[0]['Company_Email']?:$profiles[0]['Personal_Email']??''):'';
    $valid=filter_var($email,FILTER_VALIDATE_EMAIL) && $email===$row['recipient'];
    if($row['kind']!=='payslip'){
        $stmt=$db->prepare('SELECT * FROM app_verified_email WHERE employee_id=? AND email=?');$stmt->execute([$row['employee_id'],$row['recipient']]);$verification=$stmt->fetch();
        $valid=$valid && $verification && $verification['token_hash'] && $verification['expires_at']>date('Y-m-d H:i:s');
    }
    if(!$valid){$stmt=$db->prepare("UPDATE app_mail SET status='Cancelled',last_error='Recipient changed or email verification expired.' WHERE id=?");$stmt->execute([$row['id']]);return ['message'=>'Email cancelled: recipient changed or verification expired.','sent'=>false];}
    $result=studyPython('mail_worker.py',['config'=>$config,'recipient'=>$row['recipient'],'subject'=>$row['subject'],'body'=>$row['body'],'message_id'=>'<terpho-'.$row['id'].'@'.(parse_url($config['base_url'],PHP_URL_HOST)?:'localhost').'>']);
    if(!empty($result['ok'])){
        $stmt=$db->prepare("UPDATE app_mail SET status='Sent',sent_at=? WHERE id=?");$stmt->execute([date('Y-m-d H:i:s'),$row['id']]);studyAudit($db,'email_sent',$row['employee_id'],(string)$row['id']);return ['message'=>'One email was accepted by the SMTP server.','sent'=>true];
    }
    $stmt=$db->prepare("UPDATE app_mail SET status='Failed',last_error=? WHERE id=?");$stmt->execute([$result['message'],$row['id']]);return ['message'=>$result['message'],'sent'=>false];
}
