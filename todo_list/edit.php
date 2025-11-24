<?php
// edit.php - Mengedit tugas
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil tugas yang akan diedit
    $stmt = $pdo->prepare("SELECT * FROM todos WHERE id = ?");
    $stmt->execute([$id]);
    $todo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$todo) {
        header('Location: index.php');
        exit();
    }
    
    // Jika form disubmit, update tugas
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])) {
        $task = trim($_POST['task']);
        
        if (!empty($task)) {
            try {
                $stmt = $pdo->prepare("UPDATE todos SET task = ? WHERE id = ?");
                $stmt->execute([$task, $id]);
                
                // Redirect kembali ke halaman utama
                header('Location: index.php');
                exit();
            } catch(PDOException $e) {
                $error = "Error mengupdate tugas: " . $e->getMessage();
            }
        }
    }
} else {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas - To-Do List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Tugas</h1>
        
        <?php if (isset($error)): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="task">Tugas:</label>
                <input type="text" id="task" name="task" value="<?php echo htmlspecialchars($todo['task']); ?>" required>
            </div>
            <button type="submit">Update Tugas</button>
        </form>
        
        <a href="index.php" class="back-link">← Kembali ke Daftar Tugas</a>
    </div>
</body>
</html>