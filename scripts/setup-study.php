<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../config/database.php';$db=(new Database())->getConnection(true);
$tables=[
'app_settings'=>'setting_key VARCHAR(64) PRIMARY KEY, setting_value TEXT NOT NULL',
'app_holidays'=>"holiday_date DATE PRIMARY KEY, name VARCHAR(150) NOT NULL, kind VARCHAR(30) NOT NULL, source TEXT NULL",
'app_faces'=>'employee_id VARCHAR(50) PRIMARY KEY, encrypted_feature TEXT NOT NULL, enrolled_by INT NOT NULL, enrolled_at DATETIME NOT NULL',
'app_clock'=>'id INT AUTO_INCREMENT PRIMARY KEY, employee_id VARCHAR(50) NOT NULL, work_date DATE NOT NULL, time_in DATETIME NOT NULL, time_out DATETIME NULL, attendance_id INT NULL, UNIQUE KEY employee_day(employee_id,work_date)',
'app_leave'=>"id INT AUTO_INCREMENT PRIMARY KEY, employee_id VARCHAR(50) NOT NULL, date_from DATE NOT NULL, date_to DATE NOT NULL, reason TEXT NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'Pending', reviewed_by INT NULL, created_at DATETIME NOT NULL, reviewed_at DATETIME NULL",
'app_verified_email'=>'employee_id VARCHAR(50) PRIMARY KEY, email VARCHAR(254) NOT NULL, verified_at DATETIME NULL, token_hash VARCHAR(64) NULL, expires_at DATETIME NULL',
'app_mail'=>"id INT AUTO_INCREMENT PRIMARY KEY, employee_id VARCHAR(50) NOT NULL, recipient VARCHAR(254) NOT NULL, subject VARCHAR(200) NOT NULL, body MEDIUMTEXT NOT NULL, kind VARCHAR(20) NOT NULL, payslip_id INT NULL, status VARCHAR(20) NOT NULL DEFAULT 'Queued', attempts INT NOT NULL DEFAULT 0, last_error TEXT NULL, created_at DATETIME NOT NULL, sent_at DATETIME NULL",
'app_audit'=>'id INT AUTO_INCREMENT PRIMARY KEY, actor_id INT NOT NULL, event VARCHAR(100) NOT NULL, employee_id VARCHAR(50) NULL, detail TEXT NULL, created_at DATETIME NOT NULL'
];
foreach($tables as $name=>$columns)$db->exec("CREATE TABLE IF NOT EXISTS `$name` ($columns) ENGINE=InnoDB DEFAULT CHARSET=utf8");
$settings=['shift_start'=>'','shift_end'=>'','workdays'=>'1,2,3,4,5','grace_minutes'=>'0','face_threshold'=>'0.45'];
$stmt=$db->prepare('INSERT IGNORE INTO app_settings(setting_key,setting_value) VALUES (?,?)');foreach($settings as $key=>$value)$stmt->execute([$key,$value]);
if(!file_exists(__DIR__.'/../storage/face.key'))file_put_contents(__DIR__.'/../storage/face.key',random_bytes(32));
echo "Study workflow tables ready. Existing business records preserved.\n";
