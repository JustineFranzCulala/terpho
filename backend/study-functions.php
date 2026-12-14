<?php
function studySettings(PDO $db) {return $db->query('SELECT setting_key,setting_value FROM app_settings')->fetchAll(PDO::FETCH_KEY_PAIR);}
function studyAudit(PDO $db,$event,$employee=null,$detail=null) {
    $stmt=$db->prepare('INSERT INTO app_audit(actor_id,event,employee_id,detail,created_at) VALUES (?,?,?,?,?)');
    $stmt->execute([$_SESSION['admin_id']??0,$event,$employee,$detail,date('Y-m-d H:i:s')]);
}
function studyDate($value) { $date=DateTimeImmutable::createFromFormat('!Y-m-d',(string)$value);return $date && $date->format('Y-m-d')===$value; }
function studyImage($image){
    if(!is_string($image)||strlen($image)>1700000)return false;
    $parts=explode(',',$image,2);$raw=base64_decode(count($parts)===2?$parts[1]:$parts[0],true);
    if($raw===false || strlen($raw)>1200000)return false;
    $size=@getimagesizefromstring($raw);
    return $size && in_array($size[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG]) && min($size[0],$size[1])>=160 && max($size[0],$size[1])<=1920;
}
function studyEmployee(PDO $db,$id) {
    $stmt=$db->prepare('SELECT Employee_ID,First_Name,Last_Name,Company_Email,Personal_Email,Date_Hired FROM tbl_emp_info WHERE Employee_ID=?');$stmt->execute([$id]);$rows=$stmt->fetchAll();
    if(count($rows)!==1)appJson(['message'=>'Link this login to a unique employee profile first.'],422);return $rows[0];
}
function studyPython($script,$data) {
    $python=__DIR__.'/../storage/runtime/python/python.exe';
    if(!file_exists($python))return ['ok'=>false,'message'=>'The local recognition runtime is not installed.'];
    $process=proc_open([$python,__DIR__.'/../workers/'.$script],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes,null,null,['bypass_shell'=>true]);
    if(!is_resource($process))return ['ok'=>false,'message'=>'The local processing service could not start.'];
    fwrite($pipes[0],json_encode($data));fclose($pipes[0]);
    stream_set_blocking($pipes[1],false);stream_set_blocking($pipes[2],false);
    $output='';$errors='';$start=microtime(true);
    do { $output.=stream_get_contents($pipes[1]);$errors.=stream_get_contents($pipes[2]);$status=proc_get_status($process);if(!$status['running'])break;if(microtime(true)-$start>40){proc_terminate($process);break;}usleep(20000); } while(true);
    $output.=stream_get_contents($pipes[1]);fclose($pipes[1]);fclose($pipes[2]);proc_close($process);
    $result=json_decode($output,true);if(!$result && $errors)error_log($errors);
    return $result ?: ['ok'=>false,'message'=>'Local processing timed out or is unavailable.'];
}
function studyCrypt($feature,$decrypt=false) {
    $key=file_get_contents(__DIR__.'/../storage/face.key');
    if($decrypt) { $raw=base64_decode($feature,true);return json_decode(openssl_decrypt(substr($raw,28),'aes-256-gcm',$key,OPENSSL_RAW_DATA,substr($raw,0,12),substr($raw,12,16)),true); }
    $iv=random_bytes(12);$tag='';$encrypted=openssl_encrypt(json_encode($feature),'aes-256-gcm',$key,OPENSSL_RAW_DATA,$iv,$tag);return base64_encode($iv.$tag.$encrypted);
}
function studySummary($from,$to,$settings,$attendance,$leaves,$holidays,$hired='',$today=null) {
    $today=$today ?: date('Y-m-d');$present=[];$late=[];$open=0;
    foreach($attendance as $row){$date=$row['Log_In_Date']??'';$time=$row['Log_In_Time']??'';if(!studyDate($date)||!preg_match('/^([01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/',$time)){$open++;continue;}$present[$date]=true;if(empty($row['Log_Out_Time']))$open++;if(!empty($settings['shift_start']) && strtotime($time)>strtotime($settings['shift_start'])+60*(int)$settings['grace_minutes'])$late[$date]=true;}
    $leaveDates=[];foreach($leaves as $leave)if($leave['status']==='Approved')for($day=new DateTimeImmutable($leave['date_from']);$day<=new DateTimeImmutable($leave['date_to']);$day=$day->modify('+1 day'))$leaveDates[$day->format('Y-m-d')]=true;
    $nonworking=[];foreach($holidays as $holiday)if($holiday['kind']!=='special_working')$nonworking[$holiday['holiday_date']]=true;
    $counts=['present'=>count($present),'late'=>empty($settings['shift_start'])?null:count($late),'absent'=>empty($settings['shift_start'])?null:0,'leave'=>0,'holidays'=>0,'incomplete'=>$open];
    $days=explode(',',$settings['workdays']);
    for($day=new DateTimeImmutable($from);$day<=new DateTimeImmutable($to);$day=$day->modify('+1 day')){
        $date=$day->format('Y-m-d');if($hired && $date<$hired)continue;
        if(isset($nonworking[$date])){$counts['holidays']++;continue;}
        if(!in_array($day->format('N'),$days))continue;
        if(isset($leaveDates[$date])){$counts['leave']++;continue;}
        if($date>$today)continue;
        if($date<$today && !isset($present[$date]) && $counts['absent']!==null)$counts['absent']++;
    }
    return $counts;
}
function studyQueue(PDO $db,$employee,$recipient,$subject,$body,$kind,$payslip=null) {
    $stmt=$db->prepare('INSERT INTO app_mail(employee_id,recipient,subject,body,kind,payslip_id,created_at) VALUES (?,?,?,?,?,?,?)');$stmt->execute([$employee,$recipient,$subject,$body,$kind,$payslip,date('Y-m-d H:i:s')]);return $db->lastInsertId();
}
function studyMailConfig(){ $file=__DIR__.'/../storage/mail.local.json';return file_exists($file)?json_decode(file_get_contents($file),true):null; }
function studyInternetTime($required=false){
    $file=__DIR__.'/../storage/internet-time.json';$cached=file_exists($file)?json_decode(file_get_contents($file),true):null;$monotonic=hrtime(true)/1e9;
    $wallAge=$cached && isset($cached['saved_at'])?time()-(int)$cached['saved_at']:PHP_INT_MAX;
    if($cached && isset($cached['epoch'],$cached['monotonic'],$cached['source']) && $wallAge>=0 && $wallAge<300 && $monotonic>=$cached['monotonic'] && $monotonic-$cached['monotonic']<300)return ['epoch'=>$cached['epoch']+$monotonic-$cached['monotonic'],'synced'=>true,'source'=>$cached['source']];
    $result=studyPython('time_worker.py',[]);
    if(!empty($result['ok'])){
        $cached=['epoch'=>$result['epoch'],'monotonic'=>hrtime(true)/1e9,'saved_at'=>time(),'source'=>$result['source']];file_put_contents($file,json_encode($cached),LOCK_EX);
        return ['epoch'=>$cached['epoch'],'synced'=>true,'source'=>$cached['source']];
    }
    if($required)appJson(['message'=>'Internet time could not be synchronized. Check the server internet connection before logging attendance.'],503);
    return ['epoch'=>time(),'synced'=>false,'source'=>'Server clock (internet sync unavailable)'];
}
