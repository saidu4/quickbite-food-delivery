<?php

session_start();

include "../config/database.php";

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'customer'
)
{
header("Location: ../login.php");
exit();
}

$userId = $_SESSION['user_id'];

$orders = mysqli_query(
$conn,
"SELECT * FROM orders
WHERE customer_id='$userId'
ORDER BY created_at DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Order History</title>

<style>

table{
width:100%;
border-collapse:collapse;
}

table,th,td{
border:1px solid #ccc;
}

th,td{
padding:10px;
}

</style>

</head>

<body>

<h1>Order History</h1>

<a href="CustomerDashboard.php">
Back Dashboard
</a>

<hr>

<table>

<tr>

<th>Order ID</th>
<th>Total Price</th>
<th>Payment</th>
<th>Status</th>
<th>Date</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($orders))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
$<?php echo $row['total_price']; ?>
</td>

<td>
<?php echo $row['payment_method']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>

<td>
<?php echo $row['created_at']; ?>
</td>

</tr>

<?php

}

?>

</table>

</body>

</html>