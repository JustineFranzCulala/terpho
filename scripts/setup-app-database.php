<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/../config/runtime.php';
$host=getenv('TERPHO_DB_HOST')?:'127.0.0.1';
$database=getenv('TERPHO_DB_NAME')?:'db_terpho';
$admin=getenv('TERPHO_DB_ADMIN_USER');
$adminPassword=getenv('TERPHO_DB_ADMIN_PASSWORD');
if(!$admin || $adminPassword===false){fwrite(STDERR,"Set TERPHO_DB_ADMIN_USER and TERPHO_DB_ADMIN_PASSWORD in this PowerShell session.\n");exit(2);}
if(!preg_match('/^[a-zA-Z0-9_.:-]+$/',$host)||!preg_match('/^[a-zA-Z0-9_]+$/',$database)){fwrite(STDERR,"Invalid database host or name.\n");exit(2);}
$appUser='terpho_hris_app';$appHost='127.0.0.1';$path=__DIR__.'/../storage/database.local.php';$temp=$path.'.tmp';
try{
    $db=new PDO('mysql:host='.$host.';dbname='.$database.';charset=utf8mb4',$admin,$adminPassword,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    $appPassword=bin2hex(random_bytes(32));$quoted=$db->quote($appPassword);
    $check=$db->prepare('SELECT COUNT(*) FROM mysql.user WHERE User=? AND Host=?');$check->execute([$appUser,$appHost]);
    if((int)$check->fetchColumn())$db->exec("ALTER USER '$appUser'@'$appHost' IDENTIFIED BY $quoted");
    else $db->exec("CREATE USER '$appUser'@'$appHost' IDENTIFIED BY $quoted");
    $db->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON `$database`.* TO '$appUser'@'$appHost'");
    $config=['host'=>$host,'database'=>$database,'username'=>$appUser,'password'=>$appPassword];
    $contents="<?php\nreturn ".var_export($config,true).";\n";
    if(file_put_contents($temp,$contents,LOCK_EX)!==strlen($contents)||!rename($temp,$path))throw new RuntimeException('Unable to write protected database configuration.');
    echo "Restricted application database account configured.\n";
}catch(Throwable $error){
    @unlink($temp);
    fwrite(STDERR,'Database setup failed: '.get_class($error)."\n");
    exit(1);
}
