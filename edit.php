<?php
session_start();
include 'koneksi.php';


if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}


if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = intval($_GET['id']);
$error = '';

if ($id <= 0) {
    header('Location: dashboard.php');
    exit();
}


$stmt = $conn->prepare('SELECT id, nama FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();


if (!$user) {
    header('Location: dashboard.php');
    exit();
}


if (isset($_POST['update'])) {
    $nama = trim($_POST['nama']);
    $password = trim($_POST['password']);

    if ($nama === '' || $password === '') {
        $error = 'Nama dan password baru harus diisi.';
    } else {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        $updateStmt = $conn->prepare('UPDATE users SET nama = ?, password = ? WHERE id = ?');
        $updateStmt->bind_param('ssi', $nama, $hashPassword, $id);
        $success = $updateStmt->execute();
        $updateStmt->close();

        if ($success) {
            header('Location: dashboard.php');
            exit();
        }

        $error = 'Gagal memperbarui data. Silakan coba lagi.';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <div class="container">
        <h1>Edit User</h1>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" action="edit.php?id=<?php echo htmlspecialchars($id); ?>">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>

            <label for="password">Password Baru</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" name="update" value="Simpan Perubahan">
        </form>

        <a class="cancel-button" href="dashboard.php">Kembali ke Dashboard</a>
    </div>
</body>
</html>