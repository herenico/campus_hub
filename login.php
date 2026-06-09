<?php
session_start();
include 'config.php';
$err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $err = "Nywila (Password) si sahihi!";
        }
    } else {
        $err = "Mwanafunzi mwenye barua pepe hii hayupo!";
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Campus Hub - Ingia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <span class="hub-title">Portal ya Chuo</span>
        <h2>Ingia Portal</h2>
        <?php if($err) echo "<p class='err'>$err</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email ya Mwanafunzi" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Ingia Portali</button>
        </form>
        <p class="link-text">Haujasajiliwa bado? <a href="register.php">Jisajili Hapa</a></p>
    </div>
</body>
</html>