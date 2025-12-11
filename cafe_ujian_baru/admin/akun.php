<?php
include '../database/connection.php';

$username = "admin";
$password = "123";

// Enkrip password
$pass_hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO admin (username, pass) VALUES ('$username', '$pass_hash')";

if(mysqli_query($conn, $query)){
    echo "Sukses! Akun admin berhasil dibuat.<br>";
    echo "User: $username <br> Pass: $password";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
