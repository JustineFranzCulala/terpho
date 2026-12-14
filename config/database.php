<?php
require_once __DIR__.'/runtime.php';
class Database {
    public $conn;
    public function getConnection($administrative=false) {
        $authenticatedWebRequest=PHP_SAPI!=='cli' && basename($_SERVER['SCRIPT_FILENAME'])!=='login.php';
        if($authenticatedWebRequest) appAuth();
        try {
            if($administrative){
                if(PHP_SAPI!=='cli')throw new RuntimeException('Administrative database connections are CLI-only.');
                $host=getenv('TERPHO_DB_HOST')?:'127.0.0.1';$database=getenv('TERPHO_DB_NAME')?:'db_terpho';
                $username=getenv('TERPHO_DB_ADMIN_USER');$password=getenv('TERPHO_DB_ADMIN_PASSWORD');
                if(!$username || $password===false)throw new RuntimeException('Set TERPHO_DB_ADMIN_USER and TERPHO_DB_ADMIN_PASSWORD for database setup tasks.');
            }else{
                $settings=__DIR__.'/../storage/database.local.php';
                if(!is_file($settings))throw new RuntimeException('Database credentials are not configured. Run scripts/setup-app-database.php from the command line.');
                $config=require $settings;
                if(!is_array($config) || empty($config['host']) || empty($config['database']) || empty($config['username']) || !array_key_exists('password',$config))throw new RuntimeException('Protected database configuration is invalid.');
                $host=$config['host'];$database=$config['database'];$username=$config['username'];$password=$config['password'];
            }
            if(!preg_match('/^[a-zA-Z0-9_.:-]+$/',(string)$host) || !preg_match('/^[a-zA-Z0-9_]+$/',(string)$database))throw new RuntimeException('Database host or name is invalid.');
            $this->conn = new PDO('mysql:host='.$host.';dbname='.$database.';charset=utf8mb4', $username, $password, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
            if($authenticatedWebRequest)appAuth($this->conn);
            return $this->conn;
        } catch (RuntimeException $e) {
            if(PHP_SAPI==='cli')throw $e;
            appJson(['message'=>$e->getMessage()],503);
        } catch (PDOException $e) {
            if (PHP_SAPI === 'cli') throw $e;
            appJson(['message'=>'Database unavailable. Check that MySQL is running in XAMPP.'],503);
        }
    }
}
