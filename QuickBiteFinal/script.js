let cart =
JSON.parse(
localStorage.getItem(
"quickbiteCart_" + currentUserId
)
)
||
[];

const deliveryFee = 3;

window.onload = function ()
{
    loadFoods();

    updateCart();

    document
    .getElementById("searchInput")
    .addEventListener(
        "keypress",
        function(event)
        {
            if(event.key === "Enter")
            {
                searchMeal();
            }
        }
    );
};

async function loadFoods()
{
    try
    {
        const response =
        await fetch(
        "https://www.themealdb.com/api/json/v1/1/filter.php?c=Chicken"
        );

        const data =
        await response.json();

        displayFoods(
        data.meals.slice(0,12)
        );
    }
    catch(error)
    {
        console.log(error);
    }
}

function displayFoods(meals)
{
    const menuContainer =
    document.getElementById(
    "menuContainer"
    );

    menuContainer.innerHTML = "";

    meals.forEach(meal =>
    {
        const price =
        Math.floor(
        Math.random()*15
        ) + 5;

        const rating =
        (
        Math.random()*2 + 3
        ).toFixed(1);

        const deliveryTime =
        Math.floor(
        Math.random()*20
        ) + 10;

        menuContainer.innerHTML +=
        `
        <div class="food-card">

            <img src="${meal.strMealThumb}">

            <div class="food-info">

                <h3>${meal.strMeal}</h3>

                <p>
                <strong>Price:</strong>
                $${price}
                </p>

                <p>
                <strong>Rating:</strong>
                ⭐ ${rating}
                </p>

                <p>
                <strong>Delivery:</strong>
                ${deliveryTime} mins
                </p>

                <button
                onclick="addToCart('${meal.strMeal}',${price})"
                >
                Add To Cart
                </button>

            </div>

        </div>
        `;
    });
}

async function searchMeal()
{
    const keyword =
    document.getElementById(
    "searchInput"
    ).value;

    if(keyword === "")
    {
        alert(
        "Please enter a food name."
        );

        return;
    }

    try
    {
        const response =
        await fetch(
        `https://www.themealdb.com/api/json/v1/1/search.php?s=${keyword}`
        );

        const data =
        await response.json();

        if(data.meals)
        {
            displayFoods(
            data.meals
            );
        }
        else
        {
            alert(
            "Food not found."
            );
        }
    }
    catch(error)
    {
        console.log(error);
    }
}

function addToCart(name,price)
{
    const existing =
    cart.find(
    item =>
    item.name === name
    );

    if(existing)
    {
        existing.qty++;
    }
    else
    {
        cart.push({
            name:name,
            price:price,
            qty:1
        });
    }

    localStorage.setItem(
    "quickbiteCart_" + currentUserId,
    JSON.stringify(cart)
    );

    updateCart();

    alert(
    name +
    " added to cart successfully!"
    );
}

function updateCart()
{
    const cartItems =
    document.getElementById(
    "cartItems"
    );

    if(cartItems)
    {
        cartItems.innerHTML = "";

        let subtotal = 0;

        cart.forEach(item =>
        {
            subtotal +=
            item.price *
            item.qty;

            cartItems.innerHTML +=
            `
            <div class="cart-item">

                ${item.name}

                x${item.qty}

                - $

                ${item.price * item.qty}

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
        subtotal + deliveryFee;
    }

    const totalItems =
    cart.reduce(
    (total,item)=>
    total + item.qty,
    0
    );

    document.getElementById(
    "cartCount"
    ).innerText =
    totalItems;

    localStorage.setItem(
    "quickbiteCart_" + currentUserId,
    JSON.stringify(cart)
    );
}

function placeOrder()
{
    if(cart.length === 0)
    {
        alert(
        "Your cart is empty."
        );

        return;
    }

    document.getElementById(
    "paymentSection"
    ).style.display =
    "block";

    window.scrollTo({
        top:document.body.scrollHeight,
        behavior:"smooth"
    });
}

function payNow()
{
    const paymentMethod =
    document.getElementById(
    "paymentMethod"
    ).value;

    alert(
    "Payment Successful!\n\nMethod: "
    + paymentMethod
    );

    document.getElementById(
    "trackingSection"
    ).style.display =
    "block";

    startDeliveryTracking();
}

function startDeliveryTracking()
{
    const status =
    document.getElementById(
    "deliveryStatus"
    );

    status.innerText =
    "Preparing Food";

    setTimeout(() =>
    {
        status.innerText =
        "Driver Assigned";
    },3000);

    setTimeout(() =>
    {
        status.innerText =
        "On The Way";
    },6000);

    setTimeout(() =>
    {
        status.innerText =
        "Delivered";
    },9000);
}

function submitSuggestion()
{
    const suggestion =
    document.getElementById(
    "foodSuggestion"
    ).value;

    if(suggestion === "")
    {
        alert(
        "Please enter a food suggestion."
        );

        return;
    }

    fetch(
    "SaveSuggestion.php",
    {
        method:"POST",

        headers:
        {
            "Content-Type":
            "application/x-www-form-urlencoded"
        },

        body:
        "suggestion=" +
        encodeURIComponent(
        suggestion
        )
    })
    .then(response =>
    response.text())
    .then(data =>
    {
        if(data === "success")
        {
            alert(
            "Thank you! Your suggestion has been submitted."
            );

            document.getElementById(
            "foodSuggestion"
            ).value = "";
        }
        else
        {
            alert(
            "Database Error: " +
            data
            );
        }
    });
}

function toggleFAQ(element)
{
    const answer =
    element.nextElementSibling;

    const icon =
    element.querySelector(".faq-icon");

    if(
    answer.style.display === "none"
    ||
    answer.style.display === ""
    )
    {
        answer.style.display = "block";
        icon.innerHTML = "▼";
    }
    else
    {
        answer.style.display = "none";
        icon.innerHTML = "▶";
    }
}