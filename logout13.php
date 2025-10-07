<?php
session_start();
session_unset();
session_destroy();
header("Location: login13.php?msg=Logged out successfully");
exit;
?>
