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

$message = "";

if(isset($_SESSION['success_message']))
{
    $message =
    $_SESSION['success_message'];

    unset($_SESSION['success_message']);
}

if(isset($_POST['updateOrder']))
{
    $orderId = $_POST['order_id'];
    $status = $_POST['status'];
    $driverId = $_POST['driver_id'];

    mysqli_query(
    $conn,
    "UPDATE orders
    SET
    status='$status',
    driver_id='$driverId'
    WHERE id='$orderId'"
    );

    $driverQuery = mysqli_query(
    $conn,
    "SELECT name
    FROM users
    WHERE id='$driverId'"
    );

    $driver = mysqli_fetch_assoc(
    $driverQuery
    );

    $_SESSION['success_message'] =
    "Order #".$orderId.
    " has been ".$status.
    " and assigned to ".
    $driver['name'].".";

    header("Location: UpdateOrderStatus.php");
    exit();
}

$orders = mysqli_query(
$conn,
"SELECT *
FROM orders
ORDER BY id DESC"
);

$drivers = mysqli_query(
$conn,
"SELECT *
FROM users
WHERE role='driver'"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Update Order Status</title>

<style>

body{
font-family:Arial,sans-serif;
background:#f4f4f4;
padding:30px;
}

.container{
max-width:800px;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h1{
margin-top:0;
}

.success{
background:#d4edda;
color:#155724;
padding:15px;
border-radius:5px;
margin-bottom:20px;
}

label{
font-weight:bold;
}

select{
width:250px;
padding:10px;
margin-top:5px;
margin-bottom:20px;
}

button{
background:#ff6b35;
color:white;
border:none;
padding:12px 20px;
cursor:pointer;
font-size:15px;
}

button:hover{
opacity:0.9;
}

.back-link{
display:inline-block;
margin-bottom:20px;
font-weight:bold;
color:#ff6b35;
text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h1>Update Order Status</h1>

<a
class="back-link"
href="RestaurantAdminDashboard.php">
← Back Dashboard
</a>

<hr>

<?php

if($message!="")
{
echo "<div class='success'>$message</div>";
}

?>

<form method="POST">

<label>
Order
</label>

<br><br>

<select
name="order_id"
required
>

<?php

while($order=mysqli_fetch_assoc($orders))
{

?>

<option
value="<?php echo $order['id']; ?>"
>

Order #<?php echo $order['id']; ?>

</option>

<?php

}

?>

</select>

<br><br>

<label>
Assign Driver
</label>

<br><br>

<select
name="driver_id"
required
>

<?php

while($driver=mysqli_fetch_assoc($drivers))
{

?>

<option
value="<?php echo $driver['id']; ?>"
>

<?php echo $driver['name']; ?>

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

<select
name="status"
required
>

<option value="Accepted">
Accepted
</option>

<option value="Preparing">
Preparing
</option>

<option value="Ready For Delivery">
Ready For Delivery
</option>

<option value="Rejected">
Rejected
</option>

</select>

<br><br>

<button
type="submit"
name="updateOrder"
>
Update Order
</button>

</form>

</div>

</body>

</html>