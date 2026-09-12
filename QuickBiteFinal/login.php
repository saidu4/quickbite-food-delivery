<?php

session_start();

include "config/database.php";

$message = "";

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE email='$email'"
    );

    if(mysqli_num_rows($query) == 1)
    {
        $user = mysqli_fetch_assoc($query);

        if(
            password_verify(
                $password,
                $user['password']
            )
        )
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['gender'] = $user['gender'];
            $_SESSION['role'] = $user['role'];

        if($user['role'] == 'customer')
        {
            header(
                "Location: index.php"
            );
            exit();
        }

            elseif($user['role'] == 'restaurant_admin')
            {
                header(
                    "Location: restaurant/RestaurantAdminDashboard.php"
                );
                exit();
            }

            elseif($user['role'] == 'driver')
            {
                header(
                    "Location: driver/DriverDashboard.php"
                );
                exit();
            }

            elseif($user['role'] == 'system_admin')
            {
                header(
                    "Location: admin/SystemAdminDashboard.php"
                );
                exit();
            }
        }
        else
        {
            $message = "Invalid Email or Password!";
        }
    }
    else
    {
        $message = "Invalid Email or Password!";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>QuickBite Login</title>

<style>

body{
font-family:Arial,sans-serif;
background:#f4f4f4;
}

.container{
width:500px;
margin:50px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

input{
width:100%;
padding:10px;
margin-top:5px;
}

button{
background:#ff6b35;
color:white;
border:none;
padding:12px 20px;
cursor:pointer;
}

a{
text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h1>Login</h1>

<?php

if($message != "")
{
echo "<p><strong>$message</strong></p>";
}

?>

<form method="POST">

<label>Email</label>

<br><br>

<input
type="email"
name="email"
required>

<br><br>

<label>Password</label>

<br><br>

<input
type="password"
name="password"
required>

<br><br>

<button
type="submit"
name="login">
Login
</button>

</form>

<br>

<a href="register.php">
Create New Account
</a>

</div>

</body>
</html>