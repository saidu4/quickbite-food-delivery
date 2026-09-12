<?php

session_start();

include "../config/database.php";

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'system_admin'
)
{
header("Location: ../login.php");
exit();
}

$message = "";
if(isset($_POST['sendReply']))
{
    $id =
    $_POST['complaint_id'];

    $reply =
    mysqli_real_escape_string(
    $conn,
    $_POST['admin_reply']
    );

    mysqli_query(
    $conn,
    "UPDATE complaints
    SET status='Resolved'
    WHERE id='$id'"
    );

    $getUser =
    mysqli_query(
    $conn,
    "SELECT user_id
    FROM complaints
    WHERE id='$id'"
    );

    $user =
    mysqli_fetch_assoc(
    $getUser
    );

    mysqli_query(
    $conn,
    "INSERT INTO notifications
    (
    user_id,
    message
    )
    VALUES
    (
    '".$user['user_id']."',
    'Your complaint has been resolved.'
    )"
    );
    $message =
    "Reply sent successfully.";
}

/* UPDATE STATUS */

if(isset($_GET['resolve']))
{
$id = $_GET['resolve'];

mysqli_query(
$conn,
"UPDATE complaints
SET status='Resolved'
WHERE id='$id'"
);

$message =
"Complaint marked as Resolved.";
}

$result =
mysqli_query(
$conn,
"SELECT

complaints.*,
users.name

FROM complaints

LEFT JOIN users
ON complaints.user_id = users.id

ORDER BY complaints.id DESC"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Customer Complaints</title>

<style>

body{
font-family:Arial;
padding:30px;
background:#f4f4f4;
}

table{
width:100%;
background:white;
border-collapse:collapse;
}

th,
td{
padding:12px;
border:1px solid #ddd;
}

th{
background:#ff6b35;
color:white;
}

.resolve-btn{
background:green;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:5px;
}

.open{
color:red;
font-weight:bold;
}

.resolved{
color:green;
font-weight:bold;
}

</style>

</head>

<body>

<h1>Customer Complaints</h1>

<a href="SystemAdminDashboard.php">
Back Dashboard
</a>

<hr>

<?php

if($message!="")
{
echo "<p><b>$message</b></p>";
}

?>

<table>

<tr>

<th>ID</th>
<th>Customer</th>
<th>Complaint</th>
<th>Admin Reply</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>

<?php

while(
$row =
mysqli_fetch_assoc($result)
)
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['complaint']; ?></td>

<td>

<form method="POST">

<input
type="hidden"
name="complaint_id"
value="<?php echo $row['id']; ?>"
>

<textarea
name="admin_reply"
rows="3"
style="width:220px;"
placeholder="Reply to customer"
><?php echo $row['admin_reply']; ?></textarea>

<br><br>

<button
type="submit"
name="sendReply"
>
Send Reply
</button>

</form>

</td>

<td>

<?php

if($row['status']=="Resolved")
{
echo "<span class='resolved'>Resolved</span>";
}
else
{
echo "<span class='open'>Open</span>";
}

?>

</td>

<td>
<?php echo $row['created_at']; ?>
</td>

<td>

<a href="?resolve=<?php echo $row['id']; ?>">
Resolve
</a>

</td>

</tr>

<?php

}

?>

</table>

</body>

</html>
