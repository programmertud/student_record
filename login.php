<?php
// login.php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isset($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute(array($username));
    $user = $stmt->fetch();

    if ($user && sha1($password) == $user['password']) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        redirect('dashboard.php');
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background: #0f172a; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 400px; padding: 40px; border-radius: 20px; background: #1e293b; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.3); }
        .form-control { background: #334155; border: 1px solid #475569; color: #fff; border-radius: 10px; padding: 12px; }
        .form-control:focus { background: #334155; border-color: #4361ee; color: #fff; box-shadow: none; }
        .btn-primary { background: #4361ee; border: none; padding: 12px; border-radius: 10px; font-weight: 600; width: 100%; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h2 class="text-white fw-bold">SRMS Login</h2>
            <p class="text-secondary">Please enter your credentials</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="text-secondary mb-2 small fw-bold">USERNAME</label>
                <input type="text" name="username" class="form-control" required placeholder="Enter username">
            </div>
            <div class="mb-3">
                <label class="text-secondary mb-2 small fw-bold">PASSWORD</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary">Login Now</button>
        </form>
    </div>
</body>
</html>
