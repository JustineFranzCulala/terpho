<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../config/database.php';$db=(new Database())->getConnection(true);
$columns=$db->query('SHOW COLUMNS FROM app_admin')->fetchAll(PDO::FETCH_COLUMN);
if(!in_array('role',$columns))$db->exec("ALTER TABLE app_admin ADD role VARCHAR(10) NOT NULL DEFAULT 'admin'");
if(!in_array('employee_id',$columns))$db->exec('ALTER TABLE app_admin ADD employee_id VARCHAR(50) NULL');
$check=$db->prepare('SELECT COUNT(*) FROM app_admin WHERE username=?');$check->execute(['user']);
if(!$check->fetchColumn()) {
 $password='User!'.bin2hex(random_bytes(5));
 $stmt=$db->prepare("INSERT INTO app_admin(username,password_hash,role) VALUES (?,?,'user')");$stmt->execute(['user',password_hash($password,PASSWORD_DEFAULT)]);
 echo "User created\nUsername: user\nPassword: $password\n";
} else echo "User already exists. Existing password preserved.\n";
