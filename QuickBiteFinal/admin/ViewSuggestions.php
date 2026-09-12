<?php

session_start();

include "../config/database.php";

if(isset($_POST['updateSuggestion']))
{
    $id =
    $_POST['suggestion_id'];

    $status =
    $_POST['status'];

    $reply =
    mysqli_real_escape_string(
    $conn,
    $_POST['admin_reply']
    );

    mysqli_query(
    $conn,
    "UPDATE food_suggestions
    SET
    status='$status',
    admin_reply='$reply'
    WHERE id='$id'"
    );

    $getUser =
    mysqli_query(
    $conn,
    "SELECT user_id
    FROM food_suggestions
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
    'Food suggestion was $status. Admin reply: $reply'
    )"
    );
}

$result = mysqli_query(
$conn,
"SELECT * FROM food_suggestions
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Food Suggestions</title>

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

th,td{
padding:12px;
border:1px solid #ddd;
}

th{
background:#ff6b35;
color:white;
}

</style>

</head>

<body>

<h1>Food Suggestions</h1>

<a href="SystemAdminDashboard.php">
Back Dashboard
</a>

<br><br>

<table>

<tr>

<th>ID</th>
<th>User</th>
<th>Suggestion</th>
<th>Status</th>
<th>Admin Reply</th>
<th>Date</th>
<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_name']; ?></td>

<td><?php echo $row['suggestion']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<form method="POST">

<input
type="hidden"
name="suggestion_id"
value="<?php echo $row['id']; ?>"
>

<textarea
name="admin_reply"
rows="3"
style="width:220px;"
><?php echo $row['admin_reply']; ?></textarea>

</td>

<td>

<?php echo $row['created_at']; ?>

</td>

<td>

<select name="status">

<option value="Pending">
Pending
</option>

<option value="Approved">
Approved
</option>

<option value="Rejected">
Rejected
</option>

</select>

<br><br>

<button
type="submit"
name="updateSuggestion"
>
Save
</button>

</form>

</td>

</tr>

<?php

}

?>

</table>

</body>

</html>