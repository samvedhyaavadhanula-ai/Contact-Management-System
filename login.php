<?php
session_start();

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username === "admin" && $password === "1234"){
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();
    } else {
        echo "<h3 style='color:red;'>Invalid Username or Password</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>

<body style="text-align:center; margin-top:150px;">

<h2>Login</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button type="submit" name="login">Login</button>
</form>

</body>
</html>