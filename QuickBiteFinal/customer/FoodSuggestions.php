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

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $userName =
    $_SESSION['name'];

    $foodName =
    mysqli_real_escape_string(
    $conn,
    $_POST['food_name']
    );

    $description =
    mysqli_real_escape_string(
    $conn,
    $_POST['description']
    );

    $suggestion =
    $foodName .
    " - " .
    $description;

    $sql =
    "INSERT INTO food_suggestions
    (
    user_name,
    suggestion
    )
    VALUES
    (
    '$userName',
    '$suggestion'
    )";

    if(mysqli_query($conn,$sql))
    {
        $message =
        "SUCCESS: Suggestion saved into database!";
    }
    else
    {
        $message =
        "MYSQL ERROR: "
        .
        mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Food Suggestions</title>

<style>

body{
font-family:Arial;
padding:30px;
}

input,
textarea{
width:400px;
padding:10px;
}

button{
background:#ff6b35;
color:white;
border:none;
padding:10px 20px;
cursor:pointer;
}

.message{
font-weight:bold;
margin:15px 0;
}

</style>

</head>

<body>

<h1>Food Suggestions</h1>

<a href="../index.php">
Back To QuickBite Home
</a>

<hr>

<?php

if($message != "")
{
echo "<div class='message'>$message</div>";
}

?>

<form method="POST">

<label>
Food Name
</label>

<br><br>

<input
type="text"
name="food_name"
required>

<br><br>

<label>
Description
</label>

<br><br>

<textarea
name="description"
rows="5"
required></textarea>

<br><br>

<button
type="submit">

Submit Suggestion

</button>

</form>

</body>

</html>
