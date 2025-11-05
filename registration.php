<?php
include 'koneksi.php';
if(isset($_post['registration'])){
    $username=$_post['username'];
    $nama = $_post['nl'];
    $password = password_hash($_post['password'], password_default);
    
    $query= "insert into user (username, password, nl) values ('$username', '$password', '$nama')";
    $result = mysqli_query($koneksi, $query);

    if($result){
        echo "<script>alert('Registrasi berhasil! Silahkan login.');
        window.location='login.php';</script>";
    } else{
        echo "Gagal mendaftar!";
    }
}?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="conlog">
    <h1>Registration</h2>
    <form method="post">
        <fieldset>
        <table>
            <tr>
                <td>
                    <label for="nl"> masukan nama lengkap: </label>
                </td>
                <td>
                    <input type="text" name="nl" placeholder="nama lengkap" required><br>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="username"> masukan username: </label>
                </td>
                <td>
                    <input type="text" name="username" placeholder="username" required><br>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="password"> masukan password: </label>
                </td>
                <td>
                    <input type="password" name="password" placeholder="password" required><br>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center">
                    <button type="submit" name="registration">Register</button>
                </td>
            </tr>
    </table>
    </fieldset>
</form>
            <h3>Already have an account? <a href="login.php">Login here</a></h3>
</div>
</body>
</html>