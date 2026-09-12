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

$message = "";

if(isset($_POST['updateStatus']))
{
    $orderId = $_POST['order_id'];
    $status = $_POST['status'];

    mysqli_query(
    $conn,
    "UPDATE orders
    SET status='$status'
    WHERE id='$orderId'"
    );

    $message =
    "Delivery Status Updated!";
}

$orders = mysqli_query(
$conn,
"SELECT * FROM orders
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>
<title>Update Delivery Status</title>
</head>

<body>

<h1>Update Delivery Status</h1>

<a href="DriverDashboard.php">
Back Dashboard
</a>

<hr>

<?php

if($message!="")
{
echo "<h3>$message</h3>";
}

?>

<form method="POST">

<label>
Order ID
</label>

<br><br>

<select name="order_id">

<?php

while($row=mysqli_fetch_assoc($orders))
{

?>

<option
value="<?php echo $row['id']; ?>"
>

Order #<?php echo $row['id']; ?>

</option>

<?php

}

?>

</select>

<br><br>

<label>
Status
</label>

<br><br>

<select name="status">

<option value="Out For Delivery">
Out For Delivery
</option>

<option value="Delivered">
Delivered
</option>

<option value="Failed Delivery">
Failed Delivery
</option>

</select>

<br><br>

<button
type="submit"
name="updateStatus">
Update Status
</button>

</form>

</body>

</html>