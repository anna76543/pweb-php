<?php
// setup_database.php - Script untuk membuat database dan tabel
require_once 'config.php';

try {
    // Membuat database jika belum ada
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    echo "Database '" . DB_NAME . "' berhasil dibuat atau sudah ada.<br>";
    
    // Pilih database
    $pdo->exec("USE " . DB_NAME);
    
    // Membuat tabel todos
    $sql = "CREATE TABLE IF NOT EXISTS todos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        task VARCHAR(255) NOT NULL,
        is_completed TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "Tabel 'todos' berhasil dibuat atau sudah ada.<br>";
    
    echo "<br><a href='index.php'>Lihat Aplikasi To-Do List</a>";
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>