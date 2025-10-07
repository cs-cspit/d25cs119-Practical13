<?php
include "db13.php";
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login13.php?msg=Please login first!");
    exit;
}

if(!isset($_GET['id'])) die("ID not specified!");
$id = intval($_GET['id']);
$stmt = $conn->prepare("DELETE FROM events13 WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();
header("Location: read_events13.php");
exit;
?>
