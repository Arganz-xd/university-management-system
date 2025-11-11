<?php
require '../controllers/functions.php';

// cek ketika tombol register diklik
if (isset($_POST["register"])) {
    if (register($_POST) > 0) {
        echo "<script>
                alert('Registrasi berhasil!');
              </script>";
    } else {
        echo mysqli_error($conn);
    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../src/styles/login-style.css">
</head>

<body>
    <div class="container">
        <h1>Register</h1>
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
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" name="confirm-password" id="confirm-password" required>
                    </li>
                    <li>
                        <button type="submit" name="register">REGISTER</button>
                    </li>
                </ul>
            </form>
            <p>Already have account?</p>
            <a href="login.php">Sign In</a>
        </div>
    </div>
</body>

</html>