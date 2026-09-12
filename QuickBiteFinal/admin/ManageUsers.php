<?php

session_start();

include "../config/database.php";

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'system_admin'
)
{
header("Location: ../login.php");
exit();
}

$message = "";

/* DELETE USER */

if(isset($_GET['delete']))
{
$id = $_GET['delete'];

mysqli_query(
$conn,
"DELETE FROM users WHERE id='$id'"
);

$message =
"User Deleted Successfully!";
}

/* CREATE USER */

if(isset($_POST['createUser']))
{
$name = $_POST['name'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];

$password =
password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$role = $_POST['role'];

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
'$password',
'$role'
)"
);

$message =
"User Created Successfully!";
}

/* UPDATE USER */

if(isset($_POST['updateUser']))
{
$id = $_POST['id'];

$name = $_POST['name'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$role = $_POST['role'];

mysqli_query(
$conn,
"UPDATE users SET

name='$name',
gender='$gender',
dob='$dob',
email='$email',
phone='$phone',
address='$address',
role='$role'

WHERE id='$id'"
);

$message =
"User Updated Successfully!";
}

$editUser = null;

if(isset($_GET['edit']))
{
$id = $_GET['edit'];

$result =
mysqli_query(
$conn,
"SELECT * FROM users
WHERE id='$id'"
);

$editUser =
mysqli_fetch_assoc($result);
}

$users =
mysqli_query(
$conn,
"SELECT * FROM users
ORDER BY id ASC"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Manage Users</title>

<style>

body{
font-family:Arial;
padding:20px;
}

table{
border-collapse:collapse;
width:100%;
}

table,
th,
td{
border:1px solid #ddd;
}

th{
background:#ff6b35;
color:white;
}

th,
td{
padding:10px;
text-align:left;
}

input,
textarea,
select{
width:350px;
padding:10px;
}

button{
background:#ff6b35;
color:white;
border:none;
padding:10px 20px;
cursor:pointer;
}

.edit-btn{
background:#007bff;
color:white;
padding:6px 10px;
text-decoration:none;
border-radius:5px;
}

.delete-btn{
background:red;
color:white;
padding:6px 10px;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>

<h1>Manage Users</h1>

<a href="SystemAdminDashboard.php">
Back Dashboard
</a>

<hr>

<?php
if($message!="")
{
echo "<p><b>$message</b></p>";
}
?>

<?php if($editUser){ ?>

<h2>Edit User</h2>

<form method="POST">

<input
type="hidden"
name="id"
value="<?php echo $editUser['id']; ?>">

<br><br>

<input
type="text"
name="name"
value="<?php echo $editUser['name']; ?>"
required>

<br><br>

<select name="gender">

<option value="Male"
<?php if($editUser['gender']=="Male") echo "selected"; ?>>
Male
</option>

<option value="Female"
<?php if($editUser['gender']=="Female") echo "selected"; ?>>
Female
</option>

</select>

<br><br>

<input
type="date"
name="dob"
value="<?php echo $editUser['dob']; ?>">

<br><br>

<input
type="email"
name="email"
value="<?php echo $editUser['email']; ?>"
required>

<br><br>

<input
type="text"
name="phone"
value="<?php echo $editUser['phone']; ?>"
required>

<br><br>

<textarea
name="address"
required><?php echo $editUser['address']; ?></textarea>

<br><br>

<select name="role">

<option value="customer">Customer</option>
<option value="driver">Driver</option>
<option value="restaurant_admin">Restaurant Admin</option>
<option value="system_admin">System Admin</option>

</select>

<br><br>

<button
type="submit"
name="updateUser">
Update User </button>

</form>

<hr>

<?php } ?>

<h2>Create User</h2>

<form method="POST">

<input
type="text"
name="name"
placeholder="Full Name"
required>

<br><br>

<select
name="gender"
required>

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

<input
type="date"
name="dob"
required>

<br><br>

<input
type="email"
name="email"
placeholder="Email"
required>

<br><br>

<input
type="text"
name="phone"
placeholder="Phone Number"
required>

<br><br>

<textarea
name="address"
placeholder="Address"
required></textarea>

<br><br>

<input
type="password"
name="password"
placeholder="Password"
required>

<br><br>

<select name="role">

<option value="customer">
Customer
</option>

<option value="driver">
Driver
</option>

<option value="restaurant_admin">
Restaurant Admin
</option>

<option value="system_admin">
System Admin
</option>

</select>

<br><br>

<button
type="submit"
name="createUser">
Create User </button>

</form>

<hr>

<h2>All Users</h2>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Gender</th>
<th>DOB</th>
<th>Email</th>
<th>Phone</th>
<th>Address</th>
<th>Role</th>
<th>Actions</th>

</tr>

<?php

while(
$row =
mysqli_fetch_assoc($users)
)
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['dob']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['address']; ?></td>
<td><?php echo $row['role']; ?></td>

<td>

<a
class="edit-btn"
href="?edit=<?php echo $row['id']; ?>">
Edit </a>

<a
class="delete-btn"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this user?')">
Delete </a>

</td>

</tr>

<?php
}
?>

</table>

</body>
</html>
