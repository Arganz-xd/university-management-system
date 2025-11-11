<?php
require 'connection.php';

function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;

}

function register($data)
{
    global $conn;

    $username = $data["username"];
    $password = $data["password"];
    $confirm_password = $data["confirm-password"];

    $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");

    // cek apakah username sudah digunakan atau belum
    if (mysqli_fetch_assoc($result)) {
        echo "<script>
                alert('Username sudah digunakan!');
              </script>";
        return false;
    }

    // cek confirm password
    if ($password !== $confirm_password) {
        echo "<script>
                alert('Password tidak sama!');
              </script>";
        return false;
    }

    // insert data ke dalam database
    mysqli_query($conn, "INSERT INTO users VALUES('', '$username', '$password', 'user')");

    return mysqli_affected_rows($conn);
}