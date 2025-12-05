<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Flezzi Store</title>
    <style>
        body {
            font-family: Arial;
            background: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: white;
            padding: 25px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        }
        h2 {
            margin-top: 0;
            text-align: center;
            color: #ff1e78;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #ff1e78;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.9;
        }
        .error {
            text-align: center;
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .back {
            text-align: center;
            margin-top: 10px;
        }
        .back a {
            text-decoration: none;
            color: #ff1e78;
        }

        .back a {
            padding: 5px 10px;
            background: #ff1e78;
            color: white;
            border-radius: 5px;
            margin: 0 5px;
            display: inline-block;
        }
        .back a:hover {
            opacity: 0.9;
        }

        .bottom-links {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 12px;
}

.bottom-links a {
    background: #ff1e78;
    padding: 7px 15px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 13px;
    transition: 0.2s;
}

.bottom-links a:hover {
    opacity: 0.85;
}
    </style>
</head>
<body>

<div class="box">
    <h2>Login</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="error"><?php echo $_GET['error']; ?></div>
    <?php endif; ?>

    <form method="POST" action="login_process.php">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Masuk</button>
</form>

    <div class="bottom-links">
    <a href="index.php">Beranda</a>
    <a href="register.php">Register</a>
</div>
</div>

</body>
</html>