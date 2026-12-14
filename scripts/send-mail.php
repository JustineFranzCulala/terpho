<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../config/database.php';require __DIR__.'/../backend/study-functions.php';require __DIR__.'/../backend/study-mail.php';
$db=(new Database())->getConnection();
for($i=0;$i<20;$i++){ $result=studySendNext($db);echo $result['message'],PHP_EOL;if(!$result['sent'])break; }
