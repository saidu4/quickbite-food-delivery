<?php

session_start();

include "../config/database.php";

$result = mysqli_query(
$conn,
"SELECT * FROM delivery_issues
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Delivery Issues</title>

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

<h1>Driver Delivery Issues</h1>

<a href="SystemAdminDashboard.php">
Back Dashboard
</a>

<br><br>

<table>

<tr>

<th>ID</th>
<th>Order ID</th>
<th>Driver ID</th>
<th>Issue</th>
<th>Date</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['order_id']; ?></td>

<td><?php echo $row['driver_id']; ?></td>

<td><?php echo $row['issue_description']; ?></td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php

}

?>

</table>

</body>

</html>