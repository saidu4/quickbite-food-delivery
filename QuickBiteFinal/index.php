<?php

    session_start();

    include "config/database.php";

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
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>QuickBite Food Delivery System</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<div class="logo">

🍔 QuickBite

</div>

<nav>

<a href="#menu">Menu</a>

<a href="#faq">FAQ</a>

<a href="#contact">Contact</a>

<a href="CartPage.php" class="cart-link">

🛒 Cart

<span id="cartCount">0</span>

</a>

<?php

    if (isset($_SESSION['user_id'])) {

    $notificationCount =
        mysqli_num_rows(
        mysqli_query(
            $conn,
            "SELECT *
FROM notifications
WHERE user_id='" . $_SESSION['user_id'] . "'
AND is_read=0"
        )
    );

    ?>

<a href="notifications.php"
style="
color:white;
font-weight:bold;
text-decoration:none;
">

🔔

<?php echo $notificationCount; ?>

</a>

<?php

    }

?>

<?php if (isset($_SESSION['user_id'])) {?>

<div style="display:flex;align-items:center;gap:10px;">

<span style="
background:white;
color:#ff6b35;
padding:8px 15px;
border-radius:20px;
font-weight:bold;
">

<?php

    $icon = "👤";

    if (isset($_SESSION['gender'])) {
        if ($_SESSION['gender'] == "Male") {
            $icon = "👨";
        } elseif ($_SESSION['gender'] == "Female") {
            $icon = "👩";
        }
    }

    echo $icon;
    ?>

<?php echo $_SESSION['name']; ?>

</span>

<a href="logout.php">

<button class="signup-btn">
Logout
</button>

</a>

<a href="register.php">

<button class="login-btn">
Sign Up
</button>

</a>

</div>

<?php } else {?>

<a href="login.php">

<button class="login-btn">
Login
</button>

</a>

<a href="register.php">

<button class="signup-btn">
Sign Up
</button>

</a>

<?php }?>

</nav>

</header>

<section class="hero">

<div class="hero-content">

<h1>
QuickBite Food Delivery System
</h1>

<h2>
Your Favorite Meals,
Delivered Fast to Your Doorstep
</h2>

<p>

Discover delicious meals from different cuisines around the world.

</p>

<div class="search-box">

<input
type="text"
id="searchInput"
placeholder="Search food..."
>

<button onclick="searchMeal()">
Search
</button>

</div>

</div>

</section>

<section class="categories">

<h2>Food Categories</h2>

<div class="category-grid">

<div class="category-card">
🍜 Asian Cuisine
</div>

<div class="category-card">
🌍 African Cuisine
</div>

<div class="category-card">
🍝 European Cuisine
</div>

<div class="category-card">
🍔 American Cuisine
</div>

<div class="category-card">
🍰 Desserts
</div>

<div class="category-card">
🥤 Drinks
</div>

<div class="category-card">
🍕 Fast Food
</div>

<div class="category-card">
🍤 Seafood
</div>

</div>

</section>

<section id="menu">

<h2>Food Menu</h2>

<div
id="menuContainer"
class="menu-grid"
></div>

</section>

<section
id="cartSection"
class="cart-section"
>

<h2>
Shopping Cart
</h2>

<div id="cartItems"></div>

<p>

Subtotal:
$
<span id="subtotal">
0
</span>

</p>

<p>

Delivery Fee:
$
<span id="deliveryFee">
3
</span>

</p>

<h3>

Total:
$
<span id="total">
0
</span>

</h3>

<button onclick="placeOrder()">

Place Order

</button>

</section>

<section
id="paymentSection"
class="payment-section"
style="display:none;"
>

<h2>Payment</h2>

<select id="paymentMethod">

<option>
Cash
</option>

<option>
Card
</option>

</select>

<button onclick="payNow()">

Pay Now

</button>

</section>

<section
id="trackingSection"
class="tracking-section"
style="display:none;"
>

<h2>
Track Delivery
</h2>

<p id="deliveryStatus">

Preparing Food

</p>

</section>

<section class="suggestion-section">

<h2>

Suggest New Food

</h2>

<input
type="text"
id="foodSuggestion"
placeholder="Suggest a new food item..."
>

<button onclick="submitSuggestion()">

Submit Suggestion

</button>

<section id="faq">

<h2>
Frequently Asked Questions
</h2>

<div class="faq-item">

<h4 onclick="toggleFAQ(this)">
<span class="faq-icon">▶</span>
What is QuickBite?
</h4>

<p class="faq-answer" style="display:none;">
QuickBite is a food delivery platform that helps users discover and order food quickly.
</p>

</div>

<div class="faq-item">

<h4 onclick="toggleFAQ(this)">
<span class="faq-icon">▶</span>
How do I place an order?
</h4>

<p class="faq-answer" style="display:none;">
Browse food items, add them to your cart, and proceed to payment.
</p>

</div>

<div class="faq-item">

<h4 onclick="toggleFAQ(this)">
<span class="faq-icon">▶</span>
How long does delivery take?
</h4>

<p class="faq-answer" style="display:none;">
Most deliveries arrive within 10 to 30 minutes.
</p>

</div>

</section>

<!-- CUSTOMER SERVICES -->

<section id="services">

<h2>
Customer Services
</h2>

<div class="service-grid">

<a href="customer/FoodSuggestions.php">
🍔 Food Suggestions
</a>

<a href="customer/Complaints.php">
📝 Submit Complaint
</a>

<a href="customer/OrderHistory.php">
📦 Order History
</a>

<a href="customer/TrackDelivery.php">
🚚 Track Delivery
</a>

</div>

</section>


<section id="contact">

<h2>
Contact Us
</h2>

<p>
Email:
support@quickbite.com
</p>

<p>
Phone:
+62 82128520044
</p>

<p>
Location:
Surakarta, Indonesia
</p>

</section>

<footer>

<p>

© 2026 QuickBite Food Delivery System

</p>

</footer>

<script src="script.js"></script>

</body>

</html>