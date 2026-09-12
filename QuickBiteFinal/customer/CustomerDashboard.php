<?php

session_start();

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'customer'
)
{
header("Location: ../login.php");
exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Customer Dashboard</title>

<style>

body{
font-family:Arial,sans-serif;
margin:30px;
}

.card{
background:#f4f4f4;
padding:20px;
border-radius:10px;
margin-bottom:20px;
}

ul{
list-style:none;
padding:0;
}

li{
margin-bottom:15px;
}

a{
text-decoration:none;
font-weight:bold;
color:#ff6b35;
}

</style>

</head>

<body>

<div class="card">

<h1>Customer Dashboard</h1>

<h3>
Welcome,
<?php echo $_SESSION['name']; ?>
</h3>

<p>
Role: Customer
</p>

</div>

<div class="card">

<h2>Customer Menu</h2>

<ul>

<li>
<a href="BrowseFoods.php">
Browse Foods
</a>
</li>

<li>
<a href="Cart.php">
Shopping Cart
</a>
</li>

<li>
<a href="PlaceOrder.php">
Place Order
</a>
</li>

<li>
<a href="OrderHistory.php">
Order History
</a>
</li>

<li>
<a href="TrackDelivery.php">
Track Delivery
</a>
</li>

<li>
<a href="FoodSuggestions.php">
Food Suggestions
</a>
</li>

<li>
<a href="Complaints.php">
Complaints
</a>
</li>

</ul>

</div>

<div class="card">

<a href="../logout.php">
Logout
</a>

</div>

</body>

</html>