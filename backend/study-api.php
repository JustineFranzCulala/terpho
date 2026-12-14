<?php
require_once __DIR__.'/study-functions.php';
require_once __DIR__.'/liveness.php';
date_default_timezone_set('Asia/Manila');
set_time_limit(60);
$input=json_decode(file_get_contents('php://input'),true) ?: [];
$op=substr($action,6);
$employee=$isAdmin?trim($_GET['employee'] ?? $input['employee_id'] ?? ''):($identity['employee_id'] ?? '');
$now=date('Y-m-d H:i:s');
$adminOnly=function()use($isAdmin){if(!$isAdmin)appJson(['message'=>'Administrator access required.'],403);};
$postOnly=function(){if($_SERVER['REQUEST_METHOD']!=='POST')appJson(['message'=>'Use the form to submit this action.'],405);};
if($op==='dashboard'){
    $people=[];
    if($isAdmin)$people=$db->query('SELECT Employee_ID,First_Name,Last_Name FROM tbl_emp_info ORDER BY Last_Name,First_Name')->fetchAll();
    $face=false;$clock=null;$email=null;
    if($employee!==''){
        $stmt=$db->prepare('SELECT employee_id FROM app_faces WHERE employee_id=?');$stmt->execute([$employee]);$face=(bool)$stmt->fetch();
        $stmt=$db->prepare('SELECT * FROM app_clock WHERE employee_id=? AND (work_date=? OR time_out IS NULL) ORDER BY id DESC LIMIT 1');$stmt->execute([$employee,date('Y-m-d')]);$clock=$stmt->fetch() ?: null;
        $stmt=$db->prepare('SELECT email,verified_at FROM app_verified_email WHERE employee_id=?');$stmt->execute([$employee]);$email=$stmt->fetch() ?: null;
    }
    $clockSource=studyInternetTime();
    if($clock){
        $timeInEpoch=strtotime($clock['time_in']);
        $elapsed=$clock['time_out'] ? strtotime($clock['time_out'])-$timeInEpoch : (int)$clockSource['epoch']-$timeInEpoch;
        $elapsed=max(0,(int)$elapsed);
        $clock['regular_seconds']=min($elapsed,8*3600);
        $clock['overtime_seconds']=max(0,$elapsed-8*3600);
        $clock['regular_complete']=$elapsed>=8*3600;
    }
    appJson(['server_time'=>date(DATE_ATOM,(int)$clockSource['epoch']),'clock_source'=>$clockSource,'timezone'=>'Asia/Manila','employees'=>$people,'employee_id'=>$employee,'face_enrolled'=>$face,'clock'=>$clock,'email'=>$email,'settings'=>studySettings($db),'smtp_configured'=>(bool)studyMailConfig()]);
}
if($op==='settings'){
    $adminOnly();
    if($_SERVER['REQUEST_METHOD']==='GET')appJson(['settings'=>studySettings($db)]);
    $postOnly();
    $start=$input['shift_start']??'';$end=$input['shift_end']??'';$days=$input['workdays']??'';$grace=(int)($input['grace_minutes']??0);
    if(!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$start) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$end) || $start===$end || !preg_match('/^[1-7](,[1-7])*$/',$days) || $grace<0 || $grace>120)appJson(['message'=>'Enter valid shift times, workdays (1=Monday through 7=Sunday), and a grace period of 0-120 minutes.'],422);
    $stmt=$db->prepare('UPDATE app_settings SET setting_value=? WHERE setting_key=?');foreach(['shift_start'=>$start,'shift_end'=>$end,'workdays'=>$days,'grace_minutes'=>(string)$grace] as $key=>$value)$stmt->execute([$value,$key]);
    studyAudit($db,'schedule_updated');appJson(['message'=>'Work schedule saved.']);
}
if($op==='holidays'){
    if($_SERVER['REQUEST_METHOD']==='GET')appJson(['holidays'=>$db->query('SELECT * FROM app_holidays ORDER BY holiday_date')->fetchAll()]);
    $adminOnly();$postOnly();$date=$input['holiday_date']??'';if(!studyDate($date))appJson(['message'=>'Choose a valid holiday date.'],422);
    if(($input['operation']??'')==='delete'){$stmt=$db->prepare('DELETE FROM app_holidays WHERE holiday_date=?');$stmt->execute([$date]);}
    else {
        $name=trim($input['name']??'');$kind=$input['kind']??'';if($name==='' || strlen($name)>150 || !in_array($kind,['regular','special_nonworking','special_working','company']))appJson(['message'=>'Enter a holiday name and valid type.'],422);
        $stmt=$db->prepare('INSERT INTO app_holidays(holiday_date,name,kind,source) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name),kind=VALUES(kind),source=VALUES(source)');$stmt->execute([$date,$name,$kind,trim($input['source']??'Company administrator')]);
    }
    studyAudit($db,'holiday_updated',null,$date);appJson(['message'=>'Holiday calendar updated.']);
}
if($op==='leaves'){
    if($_SERVER['REQUEST_METHOD']==='GET'){
        $stmt=$db->prepare('SELECT * FROM app_leave'.($isAdmin?'':' WHERE employee_id=?').' ORDER BY id DESC LIMIT 200');$stmt->execute($isAdmin?[]:[$employee]);appJson(['leaves'=>$stmt->fetchAll()]);
    }
    $postOnly();
    if(isset($input['id'])){
        $adminOnly();$status=$input['status']??'';if(!in_array($status,['Approved','Rejected']))appJson(['message'=>'Choose Approved or Rejected.'],422);
        $stmt=$db->prepare("UPDATE app_leave SET status=?,reviewed_by=?,reviewed_at=? WHERE id=? AND status='Pending'");$stmt->execute([$status,$_SESSION['admin_id'],$now,$input['id']]);if(!$stmt->rowCount())appJson(['message'=>'This request was already reviewed or does not exist.'],409);
        studyAudit($db,'leave_'.$status,null,(string)$input['id']);appJson(['message'=>'Leave request '.$status.'.']);
    }
    if(!$employee)appJson(['message'=>'Link your account to an Employee ID first.'],422);studyEmployee($db,$employee);
    $from=$input['date_from']??'';$to=$input['date_to']??'';$reason=trim($input['reason']??'');
    if(!studyDate($from)||!studyDate($to)||$to<$from||(strtotime($to)-strtotime($from))/86400>366||$reason===''||strlen($reason)>3000)appJson(['message'=>'Enter a reason and a valid leave range of up to one year.'],422);
    $db->beginTransaction();$lock=$db->prepare('SELECT id FROM tbl_emp_info WHERE Employee_ID=? FOR UPDATE');$lock->execute([$employee]);
    $stmt=$db->prepare("SELECT id FROM app_leave WHERE employee_id=? AND status IN ('Pending','Approved') AND date_from<=? AND date_to>=?");$stmt->execute([$employee,$to,$from]);
    if($stmt->fetch()){$db->rollBack();appJson(['message'=>'An overlapping leave request already exists.'],409);}
    $stmt=$db->prepare('INSERT INTO app_leave(employee_id,date_from,date_to,reason,created_at) VALUES (?,?,?,?,?)');$stmt->execute([$employee,$from,$to,$reason,$now]);studyAudit($db,'leave_submitted',$employee);$db->commit();appJson(['message'=>'Leave notice submitted for review.']);
}
if($op==='summary'){
    if(!$employee)appJson(['message'=>'Select or link an employee first.'],422);$person=studyEmployee($db,$employee);
    $from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
    if(!studyDate($from)||!studyDate($to)||$to<$from||(strtotime($to)-strtotime($from))/86400>366)appJson(['message'=>'Choose a valid date range of up to one year.'],422);
    $stmt=$db->prepare('SELECT Log_In_Date,Log_In_Time,Log_Out_Time FROM tbl_attendance WHERE Employee_ID=? AND Log_In_Date BETWEEN ? AND ?');$stmt->execute([$employee,$from,$to]);$attendance=$stmt->fetchAll();
    $stmt=$db->prepare('SELECT * FROM app_leave WHERE employee_id=? AND date_from<=? AND date_to>=?');$stmt->execute([$employee,$to,$from]);$leaves=$stmt->fetchAll();
    $stmt=$db->prepare('SELECT * FROM app_holidays WHERE holiday_date BETWEEN ? AND ?');$stmt->execute([$from,$to]);$holidays=$stmt->fetchAll();
    $openClock=null;
    if($isAdmin){$stmt=$db->prepare('SELECT id,time_in FROM app_clock WHERE employee_id=? AND time_out IS NULL ORDER BY id DESC LIMIT 1');$stmt->execute([$employee]);$openClock=$stmt->fetch()?:null;}
    appJson(['summary'=>studySummary($from,$to,studySettings($db),$attendance,$leaves,$holidays,studyDate($person['Date_Hired']??'')?$person['Date_Hired']:''),'from'=>$from,'to'=>$to,'employee'=>$person,'open_clock'=>$openClock]);
}
if($op==='adjust_clock'){
    $adminOnly();$postOnly();$stamp=$input['time_out']??'';$reason=trim($input['reason']??'');
    $date=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$stamp);
    if(!$date || $date->format('Y-m-d\TH:i')!==$stamp || $reason==='' || strlen($reason)>1000)appJson(['message'=>'Enter a valid time out and a reason for the correction.'],422);
    $db->beginTransaction();$stmt=$db->prepare('SELECT * FROM app_clock WHERE id=? AND employee_id=? AND time_out IS NULL FOR UPDATE');$stmt->execute([$input['id']??0,$employee]);$clock=$stmt->fetch();
    if(!$clock){$db->rollBack();appJson(['message'=>'No open attendance entry was found.'],404);}
    $seconds=$date->getTimestamp()-strtotime($clock['time_in']);
    if($seconds<=0||$seconds>86400||$date->getTimestamp()>time()){$db->rollBack();appJson(['message'=>'Time out must be after time in, within 24 hours of it, and not in the future.'],422);}
    $regularSeconds=min($seconds,8*3600);
    $overtimeSeconds=max(0,$seconds-8*3600);
    $stmt=$db->prepare('UPDATE app_clock SET time_out=? WHERE id=?');$stmt->execute([$date->format('Y-m-d H:i:s'),$clock['id']]);
    $stmt=$db->prepare('UPDATE tbl_attendance SET Log_Out_Date=?,Log_Out_Time=?,No_Hours_Work=?,No_Hours_OT=?,Log_Out_Remarks=? WHERE id=? AND Employee_ID=?');$stmt->execute([$date->format('Y-m-d'),$date->format('H:i:s'),round($regularSeconds/3600,2),round($overtimeSeconds/3600,2),'HR correction',$clock['attendance_id'],$employee]);
    studyAudit($db,'attendance_corrected',$employee,$reason.'; Regular '.$regularSeconds.' seconds; Overtime '.$overtimeSeconds.' seconds');$db->commit();appJson(['message'=>'Attendance corrected and recorded in the audit log.','regular_hours'=>round($regularSeconds/3600,2),'overtime_hours'=>round($overtimeSeconds/3600,2)]);
}
if($op==='face_delete'){
    $adminOnly();$postOnly();$stmt=$db->prepare('DELETE FROM app_faces WHERE employee_id=?');$stmt->execute([$employee]);studyAudit($db,'face_removed',$employee);appJson(['message'=>'Face enrollment removed.']);
}
if($op==='overtime_notice'){
    $postOnly();
    if($isAdmin)appJson(['message'=>'Use the employee login for overtime notifications.'],403);
    if(!$employee)appJson(['message'=>'Link your account to an employee profile first.'],422);
    $attendanceId=(int)($input['attendance_id']??0);
    if($attendanceId<1)appJson(['message'=>'The attendance record is missing.'],422);
    $stmt=$db->prepare('SELECT id,time_in,time_out FROM app_clock WHERE id=? AND employee_id=? AND attendance_id=?');
    $stmt->execute([$input['clock_id']??0,$employee,$attendanceId]);
    $clock=$stmt->fetch();
    if(!$clock)appJson(['message'=>'The overtime record was not found.'],404);
    $elapsed=strtotime($clock['time_out']??date('Y-m-d H:i:s'))-strtotime($clock['time_in']);
    if($elapsed<8*3600)appJson(['message'=>'The 8-hour threshold has not been reached yet.'],409);
    $overtimeSeconds=$elapsed-8*3600;
    $message='8 hours completed. Overtime started: '.round($overtimeSeconds/3600,2).' hour(s) elapsed.';
    $stmt=$db->prepare("INSERT INTO app_notifications(employee_id,payslip_id,message,created_at,read_at) VALUES (?,?,?,CURRENT_TIMESTAMP,NULL) ON DUPLICATE KEY UPDATE message=VALUES(message),created_at=CURRENT_TIMESTAMP,read_at=NULL");
    $stmt->execute([$employee,$attendanceId,$message]);
    appJson(['message'=>'Overtime notification recorded.']);
}
if(in_array($op,['live_start','live_step','enroll_start','enroll_step'])){
    $enrolling=in_array($op,['enroll_start','enroll_step']);
    $postOnly();if($enrolling && $isAdmin)appJson(['message'=>'Sign in with the employee account to enroll that employee face.'],403);elseif(!$enrolling && $isAdmin)appJson(['message'=>'Use the employee login for personal attendance.'],403);
    if(!$employee)appJson(['message'=>'Link your account to an employee profile first.'],422);studyEmployee($db,$employee);
    $stored=null;
    if(!$enrolling){$stmt=$db->prepare('SELECT encrypted_feature FROM app_faces WHERE employee_id=?');$stmt->execute([$employee]);$stored=$stmt->fetchColumn();if(!$stored)appJson(['message'=>'Ask HR to enroll your face first.'],422);}
    try{
        if(in_array($op,['live_start','enroll_start'])){
            if($enrolling && empty($input['consent']))appJson(['message'=>'Confirm employee consent before enrolling their face.'],422);
            $intent=$enrolling?'enroll':($input['intent']??'');if(!in_array($intent,['in','out','enroll']) || (!$enrolling && $intent==='enroll'))appJson(['message'=>'Choose time in or time out.'],422);
            if(time()-($_SESSION['last_live_start']??0)<3)appJson(['message'=>'Wait a few seconds before starting another check.'],429);$_SESSION['last_live_start']=time();
            appJson(liveStart($employee,$intent));
        }
        $image=$input['image']??'';if(!studyImage($image))liveReject('Use a valid live camera image.');
        $challenge=liveCheckRequest($employee,$input);
        if(($challenge['intent']==='enroll')!==$enrolling)liveReject('Start a fresh check for this action.');
        $stored=$enrolling?($challenge['enrollment_feature']??null):$stored;
        $reference=$stored?studyCrypt($stored,true):null;if($stored && !$reference)liveReject('Your enrollment is unavailable. Ask HR to enroll again.');
        $result=studyPython('face_worker.py',['image'=>$image,'reference'=>$reference,'require_live'=>true]);
        if(empty($result['ok'])){
            $message=$result['message']??'Live-face verification failed.';
            if(in_array($message,['Exactly one face must be visible. Face the camera in good lighting.','Move closer to the camera.','The face image is blurry. Hold still and try again.'],true)){
                $challenge['nonce']=bin2hex(random_bytes(24));$challenge['last_at']=microtime(true);$challenge['samples']=0;
                if($challenge['phase']===0)$challenge['baseline_samples']=[];
                $_SESSION['liveness']=$challenge;$reply=liveReply($challenge);$reply['retry_message']=$message;appJson($reply);
            }
            liveReject($message);
        }
        if($reference && (!isset($result['score']) || !is_numeric($result['score']) || !is_finite((float)$result['score']) || (float)$result['score']<(float)studySettings($db)['face_threshold']))liveReject('The face did not match your enrolled employee profile.');
        if($enrolling && !$reference)$challenge['enrollment_feature']=studyCrypt($result['feature']);
        $reply=liveAdvance($challenge,$result,$image);
        if($enrolling && $reply['complete']){
            liveConsumeTicket($employee,'enroll',$reply['ticket']);
            $stmt=$db->prepare('INSERT INTO app_faces(employee_id,encrypted_feature,enrolled_by,enrolled_at) VALUES (?,?,0,?) ON DUPLICATE KEY UPDATE encrypted_feature=VALUES(encrypted_feature),enrolled_by=0,enrolled_at=VALUES(enrolled_at)');$stmt->execute([$employee,$challenge['enrollment_feature'],date('Y-m-d H:i:s')]);
            studyAudit($db,'face_enrolled',$employee);unset($reply['ticket']);$reply['message']='Face enrolled. Head movement verified.';
        }
        appJson($reply);
    }catch(RuntimeException $error){studyAudit($db,'liveness_rejected',$employee);appJson(['message'=>$error->getMessage()],403);}
}
if($op==='clock'){
    $postOnly();if($isAdmin)appJson(['message'=>'Use the employee login to record personal attendance.'],403);
    if(!$employee)appJson(['message'=>'Link your account to an employee profile first.'],422);studyEmployee($db,$employee);
    $intent=$input['intent']??'';if(!in_array($intent,['in','out']))appJson(['message'=>'Choose time in or time out.'],422);
    try{liveConsumeTicket($employee,$intent,$input['ticket']??'');}catch(RuntimeException $error){studyAudit($db,'attendance_without_liveness_rejected',$employee);appJson(['message'=>$error->getMessage()],403);}
    $stmt=$db->prepare('SELECT encrypted_feature FROM app_faces WHERE employee_id=?');$stmt->execute([$employee]);$stored=$stmt->fetchColumn();if(!$stored)appJson(['message'=>'Ask HR to enroll your face first.'],422);
    $internetTime=studyInternetTime(true);$epoch=(int)$internetTime['epoch'];$now=date('Y-m-d H:i:s',$epoch);$day=date('Y-m-d',$epoch);$db->beginTransaction();$stmt=$db->prepare('SELECT id FROM tbl_emp_info WHERE Employee_ID=? FOR UPDATE');$stmt->execute([$employee]);
    $stmt=$db->prepare('SELECT * FROM app_clock WHERE employee_id=? AND time_out IS NULL ORDER BY id DESC LIMIT 1 FOR UPDATE');$stmt->execute([$employee]);$open=$stmt->fetch();
    if($intent==='in'){
        $stmt=$db->prepare('SELECT id FROM app_clock WHERE employee_id=? AND work_date=?');$stmt->execute([$employee,$day]);
        if($open||$stmt->fetch()){$db->rollBack();appJson(['message'=>'You already recorded time in. Use time out or ask HR to correct the record.'],409);}
        $stmt=$db->prepare('INSERT INTO tbl_attendance(Attendance_ID,Employee_ID,Log_In_Date,Log_In_Time,Log_In_Remarks) VALUES (?,?,?,?,?)');$stmt->execute([bin2hex(random_bytes(5)),$employee,$day,date('H:i:s',$epoch),'Face verified']);$attendance=$db->lastInsertId();
        $stmt=$db->prepare('INSERT INTO app_clock(employee_id,work_date,time_in,attendance_id) VALUES (?,?,?,?)');$stmt->execute([$employee,$day,$now,$attendance]);
    }else{
        if(!$open){$db->rollBack();appJson(['message'=>'Record time in before time out.'],409);}
        $seconds=strtotime($now)-strtotime($open['time_in']);if($seconds>86400){$db->rollBack();appJson(['message'=>'This open attendance record is over 24 hours old. Ask HR to correct it.'],409);}
        $regularSeconds=min($seconds,8*3600);
        $overtimeSeconds=max(0,$seconds-8*3600);
        $stmt=$db->prepare('UPDATE app_clock SET time_out=? WHERE id=?');$stmt->execute([$now,$open['id']]);
        $stmt=$db->prepare('UPDATE tbl_attendance SET Log_Out_Date=?,Log_Out_Time=?,No_Hours_Work=?,No_Hours_OT=?,Log_Out_Remarks=? WHERE id=? AND Employee_ID=?');$stmt->execute([$day,date('H:i:s',$epoch),round($regularSeconds/3600,2),round($overtimeSeconds/3600,2),'Face verified',$open['attendance_id'],$employee]);
        if($overtimeSeconds>0){
            $message='8 hours completed. Overtime recorded: '.round($overtimeSeconds/3600,2).' hour(s).';
            $notice=$db->prepare("INSERT INTO app_notifications(employee_id,payslip_id,message,created_at,read_at) VALUES (?,?,?,CURRENT_TIMESTAMP,NULL) ON DUPLICATE KEY UPDATE message=VALUES(message),created_at=CURRENT_TIMESTAMP,read_at=NULL");
            $notice->execute([$employee,(int)$open['attendance_id'],$message]);
        }
    }
    studyAudit($db,'time_'.$intent,$employee,$intent==='out'?('Regular '.round($regularSeconds/3600,2).' hours; Overtime '.round($overtimeSeconds/3600,2).' hours'):null);$db->commit();appJson(['message'=>'Time '.$intent.' recorded at '.$now.' (Philippine internet time).','server_time'=>date(DATE_ATOM,$epoch),'regular_hours'=>isset($regularSeconds)?round($regularSeconds/3600,2):0,'overtime_hours'=>isset($overtimeSeconds)?round($overtimeSeconds/3600,2):0]);
}
if($op==='email_request'){
    $postOnly();if(!$employee)appJson(['message'=>'Link an employee first.'],422);$person=studyEmployee($db,$employee);$email=trim($person['Company_Email']?:$person['Personal_Email']??'');
    if(!filter_var($email,FILTER_VALIDATE_EMAIL))appJson(['message'=>'Ask HR to save a valid company or personal email in your profile.'],422);
    $stmt=$db->prepare("SELECT id FROM app_mail WHERE employee_id=? AND kind='verification' AND created_at>?");$stmt->execute([$employee,date('Y-m-d H:i:s',time()-60)]);if($stmt->fetch())appJson(['message'=>'A verification email was recently queued. Please wait one minute.'],429);
    $token=bin2hex(random_bytes(32));$stmt=$db->prepare('INSERT INTO app_verified_email(employee_id,email,token_hash,expires_at) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE email=VALUES(email),verified_at=NULL,token_hash=VALUES(token_hash),expires_at=VALUES(expires_at)');$stmt->execute([$employee,$email,hash('sha256',$token),date('Y-m-d H:i:s',time()+86400)]);
    $config=studyMailConfig();$base=rtrim($config['base_url']??'http://localhost/terpho_hris','/');$url=$base.'/home.html?email_token='.$token;
    studyQueue($db,$employee,$email,'Verify your Terpho HRIS email','<h2>Confirm your email address</h2><p>Sign in to your employee account, then open this link within 24 hours:</p><p><a href="'.htmlspecialchars($url,ENT_QUOTES).'">Verify my email</a></p>','verification');
    studyAudit($db,'email_verification_queued',$employee);appJson(['message'=>'Verification email queued.'.($config?'':' SMTP must be configured by HR before delivery.')]);
}
if($op==='email_confirm'){
    $postOnly();if(!$employee)appJson(['message'=>'Link an employee first.'],422);$person=studyEmployee($db,$employee);$email=trim($person['Company_Email']?:$person['Personal_Email']??'');
    $stmt=$db->prepare('UPDATE app_verified_email SET verified_at=?,token_hash=NULL,expires_at=NULL WHERE employee_id=? AND email=? AND token_hash=? AND expires_at>?');$stmt->execute([$now,$employee,$email,hash('sha256',$input['token']??''),$now]);
    if(!$stmt->rowCount())appJson(['message'=>'The verification link is invalid, expired, or belongs to another account.'],422);
    studyAudit($db,'email_verified',$employee);appJson(['message'=>'Your email address is verified.']);
}
if($op==='payslip_queue'){
    $adminOnly();$postOnly();if(empty($input['reviewed']))appJson(['message'=>'Confirm that HR has reviewed the payslip amounts.'],422);
    $stmt=$db->prepare('SELECT * FROM tbl_payslip WHERE id=?');$stmt->execute([$input['payslip_id']??0]);$slip=$stmt->fetch();if(!$slip)appJson(['message'=>'Payslip not found.'],404);
    $person=studyEmployee($db,$slip['Employee_ID']);$email=trim($person['Company_Email']?:$person['Personal_Email']??'');
    if(!filter_var($email,FILTER_VALIDATE_EMAIL))appJson(['message'=>'Save a valid company or personal email in the employee profile before distribution.'],422);
    $stmt=$db->prepare("SELECT id FROM app_mail WHERE payslip_id=? AND kind='payslip' AND status IN ('Queued','Sending','Sent')");$stmt->execute([$slip['id']]);if($stmt->fetch())appJson(['message'=>'This payslip is already queued or was sent.'],409);
    $html='<h2>Terpho International, Inc.</h2><h3>Payslip</h3><p>'.htmlspecialchars($person['First_Name'].' '.$person['Last_Name'],ENT_QUOTES).'</p><table>';
    foreach($slip as $key=>$value)if($value!==null && $key!=='id')$html.='<tr><th style="text-align:left;padding:6px">'.htmlspecialchars(str_replace('_',' ',$key),ENT_QUOTES).'</th><td>'.htmlspecialchars((string)$value,ENT_QUOTES).'</td></tr>';
    $html.='</table><p>Prepared and reviewed by HR. For questions, contact your HR department.</p>';
    $mailId=studyQueue($db,$slip['Employee_ID'],$email,'Terpho payslip - '.($slip['Payroll_ID']??$slip['id']),$html,'payslip',$slip['id']);studyAudit($db,'payslip_queued',$slip['Employee_ID'],(string)$slip['id']);
    require_once __DIR__.'/study-mail.php';$delivery=studySendNext($db,$mailId);
    if(!empty($delivery['sent']))$message='Payslip emailed to '.$email.'.';
    elseif(str_starts_with($delivery['message'],'Configure SMTP'))$message='Payslip queued but not sent. '.$delivery['message'];
    else $message='Payslip was not emailed. '.$delivery['message'];
    appJson(['message'=>$message,'sent'=>!empty($delivery['sent'])]);
}
if($op==='outbox'){
    $adminOnly();appJson(['messages'=>$db->query('SELECT id,employee_id,recipient,subject,kind,status,attempts,last_error,created_at,sent_at FROM app_mail ORDER BY id DESC LIMIT 100')->fetchAll(),'configured'=>(bool)studyMailConfig()]);
}
if($op==='retry_email'){
    $adminOnly();$postOnly();$stmt=$db->prepare("UPDATE app_mail SET status='Queued',last_error=NULL WHERE id=? AND status='Failed'");$stmt->execute([$input['id']??0]);
    if(!$stmt->rowCount())appJson(['message'=>'Only failed emails can be queued for retry.'],409);
    studyAudit($db,'email_retry_queued',null,(string)$input['id']);appJson(['message'=>'Failed email queued for retry.']);
}
if($op==='smtp'){
    $adminOnly();
    if($_SERVER['REQUEST_METHOD']==='GET'){$config=studyMailConfig()?:[];unset($config['password']);appJson(['config'=>$config]);}
    $postOnly();$config=studyMailConfig()?:[];
    foreach(['host','port','sender','username','encryption','base_url'] as $key)$config[$key]=trim((string)($input[$key]??''));
    if(!filter_var($config['sender'],FILTER_VALIDATE_EMAIL)||!preg_match('/^[a-z0-9.-]+$/i',$config['host'])||!in_array($config['encryption'],['starttls','ssl'])||!in_array((int)$config['port'],[465,587])||!filter_var($config['base_url'],FILTER_VALIDATE_URL))appJson(['message'=>'Enter a valid SMTP host, sender, port 465/587, TLS mode, and application URL.'],422);
    if(!empty($input['password']))$config['password']=$input['password'];
    file_put_contents(__DIR__.'/../storage/mail.local.json',json_encode($config,JSON_PRETTY_PRINT),LOCK_EX);studyAudit($db,'smtp_configured');appJson(['message'=>'Email delivery settings saved.']);
}
if($op==='dispatch'){
    $adminOnly();$postOnly();require_once __DIR__.'/study-mail.php';appJson(studySendNext($db));
}
appJson(['message'=>'Unknown workflow.'],404);
