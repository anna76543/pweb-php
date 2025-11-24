<?php
// index.php - Menampilkan daftar tugas
require_once 'config.php';

// Fungsi untuk mengambil semua tugas
function getAllTodos($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM todos ORDER BY created_at DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk menandai tugas sebagai selesai
if (isset($_POST['complete_task'])) {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("UPDATE todos SET is_completed = 1 WHERE id = ?");
    $stmt->execute([$id]);
}

// Fungsi untuk menghapus tugas
if (isset($_POST['delete_task'])) {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM todos WHERE id = ?");
    $stmt->execute([$id]);
}

// Ambil semua tugas
$todos = getAllTodos($pdo);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List Sederhana</title>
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
        .task {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            margin: 10px 0;
            border-bottom: 1px solid #eee;
            align-items: center;
        }
        .completed {
            text-decoration: line-through;
            color: #888;
        }
        form {
            display: inline;
        }
        button {
            margin-left: 5px;
            padding: 5px 10px;
            cursor: pointer;
        }
        .add-form {
            margin: 20px 0;
            display: flex;
        }
        .add-form input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .add-form button {
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>To-Do List Sederhana</h1>

        <!-- Form untuk menambah tugas baru -->
        <form action="tambah.php" method="post" class="add-form">
            <input type="text" name="task" placeholder="Tambahkan tugas baru..." required>
            <button type="submit">Tambah</button>
        </form>

        <!-- Daftar tugas -->
        <div class="task-list">
            <?php if (count($todos) > 0): ?>
                <?php foreach ($todos as $todo): ?>
                    <div class="task <?php echo $todo['is_completed'] ? 'completed' : ''; ?>">
                        <span><?php echo htmlspecialchars($todo['task']); ?></span>
                        <div>
                            <?php if (!$todo['is_completed']): ?>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $todo['id']; ?>">
                                    <button type="submit" name="complete_task">Selesai</button>
                                </form>
                            <?php endif; ?>
                            <a href="edit.php?id=<?php echo $todo['id']; ?>" style="margin-left: 5px; padding: 5px 10px; background-color: #ffc107; color: white; text-decoration: none; border-radius: 4px;">Edit</a>
                            <form method="post" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                                <input type="hidden" name="id" value="<?php echo $todo['id']; ?>">
                                <button type="submit" name="delete_task" style="background-color: #dc3545; color: white;">Hapus</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #888;">Belum ada tugas. Tambahkan tugas baru!</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>