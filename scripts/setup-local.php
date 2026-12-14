<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../config/database.php';
$db=(new Database())->getConnection(true);
$db->exec("CREATE TABLE IF NOT EXISTS app_admin (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, role VARCHAR(10) NOT NULL DEFAULT 'admin', employee_id VARCHAR(50) NULL)");
$db->exec("CREATE TABLE IF NOT EXISTS app_notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(50) NOT NULL,
    payslip_id BIGINT UNSIGNED NOT NULL,
    message VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY unique_employee_payslip (employee_id,payslip_id),
    KEY unread_notifications (employee_id,read_at,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8");
if (!$db->query('SELECT COUNT(*) FROM app_admin')->fetchColumn()) {
    $password='Terpho!'.bin2hex(random_bytes(5));
    $stmt=$db->prepare('INSERT INTO app_admin (username,password_hash) VALUES (?,?)');
    $stmt->execute(['admin',password_hash($password,PASSWORD_DEFAULT)]);
    echo "Administrator created\nUsername: admin\nPassword: $password\n";
} else echo "Administrator already configured. No records changed.\n";
