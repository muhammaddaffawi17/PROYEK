<?php
require_once 'setup.php';

// Jika sudah login dan session aktif, langsung bypass ke index.php
if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Akun login bawaan sistem
    if ($username === 'admin' && $password === 'password') {
        $_SESSION['is_logged_in'] = true; // Set penanda login
        header("Location: index.php");
        exit;
    } else {
        $error_message = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Health - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8f9fa; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: none; max-width: 400px; width: 100%; }
    </style>
</head>
<body class="p-3">

    <div class="login-card p-4 p-sm-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold m-0">🏥 Aplikasi E-Health</h3>
            <p class="text-muted small">Sistem Rekam Medis Pasien</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger small py-2"><?= $error_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label small fw-medium text-secondary">Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan admin" value="admin">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-medium text-secondary">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••" value="password">
            </div>
            <button type="submit" class="btn btn-dark w-100 py-2 fw-medium rounded-2 mt-2">Masuk ke Sistem</button>
        </form>
    </div>

</body>
</html>