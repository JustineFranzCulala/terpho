<?php
require __DIR__.'/../config/runtime.php';require __DIR__.'/../backend/study-functions.php';
function check($condition,$message){if(!$condition)throw new Exception($message);}
$settings=['workdays'=>'1,2,3,4,5','shift_start'=>'09:00','grace_minutes'=>'5'];
$attendance=[['Log_In_Date'=>'2026-10-12','Log_In_Time'=>'09:05:00','Log_Out_Time'=>'18:00:00'],['Log_In_Date'=>'2026-10-12','Log_In_Time'=>'09:05:00','Log_Out_Time'=>'18:00:00'],['Log_In_Date'=>'2026-10-13','Log_In_Time'=>'09:06:00','Log_Out_Time'=>null]];
$leaves=[['date_from'=>'2026-10-14','date_to'=>'2026-10-14','status'=>'Approved'],['date_from'=>'2026-10-16','date_to'=>'2026-10-16','status'=>'Pending']];
$holidays=[['holiday_date'=>'2026-10-15','kind'=>'company']];
$result=studySummary('2026-10-12','2026-10-18',$settings,$attendance,$leaves,$holidays,'','2026-10-17');
check($result===['present'=>2,'late'=>1,'absent'=>1,'leave'=>1,'holidays'=>1,'incomplete'=>1],'Summary must deduplicate attendance dates, honor grace, approved leave, nonworking holidays, weekends, and pending leave.');
$result=studySummary('2026-10-12','2026-10-18',$settings,$attendance,$leaves,$holidays,'','2026-10-16');check($result['absent']===0,'Today must not count absent.');
$baseline=studySummary('2026-10-12','2026-10-31',$settings,$attendance,[],$holidays,'','2026-10-17');$futureLeave=[['date_from'=>'2026-10-19','date_to'=>'2026-10-20','status'=>'Approved']];$result=studySummary('2026-10-12','2026-10-31',$settings,$attendance,$futureLeave,$holidays,'','2026-10-17');check($result['leave']===2 && $result['absent']===$baseline['absent'],'Future approved workday leave must be counted without counting future absences.');
$settings['shift_start']='';$result=studySummary('2026-10-12','2026-10-18',$settings,[],[],[],'','2026-10-17');check($result['absent']===null && $result['late']===null,'No lateness/absence result before shift configuration.');
$settings['shift_start']='09:00';$result=studySummary('2026-10-12','2026-10-18',$settings,[],[],[['holiday_date'=>'2026-10-15','kind'=>'special_working']],'2026-10-15','2026-10-17');check($result['absent']===2 && $result['holidays']===0,'Special working holidays and hire dates must be respected.');
check(studyDate('2026-02-28') && !studyDate('2026-02-30'),'Calendar validation');
check(!studyImage('not an image'),'Invalid image rejection');
$result=studySummary('2026-10-12','2026-10-12',$settings,[['Log_In_Date'=>'2026-10-12','Log_In_Time'=>null,'Log_Out_Time'=>null]],[],[],'','2026-10-13');check($result['present']===0 && $result['incomplete']===1,'Malformed attendance must not become a confirmed present day.');
$feature=[0.2,0.5,0.8];check(studyCrypt(studyCrypt($feature),true)===$feature,'Encrypted feature roundtrip');
echo "PASS: attendance summary cases, date validation, encrypted face template roundtrip.\n";
