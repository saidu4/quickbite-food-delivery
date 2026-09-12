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

if(isset($_POST['reportIssue']))
{
    $orderId = $_POST['order_id'];

    $issue =
    $_POST['issue_description'];

    $driverId =
    $_SESSION['user_id'];

    mysqli_query(
    $conn,
    "INSERT INTO delivery_issues
    (
    order_id,
    driver_id,
    issue_description
    )
    VALUES
    (
    '$orderId',
    '$driverId',
    '$issue'
    )"
    );

    $message =
    "Issue Report Submitted!";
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
<title>Report Delivery Issue</title>
</head>

<body>

<h1>Report Delivery Issue</h1>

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
Issue Description
</label>

<br><br>

<textarea
name="issue_description"
rows="6"
cols="50"
required>
</textarea>

<br><br>

<button
type="submit"
name="reportIssue">
Submit Issue
</button>

</form>

</body>

</html>