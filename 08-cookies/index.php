<?php
// Cek apakah cookie sudah ada
if (isset($_COOKIE['username'])) {
    $username = $_COOKIE['username'];
} else {
    $username = "";
}

// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];

    // Simpan ke cookie selama 1 jam (3600 detik)
    setcookie("username", $username, time() + 3600);

    // Refresh halaman agar cookie langsung terbaca
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Cookie Sederhana</title>
</head>
<body>

<div class="container">
    <?php if ($username): ?>
        <h2>Selamat datang, <?php echo htmlspecialchars($username); ?>!</h2>
        <p>Cookie Anda disimpan selama 1 jam.</p>
        <a href="logout.php">Hapus Cookie</a>
    <?php else: ?>
        <h2>Masukkan Nama Anda</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Nama Anda" required>
            <button type="submit">Simpan</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
