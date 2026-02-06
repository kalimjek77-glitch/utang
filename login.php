<?php
session_start();
include 'db.php';

$error = '';
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Listahan sang Utang</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: url('utang.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    padding: 0;
}
.login-container {
    max-width: 420px;
    margin: 120px auto;
    background: rgba(20, 19, 19, 0.49);
    padding: 30px 35px;
    border-radius: 16px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.18);
    text-align: center;
}
.login-container h2 {
    color: #ffffffff;
    font-size: 28px;
    margin-bottom: 15px;
}
.login-container input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: 1px solid #bbb;
    font-size: 16px;
}
.login-container button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #3949ab, #1a237e);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    cursor: pointer;
    margin-top: 10px;
    transition: 0.2s;
}

.login-container button:hover {
    background: linear-gradient(90deg, #303f9f, #0d1b75);
}
.error {
    color: red;
    margin-top: 10px;
    font-weight: bold;
}
.login-container a {
    display: block;
    margin-top: 15px;
    text-decoration: none;
    font-weight: bold;
    color: #ffffffff;
}
.login-container a:hover {
    text-decoration: underline;
}

</style>
</head>

<body>

<div class="login-container">

    <h2>Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <?php if($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <a href="register.php">Create an account</a>

</div>

</body>
</html>
