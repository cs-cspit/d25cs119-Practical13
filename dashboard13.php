<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login13.php?msg=Please login first!");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard 13</title>
<style>
body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; margin:0; display:flex; justify-content:center; align-items:center; height:100vh; }
.container { background:#fff; padding:40px; border-radius:12px; width:380px; box-shadow:0 8px 24px rgba(0,0,0,0.15); text-align:center; }
h2 { color:#333; margin-bottom:20px; }
a { display:block; margin:12px 0; padding:10px; border-radius:8px; color:#fff; text-decoration:none; background:#6c5ce7; transition:0.3s; }
a:hover { background:#341f97; }
</style>
</head>
<body>
<div class="container">
<h2>👤 Welcome, <?=htmlspecialchars($_SESSION['username'])?>!</h2>
<a href="create_event13.php">Add Event</a>
<a href="read_events13.php">View Events</a>
<a href="logout13.php">Logout</a>
</div>
</body>
</html>
