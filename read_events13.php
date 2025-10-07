<?php
include "db13.php";
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login13.php?msg=Please login first!");
    exit;
}

$result = $conn->query("SELECT * FROM events13 ORDER BY event_date ASC");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>View Events 13</title>
<style>
body { background:#f7f9fc; font-family: 'Segoe UI', sans-serif; margin:0; padding:0; display:flex; justify-content:center; }
.container { background:#fff; padding:30px; border-radius:12px; margin:30px 0; width:700px; box-shadow:0 10px 30px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#333; margin-bottom:20px; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; border-bottom:1px solid #ccc; text-align:left; }
th { background:#6c5ce7; color:#fff; border-radius:6px; }
tr:nth-child(even) { background:#f1f3f6; }
a.btn { padding:6px 12px; border-radius:6px; text-decoration:none; color:#fff; margin-right:6px; font-weight:bold; transition:0.3s; }
a.edit { background:#00b894; }
a.edit:hover { background:#019875; }
a.delete { background:#d63031; }
a.delete:hover { background:#b71c1c; }
a.back { display:inline-block; margin-top:15px; color:#6c5ce7; text-decoration:none; }
a.back:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
<h2>All Events</h2>
<table>
<tr><th>ID</th><th>Title</th><th>Description</th><th>Date</th><th>Actions</th></tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['title']) ?></td>
<td><?= htmlspecialchars($row['description']) ?></td>
<td><?= $row['event_date'] ?></td>
<td>
<a class="btn edit" href="edit_event13.php?id=<?= $row['id'] ?>">Edit</a>
<a class="btn delete" href="delete_event13.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<a class="back" href="dashboard13.php">← Back to Dashboard</a>
</div>
</body>
</html>
