<?php
date_default_timezone_set('Asia/Manila');
function appSession() {
    $storage=__DIR__.'/../storage';
    if(!is_dir($storage) && !@mkdir($storage,0755,true) && !is_dir($storage)){
        appJson(['message'=>'Server storage directory is unavailable. Create a writable storage folder on the hosting account.'],503);
    }
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $https=(!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS'])!=='off') || (int)($_SERVER['SERVER_PORT']??0)===443;
        $remote=$_SERVER['REMOTE_ADDR']??'';
        $loopback=in_array($remote,['127.0.0.1','::1','::ffff:127.0.0.1'],true);
        if(PHP_SAPI!=='cli' && !$https && !$loopback)appJson(['message'=>'HTTPS is required for sign-in and HRIS access outside this computer.'],403);
        session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>$https]);
        session_start();
    }
}
function appJson($data, $status=200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE); exit;
}
function appLoginRateLimit($username,$mode='check',$reservation=null) {
    $path=__DIR__.'/../storage/login-attempts.json';
    $file=@fopen($path,'c+');
    if(!$file || !flock($file,LOCK_EX)){if($file)fclose($file);appJson(['message'=>'Sign-in is temporarily unavailable. Try again shortly.'],503);}
    $raw=stream_get_contents($file);$entries=json_decode($raw?:'{}',true);if(!is_array($entries))$entries=[];
    $now=time();
    $ip=$_SERVER['REMOTE_ADDR']??'unknown';$account=strtolower(trim((string)$username));
    $keys=[
        ['key'=>'pair:'.hash('sha256',$ip."\0".$account),'limit'=>10,'window'=>900],
        ['key'=>'ip:'.hash('sha256',$ip),'limit'=>300,'window'=>300]
    ];
    foreach($entries as $key=>$entry){
        if(!is_array($entry)){unset($entries[$key]);continue;}
        if(($entry['failure_expires']??0)<=$now){$entry['failures']=0;$entry['failure_expires']=0;}
        foreach($entry['pending']??[] as $token=>$expires)if((int)$expires<=$now)unset($entry['pending'][$token]);
        $entries[$key]=$entry;
    }
    $retry=0;$token=is_string($reservation)?$reservation:'';
    if($mode==='reserve'){
        foreach($keys as $item){$entry=$entries[$item['key']]??['failures'=>0,'failure_expires'=>0,'pending'=>[]];$total=(int)$entry['failures']+count($entry['pending']??[]);if($total >= $item['limit']){$wait=max(0,(int)($entry['failure_expires']??0)-$now);foreach($entry['pending']??[] as $expires)$wait=max($wait,(int)$expires-$now);$retry=max($retry,$wait,1);}}
        if(!$retry){$token=bin2hex(random_bytes(16));foreach($keys as $item){$entry=$entries[$item['key']]??['failures'=>0,'failure_expires'=>0,'pending'=>[]];$entry['pending'][$token]=$now+120;$entries[$item['key']]=$entry;}}
    }elseif(in_array($mode,['failure','success'],true)){
        foreach($keys as $item){$entry=$entries[$item['key']]??null;if(!$entry)continue;unset($entry['pending'][$token]);if($mode==='failure'){$entry['failures']=(int)($entry['failures']??0)+1;if(empty($entry['failure_expires']))$entry['failure_expires']=$now+$item['window'];}$entries[$item['key']]=$entry;}
    }else{
        foreach($keys as $item){$entry=$entries[$item['key']]??null;if($entry && ((int)($entry['failures']??0)+count($entry['pending']??[])) >= $item['limit']){$wait=max(0,(int)($entry['failure_expires']??0)-$now);foreach($entry['pending']??[] as $expires)$wait=max($wait,(int)$expires-$now);$retry=max($retry,$wait,1);}}
    }
    foreach($entries as $key=>$entry)if(empty($entry['failures']) && empty($entry['pending']))unset($entries[$key]);
    if(count($entries)>10000){uasort($entries,fn($a,$b)=>($a['failure_expires']??0)<=>($b['failure_expires']??0));$entries=array_slice($entries,-10000,null,true);}
    $payload=json_encode($entries);rewind($file);ftruncate($file,0);$written=fwrite($file,$payload);$flushed=fflush($file);flock($file,LOCK_UN);fclose($file);
    if($payload===false || $written!==strlen($payload) || !$flushed)appJson(['message'=>'Sign-in is temporarily unavailable. Try again shortly.'],503);
    return ['retry'=>max(0,$retry),'token'=>$token];
}
function appAuth(PDO $db=null) {
    appSession();
    if (empty($_SESSION['admin_id'])) appJson(['message'=>'Please sign in to continue.'],401);
    if ($_SERVER['REQUEST_METHOD'] !== 'GET' && !hash_equals($_SESSION['csrf'] ?? '', $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) appJson(['message'=>'Your session expired. Refresh the page.'],403);
    if($db===null)return;
    $stmt=$db->prepare('SELECT username,role FROM app_admin WHERE id=?');
    $stmt->execute([$_SESSION['admin_id']]);
    $account=$stmt->fetch(PDO::FETCH_ASSOC);
    if(!$account){
        $_SESSION=[];
        session_destroy();
        appJson(['message'=>'Your account is no longer available. Please sign in again.'],401);
    }
    $_SESSION['username']=$account['username'];
    $_SESSION['role']=$account['role'];
    if($account['role']!=='admin' && basename($_SERVER['SCRIPT_FILENAME'])!=='api.php') appJson(['message'=>'Administrator access required.'],403);
}
