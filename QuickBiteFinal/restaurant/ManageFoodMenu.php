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

$foods =
mysqli_query(
$conn,
"SELECT * FROM foods"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Food Menu</title>

<style>

table{
width:100%;
border-collapse:collapse;
}

table,th,td{
border:1px solid black;
}

th,td{
padding:10px;
}

</style>

</head>

<body>

<h1>Manage Food Menu</h1>

<a href="RestaurantAdminDashboard.php">
Back Dashboard
</a>

<hr>

<a href="AddFood.php">
Add New Food
</a>

<hr>

<table>

<tr>

<th>ID</th>
<th>Food Name</th>
<th>Category</th>
<th>Price</th>
<th>Description</th>
<th>Action</th>

</tr>

<?php

while(
$food =
mysqli_fetch_assoc($foods)
)
{

?>

<tr>

<td><?php echo $food['id']; ?></td>

<td><?php echo $food['food_name']; ?></td>

<td><?php echo $food['category']; ?></td>

<td><?php echo $food['price']; ?></td>

<td><?php echo $food['description']; ?></td>

<td>

<a href="DeleteFood.php?id=<?php echo $food['id']; ?>">
Delete
</a>

</td>

</tr>

<?php

}

?>

</table>

</body>
</html>