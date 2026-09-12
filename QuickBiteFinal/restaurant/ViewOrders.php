<?php

session_start();

include "../config/database.php";

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'restaurant_admin'
)
{
header("Location: ../login.php");
exit();
}

$orders = mysqli_query(
$conn,
"SELECT *
FROM orders
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>View Orders</title>

</head>

<body>

<h1>Customer Orders</h1>

<a href="RestaurantAdminDashboard.php">
Back Dashboard
</a>

<hr>

<table border="1" cellpadding="10">

<tr>

<th>Order ID</th>
<th>Customer ID</th>
<th>Total</th>
<th>Payment</th>
<th>Address</th>
<th>Status</th>
<th>Driver</th>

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
<?php echo $row['payment_method']; ?>
</td>

<td>
<?php echo $row['delivery_address']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>

<td>
<?php echo $row['driver_id']; ?>
</td>

</tr>

<?php

}

?>

</table>

</body>

</html>