<?php
// tambah.php - Menambahkan tugas baru
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])) {
    $task = trim($_POST['task']);
    
    if (!empty($task)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO todos (task) VALUES (?)");
            $stmt->execute([$task]);
        } catch(PDOException $e) {
            die("Error menambahkan tugas: " . $e->getMessage());
        }
    }
}

// Redirect kembali ke halaman utama
header('Location: index.php');
exit();
?>