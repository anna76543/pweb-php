<?php
// create_table.php - Membuat tabel todo dalam database
require_once 'config.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS todos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        task VARCHAR(255) NOT NULL,
        is_completed TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "Tabel 'todos' berhasil dibuat atau sudah ada.";
} catch(PDOException $e) {
    die("Error membuat tabel: " . $e->getMessage());
}
?>