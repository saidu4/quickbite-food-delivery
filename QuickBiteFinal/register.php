<?php

include "config/database.php";

$message = "";

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if($password != $confirmPassword)
    {
        $message = "Passwords do not match!";
    }
    else
    {
        $checkEmail = mysqli_query(
            $conn,
            "SELECT * FROM users
            WHERE email='$email'"
        );

        if(mysqli_num_rows($checkEmail) > 0)
        {
            $message = "Email already exists!";
        }
        else
        {
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            mysqli_query(
                $conn,
                "INSERT INTO users
                (
                name,
                gender,
                dob,
                email,
                phone,
                address,
                password,
                role
                )
                VALUES
                (
                '$name',
                '$gender',
                '$dob',
                '$email',
                '$phone',
                '$address',
                '$hashedPassword',
                'customer'
                )"
            );

            session_start();

            $newUserId =
            mysqli_insert_id($conn);

            $_SESSION['user_id'] =
            $newUserId;

            $_SESSION['name'] =
            $name;

            $_SESSION['role'] =
            'customer';

            header("Location: index.php");

            exit();
        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>QuickBite Register</title>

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

input,
textarea{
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

<h1>Customer Registration</h1>

<?php

if($message != "")
{
echo "<p><strong>$message</strong></p>";
}

?>

<form method="POST">

<label>Full Name</label>
<br><br>

<input
type="text"
name="name"
required>

<br><br>

<label>Gender</label>

<br><br>

<select name="gender" required>

<option value="">
Select Gender
</option>

<option value="Male">
Male
</option>

<option value="Female">
Female
</option>

</select>

<br><br>

<label>Date of Birth</label>

<br><br>

<input
type="date"
name="dob"
required>

<br><br>

<label>Email</label>
<br><br>

<input
type="email"
name="email"
required>

<br><br>

<label>Phone Number</label>
<br><br>

<input
type="text"
name="phone"
required>

<br><br>

<label>Address</label>
<br><br>

<textarea
name="address"
required></textarea>

<br><br>

<label>Password</label>
<br><br>

<input
type="password"
name="password"
required>

<br><br>

<label>Confirm Password</label>
<br><br>

<input
type="password"
name="confirmPassword"
required>

<br><br>

<button
type="submit"
name="register">
Register
</button>

</form>

<br>

<a href="login.php">
Already have an account? Login
</a>

</div>

</body>
</html>