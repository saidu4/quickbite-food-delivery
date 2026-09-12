<?php

session_start();

include "config/database.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

$result =
mysqli_query(
$conn,
"SELECT *
FROM notifications
WHERE user_id='$userId'
ORDER BY id DESC"
);

mysqli_query(
$conn,
"UPDATE notifications
SET is_read=1
WHERE user_id='$userId'"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Notifications</title>

<style>

body{
font-family:Arial;
padding:30px;
background:#f4f4f4;
}

.notification{
background:white;
padding:15px;
margin-bottom:15px;
border-radius:8px;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.time{
color:gray;
font-size:12px;
}

</style>

</head>

<body>

<h1>🔔 Notifications</h1>

<a href="index.php">
← Back Home
</a>

<hr>

<?php

if(mysqli_num_rows($result)==0)
{
    echo "<p>No notifications available.</p>";
}

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="notification">

<p>
<?php echo $row['message']; ?>
</p>

<p class="time">
<?php echo $row['created_at']; ?>
</p>

</div>

<?php

}

?>

</body>

</html>