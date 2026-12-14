<?php
// Server-owned, short-lived, single-use attendance challenges. Images are never put in the session.
function livePrompt($challenge){
    if($challenge['phase']===1)return $challenge['direction']===-1?'Turn your head slightly to YOUR RIGHT. Keep both eyes visible.':'Turn your head slightly to YOUR LEFT. Keep both eyes visible.';
    return $challenge['phase']===0?'Look straight at the camera.':'Look straight at the camera again.';
}
function liveStart($employee,$intent){
    $challenge=['id'=>bin2hex(random_bytes(24)),'nonce'=>bin2hex(random_bytes(24)),'employee'=>$employee,'intent'=>$intent,'expires'=>time()+90,'started'=>microtime(true),'direction'=>random_int(0,1)?1:-1,'phase'=>0,'samples'=>0,'baseline'=>null,'baseline_samples'=>[],'hashes'=>[],'last_at'=>0];
    $_SESSION['liveness']=$challenge;unset($_SESSION['live_ticket']);return liveReply($challenge);
}
function liveReply($challenge){return ['challenge_id'=>$challenge['id'],'nonce'=>$challenge['nonce'],'phase'=>$challenge['phase'],'steps'=>3,'prompt'=>$challenge['guide']??livePrompt($challenge),'turn'=>$challenge['phase']===1?($challenge['direction']===-1?'right':'left'):'front','held'=>$challenge['samples'],'expires_in'=>max(0,$challenge['expires']-time()),'complete'=>false];}
function liveReject($message){unset($_SESSION['liveness'],$_SESSION['live_ticket']);throw new RuntimeException($message);}
function liveCheckRequest($employee,$input){
    $challenge=$_SESSION['liveness']??null;
    if(!$challenge || $challenge['expires']<time() || $challenge['employee']!==$employee || !hash_equals($challenge['id'],(string)($input['challenge_id']??'')) || !hash_equals($challenge['nonce'],(string)($input['nonce']??'')))liveReject('The live-face check expired or was already used. Start a new check.');
    if(microtime(true)-$challenge['last_at']<0.35)liveReject('Frames arrived too quickly. Start again and follow the camera prompts.');
    $digest=hash('sha256',$input['image']??'');
    if(in_array($digest,$challenge['hashes'],true))liveReject('Repeated image detected. Use the live camera, not a still photograph.');
    return $challenge;
}
function liveAdvance($challenge,$result,$image){
    if(empty($result['live']) || !isset($result['yaw']) || !is_finite((float)$result['yaw']))liveReject('Live-face verification failed. Start again using your live face.');
    $yaw=(float)$result['yaw'];$challenge['hashes'][]=hash('sha256',$image);$challenge['last_at']=microtime(true);
    if(count($challenge['hashes'])>36)liveReject('Movement was not confirmed. Start a new check and follow the prompts.');
    $accepted=false;
    if($challenge['phase']===0){
        $accepted=abs($yaw)<=0.28;
        if($accepted)$challenge['baseline_samples'][]=$yaw;
    }elseif($challenge['phase']===1)$accepted=($yaw-$challenge['baseline'])*$challenge['direction']>=0.12;
    else $accepted=abs($yaw-$challenge['baseline'])<=0.10;
    $challenge['samples']=$accepted?$challenge['samples']+1:0;
    $challenge['guide']=$accepted?'Good. Hold still while we confirm.':livePrompt($challenge);
    if(!$accepted && $challenge['phase']===1 && ($yaw-$challenge['baseline'])*$challenge['direction']< -0.03)$challenge['guide']=$challenge['direction']===-1?'The other way: turn a little to YOUR RIGHT.':'The other way: turn a little to YOUR LEFT.';
    if(!$accepted && $challenge['phase']===2)$challenge['guide']=$yaw>$challenge['baseline']?'Move your head a little to YOUR RIGHT, toward the center.':'Move your head a little to YOUR LEFT, toward the center.';
    if(!$accepted && $challenge['phase']===0)$challenge['baseline_samples']=[];
    if($challenge['samples']>=2){
        if($challenge['phase']===0)$challenge['baseline']=array_sum($challenge['baseline_samples'])/count($challenge['baseline_samples']);
        $challenge['phase']++;$challenge['samples']=0;unset($challenge['guide']);
    }
    if($challenge['phase']===3){
        if(microtime(true)-$challenge['started']<3)liveReject('The sequence was too short. Start a new live-camera check.');
        $ticket=bin2hex(random_bytes(32));$_SESSION['live_ticket']=['token'=>$ticket,'employee'=>$challenge['employee'],'intent'=>$challenge['intent'],'expires'=>time()+15];unset($_SESSION['liveness']);
        return ['complete'=>true,'ticket'=>$ticket,'message'=>'Live face and head movement verified.'];
    }
    $challenge['nonce']=bin2hex(random_bytes(24));$_SESSION['liveness']=$challenge;return liveReply($challenge);
}
function liveConsumeTicket($employee,$intent,$token){
    $ticket=$_SESSION['live_ticket']??null;unset($_SESSION['live_ticket'],$_SESSION['liveness']);
    if(!$ticket || $ticket['expires']<time() || $ticket['employee']!==$employee || $ticket['intent']!==$intent || !hash_equals($ticket['token'],(string)$token))throw new RuntimeException('Complete a fresh live-camera check before recording time in or time out.');
}
