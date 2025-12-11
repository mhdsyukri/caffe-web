<?php
session_start();
include '../database/connection.php';

// mengambil password dari database
if (isset($_POST['login_btn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $row['pass'])) {
            
            $_SESSION['login'] = true;
            $_SESSION['admin_name'] = $row['username'];
            
            header("Location: admin.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body class="login-body">

    <div class="text-center mb-4">
        <h1 class="fw-bold text-custom">☕ Admin Cafe</h1>
        <p class="text-secondary">Silakan login untuk mengelola menu</p>
    </div>

    <div class="card login-card p-4">
        <div class="card-body">
            <h4 class="text-center mb-4 fw-bold text-dark">Login Admin</h4>

            <?php if(isset($error)) : ?>
                <div class="alert alert-danger text-center py-2" style="font-size: 0.9rem;">
                    Username / Password Salah!
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <button type="submit" name="login_btn" class="btn btn-primary w-100 fw-bold mt-2">
                    Masuk
                </button>
            </form>
        </div>
    </div>

</body>
</html>