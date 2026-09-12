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

if(isset($_POST['submitComplaint']))
{
    $userId = $_SESSION['user_id'];

    $complaint =
    $_POST['complaint'];

    mysqli_query(
    $conn,
    "INSERT INTO complaints
    (
    user_id,
    complaint
    )
    VALUES
    (
    '$userId',
    '$complaint'
    )"
    );

    $message =
    "Complaint Submitted Successfully!";
}

?>

<!DOCTYPE html>
<html>

<head>
<title>Complaints</title>
</head>

<body>

<h1>Submit Complaint</h1>

<a href="../index.php">
Back To QuickBite Home
</a>

<hr>

<?php

if($message!="")
{
echo "<h3>$message</h3>";
}

?>

<form method="POST">

<textarea
name="complaint"
rows="6"
cols="50"
required>
</textarea>

<br><br>

<button
type="submit"
name="submitComplaint">
Submit Complaint
</button>

</form>

</body>

</html>