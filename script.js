let cart = [];
const deliveryFee = 3;

// Load foods when page opens
window.onload = function () {
    loadFoods();
};

// Load food menu from API
async function loadFoods() {

    try {

        const response = await fetch(
            "https://www.themealdb.com/api/json/v1/1/filter.php?c=Chicken"
        );

        const data = await response.json();

        displayFoods(data.meals.slice(0, 12));

    } catch (error) {

        console.log(error);

    }
}

// Display foods
function displayFoods(meals) {

    const menuContainer =
        document.getElementById("menuContainer");

    menuContainer.innerHTML = "";

    meals.forEach(meal => {

        const price =
            Math.floor(Math.random() * 15) + 5;

        const rating =
            (Math.random() * 2 + 3).toFixed(1);

        const deliveryTime =
            Math.floor(Math.random() * 20) + 10;

        menuContainer.innerHTML += `

            <div class="food-card">

                <img src="${meal.strMealThumb}">

                <div class="food-info">

                    <h3>${meal.strMeal}</h3>

                    <p><strong>Price:</strong> $${price}</p>

                    <p><strong>Rating:</strong> ⭐ ${rating}</p>

                    <p><strong>Delivery:</strong> ${deliveryTime} mins</p>

                    <button
                        onclick="addToCart('${meal.strMeal}', ${price})"
                    >
                        Add To Cart
                    </button>

                </div>

            </div>

        `;
    });
}

// Search food
async function searchMeal() {

    const keyword =
        document.getElementById("searchInput").value;

    if (keyword === "") {

        alert("Please enter a food name.");

        return;
    }

    try {

        const response =
            await fetch(
                `https://www.themealdb.com/api/json/v1/1/search.php?s=${keyword}`
            );

        const data =
            await response.json();

        if (data.meals) {

            displayFoods(data.meals);

        } else {

            alert("Food not found.");

        }

    } catch (error) {

        console.log(error);

    }
}

// Add to cart
function addToCart(name, price) {

    const existing =
        cart.find(item => item.name === name);

    if (existing) {

        existing.qty++;

    } else {

        cart.push({
            name: name,
            price: price,
            qty: 1
        });

    }

    updateCart();

    alert(name + " added to cart successfully!");
}

// Update cart
function updateCart() {

    const cartItems =
        document.getElementById("cartItems");

    cartItems.innerHTML = "";

    let subtotal = 0;

    cart.forEach(item => {

        subtotal += item.price * item.qty;

        cartItems.innerHTML += `

            <div class="cart-item">

                ${item.name}

                x${item.qty}

                - $

                ${item.price * item.qty}

            </div>

        `;

    });

    document.getElementById("subtotal")
        .innerText = subtotal;

    document.getElementById("total")
        .innerText = subtotal + deliveryFee;
}

// Place order
function placeOrder() {

    if (cart.length === 0) {

        alert("Your cart is empty.");

        return;
    }

    document.getElementById(
        "paymentSection"
    ).style.display = "block";

    window.scrollTo({
        top: document.body.scrollHeight,
        behavior: "smooth"
    });
}

// Payment
function payNow() {

    const paymentMethod =
        document.getElementById("paymentMethod").value;

    alert(
        "Payment Successful!\n\nMethod: " +
        paymentMethod
    );

    document.getElementById(
        "trackingSection"
    ).style.display = "block";

    startDeliveryTracking();
}

// Delivery tracking
function startDeliveryTracking() {

    const status =
        document.getElementById("deliveryStatus");

    status.innerText =
        "Preparing Food";

    setTimeout(() => {

        status.innerText =
            "Driver Assigned";

    }, 3000);

    setTimeout(() => {

        status.innerText =
            "On The Way";

    }, 6000);

    setTimeout(() => {

        status.innerText =
            "Delivered";

    }, 9000);
}

// Suggest food
function submitSuggestion() {

    const suggestion =
        document.getElementById("foodSuggestion").value;

    if (suggestion === "") {

        alert("Please enter a suggestion.");

        return;
    }

    alert(
        "Thank you! Your food suggestion has been received."
    );

    document.getElementById(
        "foodSuggestion"
    ).value = "";
}