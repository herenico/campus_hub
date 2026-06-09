<?php
include 'config.php';
$msg = ""; $err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); 

    $checkEmail = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($checkEmail->num_rows > 0) {
        $err = "Email hii ishasajiliwa chuoni!";
    } else {
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        if ($conn->query($sql) === TRUE) {
            $msg = "Usajili umefanikiwa! <a href='login.php'>Ingia hapa</a>";
        } else {
            $err = "Hitilafu imetokea: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Campus Hub - Usajili</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <span class="hub-title">Campus Hub</span>
        <h3>Sajili Akaunti Mpya</h3>
        <?php if($msg) echo "<p class='msg'>$msg</p>"; ?>
        <?php if($err) echo "<p class='err'>$err</p>"; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Jina Kamili la Mwanafunzi" required>
            <input type="email" name="email" placeholder="Barua Pepe (Email)" required>
            <input type="password" name="password" placeholder="Nywila (Password)" required>
            <button type="submit">Sajili Akaunti</button>
        </form>
        <p class="link-text">Umeshajisajili? <a href="login.php">Ingia (Login)</a></p>
    </div>
</body>
</html>