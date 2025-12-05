<?php
session_start();
include 'config.php';

// Jika admin sudah login → langsung masuk dashboard
if (isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit();
}

// Jika tombol login ditekan
if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Ambil admin dari database
    $check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' LIMIT 1");

    if (mysqli_num_rows($check) === 1) {
        $row = mysqli_fetch_assoc($check);

        // Validasi password (tanpa hashing sesuai data kamu)
        if ($password === $row['password']) {
            $_SESSION['admin'] = $row['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Akun admin tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - Flezzi Store</title>

    <style>
        body {
            margin: 0;
            background: #fafafa;
            font-family: Arial, sans-serif;
        }

        .login-box {
            width: 380px;
            margin: 100px auto;
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0px 6px 18px rgba(0,0,0,0.15);
            text-align: center;
        }

        h2 {
            color: #ff1e78;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .input-box {
            width: 100%;
            margin-top: 15px;
        }

        .input-box input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 16px;
        }

        .btn-login {
            width: 100%;
            background: #ff1e78;
            border: none;
            margin-top: 25px;
            padding: 12px;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
        }

        .btn-login:hover {
            opacity: 0.9;
        }

        .error {
            background: #ffe5e5;
            padding: 10px;
            margin-top: 15px;
            color: #c20000;
            border-radius: 8px;
        }

        .back-home {
            margin-top: 15px;
            display: inline-block;
            text-decoration: none;
            color: #777;
        }
    </style>
</head>
<body>

<div class="login-box">

    <h2>Admin Login</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="input-box">
            <input type="text" name="username" placeholder="Username Admin" required>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button class="btn-login" type="submit" name="login">Login</button>

    </form>

    <a class="back-home" href="index.php">← Kembali ke Beranda</a>

</div>

</body>
</html>