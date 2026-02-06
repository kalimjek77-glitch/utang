<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Welcome | Utang Mo Bayadan Mo</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: url('utang.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    padding: 0;
}

.welcome-container {
    max-width: 450px;
    margin: 150px auto;
    background: #00000098;
    padding: 30px 35px;
    border-radius: 16px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.18);
    text-align: center;
}

.welcome-container h1 {
    color: #ffffffff;
    font-size: 30px;
    margin-bottom: 20px;
}

.welcome-container button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(90deg, #3949ab, #1a237e);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    cursor: pointer;
    margin-top: 20px;
    transition: 0.2s;
}

.welcome-container button:hover {
    background: linear-gradient(90deg, #303f9f, #0d1b75);
}
</style>

<script>
function goToLogin() {
    window.location.href = "login.php";
}
</script>
</head>

<body>

<div class="welcome-container">

    <h1>𝑾𝒆𝒍𝒄𝒐𝒎𝒆 𝒕𝒐 <br> 𝑼𝒕𝒂𝒏𝒈 𝑴𝒐, 𝑩𝒂𝒚𝒂𝒅𝒂𝒏 𝑴𝒐</h1>

    <button onclick="goToLogin()">𝐑𝐞𝐦𝐞𝐦𝐛𝐞𝐫?</button>

</div>

</body>
</html>
