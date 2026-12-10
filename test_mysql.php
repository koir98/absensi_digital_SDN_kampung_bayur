<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    echo 'MySQL connected OK, version: ' . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . "\n";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `sdn_kampung_bayur_absensi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database 'sdn_kampung_bayur_absensi' created/verified OK\n";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
