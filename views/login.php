<?php
require '../controllers/functions.php'; // panggil file functions.php

// cek ketika tombol login diklik
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

    // cek apakah query $result berhasil atau tidak
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result); // ambil hasil query $result, sekaligus mengubahnya menjadi array assosiative

        // cek jika username dan password sama atau tidak seperti yang di database
        if ($username === $row["username"] && $password === $row["password"]) {
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../src/styles/login-style.css">
</head>

<body>
    <div class="container">
        <h1>Login</h1>
        <?php if (isset($error)): ?>
            <p>Wrong Username / Password!</p>
        <?php endif; ?>
        <div class="form-container">
            <form action="" method="post">
                <ul>
                    <li>
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" autofocus required>
                    </li>
                    <li>
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>
                    </li>
                    <li>
                        <button type="submit" name="login">LOGIN</button>
                    </li>
                </ul>
            </form>
            <p>or</p>
            <a href="register.php">Sign Up</a>
        </div>
    </div>
</body>

</html>