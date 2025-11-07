<?php
session_start(); // Mulai session

// Cek apakah user sudah login, jika ya, arahkan ke index.php
if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    header("location:index.php");
    exit;
}

include ('koneksi.php');
$koneksi = new Database();
$pesan = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user_data = $koneksi->login_user($username, $password);

    if($user_data){
        // Set session jika login berhasil
        $_SESSION['username'] = $user_data['username'];
        $_SESSION['tipe_user'] = $user_data['tipe_user']; // <-- Tambahkan ini
        $_SESSION['status'] = "login";
        header("location:index.php");
        exit;
    } else {
        $pesan = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Login</title>
</head>
<body>
    <h3>Form Login</h3>
    <hr>

    <?php 
    if(isset($_GET['pesan']) && $_GET['pesan'] == "logout"){
        echo "<p style='color: green;'>Anda telah berhasil logout.</p>";
    } else if(isset($_GET['pesan']) && $_GET['pesan'] == "belum_login"){
        echo "<p style='color: red;'>Anda harus login untuk mengakses halaman.</p>";
    }
    
    if($pesan != ""){
        echo "<p style='color: red;'>$pesan</p>";
    }
    ?>
    
    <form method="post" action="login.php">
        <table>
            <tr>
                <td>Username</td>
                <td>:</td>
                <td><input type="text" name="username" required/></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>:</td>
                <td><input type="password" name="password" required/></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td>
                    <input type="submit" name="tombol" value="Login"/>
                    <input type="reset" name="tombol_reset" value="Reset"/>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>