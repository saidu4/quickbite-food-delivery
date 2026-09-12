<?php

session_start();

include "../config/database.php";

$message = "";

if(isset($_POST['addFood']))
{
    $food_name = $_POST['food_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    mysqli_query(
        $conn,
        "INSERT INTO foods
        (
        food_name,
        category,
        price,
        description
        )
        VALUES
        (
        '$food_name',
        '$category',
        '$price',
        '$description'
        )"
    );

    $message =
    "Food Added Successfully!";
}

?>

<!DOCTYPE html>
<html>

<head>
<title>Add Food</title>
</head>

<body>

<h1>Add Food</h1>

<a href="ManageFoodMenu.php">
Back
</a>

<hr>

<?php echo $message; ?>

<form method="POST">

<input
type="text"
name="food_name"
placeholder="Food Name"
required>

<br><br>

<input
type="text"
name="category"
placeholder="Category"
required>

<br><br>

<input
type="number"
step="0.01"
name="price"
placeholder="Price"
required>

<br><br>

<textarea
name="description"
placeholder="Description"
required></textarea>

<br><br>

<button
type="submit"
name="addFood">
Add Food
</button>

</form>

</body>
</html>