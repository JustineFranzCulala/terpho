<?php
if(PHP_SAPI!=='cli')exit;
require __DIR__.'/../config/database.php';require __DIR__.'/../backend/study-functions.php';$db=(new Database())->getConnection();
$raw=file_get_contents(__DIR__.'/../storage/models/test-face.jpg');if(!studyImage('data:image/jpeg;base64,'.base64_encode($raw)))throw new Exception('Valid image rejected');
foreach(['tbl_emp_info','tbl_attendance','tbl_payslip','app_clock','app_mail','app_faces'] as $table){$column=strpos($table,'tbl_')===0?'Employee_ID':'employee_id';$count=$db->query("SELECT COUNT(*) FROM `$table` WHERE `$column` LIKE 'ST%'")->fetchColumn();echo $table,' test fixtures remaining: ',$count,PHP_EOL;}
$tables=$db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);echo 'Workflow tables: ',count(array_filter($tables,function($t){return strpos($t,'app_')===0;})),PHP_EOL;
