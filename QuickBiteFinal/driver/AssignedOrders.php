<?php

session_start();

include "../config/database.php";

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'driver'
)
{
header("Location: ../login.php");
exit();
}

$driverId = $_SESSION['user_id'];

$orders = mysqli_query(
$conn,
"SELECT * FROM orders
WHERE driver_id='$driverId'
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>
<title>Assigned Orders</title>
</head>

<body>

<h1>Assigned Orders</h1>

<a href="DriverDashboard.php">
Back Dashboard
</a>

<hr>

<table border="1" cellpadding="10">

<tr>

<th>Order ID</th>
<th>Customer ID</th>
<th>Total Price</th>
<th>Address</th>
<th>Status</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($orders))
{

?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['customer_id']; ?>
</td>

<td>
$<?php echo $row['total_price']; ?>
</td>

<td>
<?php echo $row['delivery_address']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>

</tr>

<?php

}

?>

</table>

</body>

</html>