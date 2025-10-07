<?php
include "db13.php";
session_start();
$message = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users13 WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();
    if($row = $result->fetch_assoc()){
        if(password_verify($password,$row['password'])){
            $_SESSION['username'] = $username;
            header("Location: dashboard13.php");
            exit;
        } else $message = "Invalid credentials!";
    } else $message = "Invalid credentials!";
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login 13</title>
<style>
body { background:#f0f4f8; font-family: 'Segoe UI', sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.container { background:#fff; padding:35px; border-radius:12px; width:380px; box-shadow:0 10px 30px rgba(0,0,0,0.1); text-align:center; }
h2 { color:#333; margin-bottom:20px; }
input { width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc; }
button { width:100%; padding:12px; border:none; border-radius:8px; background:#6c5ce7; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s; }
button:hover { background:#341f97; }
.msg { margin-top:12px; background:#dfe6e9; color:#2d3436; padding:8px; border-radius:6px; font-weight:bold; }
a { display:block; margin-top:15px; color:#6c5ce7; text-decoration:none; }
a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
<h2>Login 13</h2>
<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<?php if(!empty($message)) echo "<div class='msg'>$message</div>"; ?>
<a href="register13.php">Register New Account</a>
</div>
</body>
</html>
