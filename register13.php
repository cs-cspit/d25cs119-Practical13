<?php
include "db13.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)) {
        $message = " All fields are required!";
    } elseif(strlen($username) < 3) {
        $message = " Username must be at least 3 characters!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users13 (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed);

        if ($stmt->execute()) {
            $message = " Registration successful! <a href='login13.php'>Login here</a>";
        } else {
            $message = " Username already exists!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register 13</title>
    <style>
        body { background:#f5f0ff; font-family:Arial; display:flex; justify-content:center; align-items:center; height:100vh; }
        .box { background:#ca79e0; padding:25px; border-radius:12px; width:350px; color:white; text-align:center; }
        input { width:90%; padding:10px; margin:8px 0; border-radius:5px; border:none; }
        button { width:95%; padding:10px; background:#8e2f9e; border:none; color:white; border-radius:6px; cursor:pointer; }
        .msg { margin-top:10px; background:white; color:#8e2f9e; padding:6px; border-radius:6px; font-weight:bold; }
        a { color:yellow; text-decoration:none; }
    </style>
</head>
<body>
<div class="box">
    <h2> Register 13</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Register</button>
    </form>
    <?php if(!empty($message)) echo "<p class='msg'>$message</p>"; ?>
    <p>Already registered? <a href="login13.php">Login</a></p>
</div>
</body>
</html>
