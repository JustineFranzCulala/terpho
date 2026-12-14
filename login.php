<?php
require __DIR__.'/config/database.php';
appSession();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') appJson(['message'=>'Use the sign-in form.'],405);
$data=json_decode(file_get_contents('php://input'),true) ?: [];
if (!is_array($data) || !is_string($data['username'] ?? null) || !is_string($data['password'] ?? null) || strlen($data['username'])>255 || strlen($data['password'])>4096) appJson(['message'=>'Enter a valid username and password.'],422);
$username=trim($data['username']);
$limit=appLoginRateLimit($username,'reserve');
if($limit['retry']>0){header('Retry-After: '.$limit['retry']);appJson(['message'=>'Too many sign-in attempts. Wait before trying again.'],429);}
$db=(new Database())->getConnection();
$stmt=$db->prepare('SELECT * FROM app_admin WHERE username=?');
$stmt->execute([$username]);
$user=$stmt->fetch();
// Verify a dummy hash for unknown accounts as well to reduce account timing leaks.
$validPassword=password_verify($data['password'],$user['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');
if (!$user || !$validPassword) {
    appLoginRateLimit($username,'failure',$limit['token']);
    appJson(['message'=>'Incorrect username or password.'],401);
}
appLoginRateLimit($username,'success',$limit['token']);
session_regenerate_id(true);
$_SESSION=['admin_id'=>$user['id'],'username'=>$user['username'],'role'=>$user['role'],'csrf'=>bin2hex(random_bytes(32))];
appJson(['message'=>'Signed in.']);
