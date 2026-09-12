<?php
session_start();
?>

<script>

const currentUserId =
<?php
echo isset($_SESSION['user_id'])
? $_SESSION['user_id']
: 0;
?>;

</script>

<!DOCTYPE html>
<html>

<head>

<title>QuickBite Shopping Cart</title>

<style>

body{
font-family:Arial,sans-serif;
background:#f5f5f5;
margin:0;
padding:20px;
}

.header{
background:#ff6b35;
color:white;
padding:20px;
font-size:28px;
font-weight:bold;
}

.cart-container{
background:white;
padding:20px;
margin-top:20px;
border-radius:10px;
}

.cart-item{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px;
border-bottom:1px solid #ddd;
}

.item-info{
flex:1;
}

.qty-box{
display:flex;
align-items:center;
gap:10px;
}

.qty-btn{
padding:5px 12px;
border:none;
background:#ff6b35;
color:white;
cursor:pointer;
}

.total-box{
margin-top:20px;
text-align:right;
font-size:20px;
}

.checkout-btn{
background:#28a745;
color:white;
border:none;
padding:12px 25px;
cursor:pointer;
font-size:18px;
border-radius:5px;
}

.back-btn{
background:#ff6b35;
color:white;
padding:10px 20px;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>

<div class="header">

🍔 QuickBite Shopping Cart

</div>

<br>

<a href="index.php" class="back-btn">

← Continue Shopping

</a>

<div class="cart-container">

<h2>Your Cart</h2>

<div id="cartItems"></div>

<div class="total-box">

<h3>

Subtotal:
$<span id="subtotal">0</span>

</h3>

<h3>

Delivery Fee:
$3

</h3>

<h2>

Total:
$<span id="total">0</span>

</h2>

<button
class="checkout-btn"
onclick="checkout()"
>

Checkout

</button>

</div>

</div>

<script>

let cart =
JSON.parse(
localStorage.getItem(
"quickbiteCart_" + currentUserId
)
)
||
[];

function renderCart()
{
const container =
document.getElementById("cartItems");

container.innerHTML="";

let subtotal = 0;

cart.forEach((item,index)=>
{
subtotal += item.price * item.qty;

container.innerHTML += `

<div class="cart-item">

<div class="item-info">

<h3>${item.name}</h3>

<p>
Price:
$${item.price}
</p>

</div>

<div class="qty-box">

<button
class="qty-btn"
onclick="decreaseQty(${index})"
>

-

</button>

<span>

${item.qty}

</span>

<button
class="qty-btn"
onclick="increaseQty(${index})"
>

+

</button>

</div>

</div>

`;

});

document.getElementById(
"subtotal"
).innerText =
subtotal;

document.getElementById(
"total"
).innerText =
subtotal + 3;
}

function increaseQty(index)
{
cart[index].qty++;

saveCart();
}

function decreaseQty(index)
{
cart[index].qty--;

if(cart[index].qty <= 0)
{
cart.splice(index,1);
}

saveCart();
}

function saveCart()
{
localStorage.setItem(
"quickbiteCart_" + currentUserId,
JSON.stringify(cart)
);

renderCart();
}

function checkout()
{
if(cart.length === 0)
{
alert(
"Cart is empty."
);
return;
}

alert(
"Proceeding to payment."
);

window.location.href =
"index.php#paymentSection";
}

renderCart();

</script>

</body>

</html>