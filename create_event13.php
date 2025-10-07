<?php
include "db13.php";
$message = "";
if($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $event_date = $_POST['event_date'];
    if(empty($title) || empty($event_date)) $message = "Title and Date are required!";
    else {
        $stmt = $conn->prepare("INSERT INTO events13 (title, description, event_date) VALUES (?, ?, ?)");
        $stmt->bind_param("sss",$title,$description,$event_date);
        if($stmt->execute()) $message = "Event added successfully!";
        else $message = "Failed to add event!";
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Create Event 13</title>
<style>
body { background:#f7f9fc; font-family: 'Segoe UI', sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.container { background:#fff; padding:30px; border-radius:12px; width:400px; box-shadow:0 10px 30px rgba(0,0,0,0.1); text-align:center; }
h2 { margin-bottom:20px; color:#333; }
input, textarea { width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc; }
button { width:100%; padding:12px; border:none; border-radius:8px; background:#6c5ce7; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s; }
button:hover { background:#341f97; }
.msg { margin-top:12px; background:#dfe6e9; color:#2d3436; padding:8px; border-radius:6px; font-weight:bold; }
a { display:block; margin-top:15px; color:#6c5ce7; text-decoration:none; }
a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
<h2>Add Event 13</h2>
<form method="post">
<input type="text" name="title" placeholder="Event Title" required>
<textarea name="description" placeholder="Event Description"></textarea>
<input type="date" name="event_date" required>
<button type="submit">Add Event</button>
</form>
<?php if(!empty($message)) echo "<div class='msg'>$message</div>"; ?>
<a href="read_events13.php">View All Events</a>
</div>
</body>
</html>
