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

if(
!isset($_SESSION['cart'])
||
count($_SESSION['cart']) == 0
)
{
    die("Cart is empty!");
}

$total = 0;

foreach($_SESSION['cart'] as $foodId)
{
    $foodQuery = mysqli_query(
        $conn,
        "SELECT * FROM foods WHERE id='$foodId'"
    );

    $food = mysqli_fetch_assoc($foodQuery);

    $total += $food['price'];
}

$message = "";

if(isset($_POST['placeOrder']))
{
    $payment = $_POST['payment_method'];
    $address = $_POST['delivery_address'];

    $insertOrder = mysqli_query(
        $conn,
        "INSERT INTO orders
        (
            customer_id,
            total_price,
            payment_method,
            delivery_address,
            status
        )
        VALUES
        (
            '{$_SESSION['user_id']}',
            '$total',
            '$payment',
            '$address',
            'Pending'
        )"
    );

    if(!$insertOrder)
    {
        die(
            "Order Insert Error: "
            . mysqli_error($conn)
        );
    }

    $orderId = mysqli_insert_id($conn);

    foreach($_SESSION['cart'] as $foodId)
    {
        $insertItem = mysqli_query(
            $conn,
            "INSERT INTO order_items
            (
                order_id,
                food_id,
                quantity
            )
            VALUES
            (
                '$orderId',
                '$foodId',
                1
            )"
        );

        if(!$insertItem)
        {
            die(
                "Order Item Error: "
                . mysqli_error($conn)
            );
        }
    }

    $_SESSION['cart'] = [];

    $message = "Order Placed Successfully!";
}

?>

<!DOCTYPE html>
<html>

<head>
<title>Place Order</title>
</head>

<body>

<h1>Checkout</h1>

<p>
Total Price:
<strong>$<?php echo $total; ?></strong>
</p>

<?php

if($message != "")
{
    echo "<h3>$message</h3>";
}

?>

<form method="POST">

<label>Delivery Address</label>

<br><br>

<textarea
name="delivery_address"
required
></textarea>

<br><br>

<label>Payment Method</label>

<br><br>

<select
name="payment_method"
required
>

<option value="Cash">
Cash
</option>

<option value="Card">
Card
</option>

<option value="E-Wallet">
E-Wallet
</option>

</select>

<br><br>

<button
type="submit"
name="placeOrder"
>
Confirm Order
</button>

</form>

</body>

</html>