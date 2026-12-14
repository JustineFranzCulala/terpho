<?php
require __DIR__.'/../backend/liveness.php';
function check($condition,$message){if(!$condition)throw new Exception($message);}
function reject($fn){try{$fn();}catch(RuntimeException $e){return;}throw new Exception('Expected rejection');}
$_SESSION=[];$start=liveStart('DEMO001','in');$challenge=$_SESSION['liveness'];
$directionTest=$challenge;$directionTest['phase']=1;$directionTest['direction']=-1;check(liveReply($directionTest)['turn']==='right' && strpos(livePrompt($directionTest),'YOUR RIGHT')!==false,'Raw-camera left motion must be labeled as the user right in a mirrored preview');
$directionTest['direction']=1;check(liveReply($directionTest)['turn']==='left' && strpos(livePrompt($directionTest),'YOUR LEFT')!==false,'Raw-camera right motion must be labeled as the user left');
reject(function()use($start){liveCheckRequest('OTHER',['challenge_id'=>$start['challenge_id'],'nonce'=>$start['nonce'],'image'=>'x']);});
$start=liveStart('DEMO001','in');$_SESSION['liveness']['expires']=time()-1;
reject(function()use($start){liveCheckRequest('DEMO001',['challenge_id'=>$start['challenge_id'],'nonce'=>$start['nonce'],'image'=>'x']);});
$start=liveStart('DEMO001','in');$challenge=$_SESSION['liveness'];$challenge['started']=microtime(true)-8;
$poses=[0,0,$challenge['direction']*0.18,$challenge['direction']*0.18,0,0];
foreach($poses as $i=>$yaw){$challenge['last_at']=microtime(true)-1;$_SESSION['liveness']=$challenge;$image='unique-frame-'.$i;$checked=liveCheckRequest('DEMO001',['challenge_id'=>$challenge['id'],'nonce'=>$challenge['nonce'],'image'=>$image]);$reply=liveAdvance($checked,['live'=>true,'yaw'=>$yaw],$image);if($i===3)check(!$reply['complete'] && $reply['phase']===2,'Attendance must require returning to center');if(!$reply['complete'])$challenge=$_SESSION['liveness'];}
check($reply['complete'],'Correct randomized motion should complete');$ticket=$reply['ticket'];liveConsumeTicket('DEMO001','in',$ticket);
reject(function()use($ticket){liveConsumeTicket('DEMO001','in',$ticket);});
$_SESSION['live_ticket']=['token'=>'one-use','employee'=>'DEMO001','intent'=>'in','expires'=>time()+10];reject(function(){liveConsumeTicket('DEMO001','out','one-use');});
$_SESSION['live_ticket']=['token'=>'old','employee'=>'DEMO001','intent'=>'out','expires'=>time()-1];reject(function(){liveConsumeTicket('DEMO001','out','old');});
$start=liveStart('DEMO001','out');$challenge=$_SESSION['liveness'];$challenge['hashes']=[hash('sha256','same-image')];$_SESSION['liveness']=$challenge;
reject(function()use($start){liveCheckRequest('DEMO001',['challenge_id'=>$start['challenge_id'],'nonce'=>$start['nonce'],'image'=>'same-image']);});
$start=liveStart('DEMO001','out');$challenge=$_SESSION['liveness'];reject(function()use($challenge){liveAdvance($challenge,['live'=>false,'yaw'=>0],'new-image');});
$start=liveStart('DEMO001','out');$challenge=$_SESSION['liveness'];$challenge['started']=microtime(true)-10;
for($i=0;$i<8;$i++){$reply=liveAdvance($challenge,['live'=>true,'yaw'=>0],'frame-'.$i);$challenge=$_SESSION['liveness'];}
check(!$reply['complete'] && $challenge['phase']===1,'Still frontal face must not complete a head-turn challenge');
$start=liveStart('DEMO001','enroll');$challenge=$_SESSION['liveness'];$challenge['started']=microtime(true)-8;
$challenge['enrollment_feature']='encrypted-template';
$poses=[0.25,0.25,0.25+$challenge['direction']*0.18,0.25+$challenge['direction']*0.18,0.33,0.33];
foreach($poses as $i=>$yaw){$reply=liveAdvance($challenge,['live'=>true,'yaw'=>$yaw],'enroll-frame-'.$i);if(!$reply['complete']){$challenge=$_SESSION['liveness'];check($challenge['enrollment_feature']==='encrypted-template','Enrollment template must survive motion steps');}}
check($reply['complete'],'Enrollment should allow a natural starting pose and forgiving return to center');
liveConsumeTicket('DEMO001','enroll',$reply['ticket']);
echo "PASS: ownership, expiry, randomized motion sequence, still-photo motion failure, repeated-frame rejection, model failure, intent binding, single-use ticket and guided enrollment.\n";
