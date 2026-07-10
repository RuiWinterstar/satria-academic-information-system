<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login SATRIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">

    <div class="login-window">
        <div class="login-header">
            <h1>SATRIA</h1>
            <p>Sistem Akademik Terintegrasi</p>
        </div>

        <form action="proses_login.php" method="POST" class="login-form">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">Login</button>
        </form>
    </div>

</body>
</html>