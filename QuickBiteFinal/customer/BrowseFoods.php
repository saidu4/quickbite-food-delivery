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

$foods = mysqli_query(
$conn,
"SELECT * FROM foods"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Browse Foods</title>

<style>

.food-card{
border:1px solid #ccc;
padding:15px;
margin-bottom:15px;
border-radius:10px;
}

</style>

</head>

<body>

<h1>Browse Foods</h1>

<a href="CustomerDashboard.php">
Back Dashboard
</a>

<hr>

<?php

while(
$food =
mysqli_fetch_assoc($foods)
)
{

?>

<div class="food-card">

<h3>
<?php echo $food['food_name']; ?>
</h3>

<p>
Category:
<?php echo $food['category']; ?>
</p>

<p>
Price:
$<?php echo $food['price']; ?>
</p>

<p>
<?php echo $food['description']; ?>
</p>

<a href="Cart.php?id=<?php echo $food['id']; ?>">
Add To Cart
</a>

</div>

<?php

}

?>

</body>
</html>