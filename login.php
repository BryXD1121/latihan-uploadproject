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
    <h2>Login</h2>
    <form method="post">
        <table>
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
            <tr colspan="2" style="text-align: right">
                <td>
                    <button type="submit" name="login">Login</button>
                </td>
            </tr>
</table>
<tr>Don't have an account? <a href="registration.php">Register here</a></tr>
</div>
</body>
</html>