<?php

session_start();

include "../config/database.php";

if(
!isset($_SESSION['cart'])
)
{
$_SESSION['cart'] = [];
}

if(isset($_GET['id']))
{
$_SESSION['cart'][] =
$_GET['id'];
}

?>

<!DOCTYPE html>
<html>

<head>
<title>Shopping Cart</title>
</head>

<body>

<h1>Shopping Cart</h1>

<a href="BrowseFoods.php">
Continue Shopping
</a>

<hr>

<?php

$total = 0;

foreach(
$_SESSION['cart']
as
$foodId
)
{

$food =
mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM foods
WHERE id='$foodId'"
)
);

$total += $food['price'];

?>

<p>

<?php echo $food['food_name']; ?>

-
$<?php echo $food['price']; ?>

</p>

<?php

}

?>

<hr>

<h3>

Total:
$<?php echo $total; ?>

</h3>

<a href="PlaceOrder.php">
Place Order
</a>

</body>
</html>