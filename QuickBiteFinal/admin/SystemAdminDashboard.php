<?php

session_start();

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'system_admin'
)
{
header("Location: ../login.php");
exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>System Admin Dashboard</title>

<style>

body{
font-family:Arial,sans-serif;
background:#f4f4f4;
margin:0;
padding:25px;
}

.card{
background:white;
padding:25px;
margin-bottom:20px;
border-radius:10px;
box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

h1{
margin-top:0;
}

.section-title{
font-size:18px;
font-weight:bold;
margin-bottom:20px;
}

.dashboard-link{
display:block;
padding:12px;
margin-bottom:10px;
background:#fff3ed;
color:#ff6b35;
text-decoration:none;
font-weight:bold;
border-radius:6px;
transition:0.3s;
}

.dashboard-link:hover{
background:#ff6b35;
color:white;
}

.logout-link{
display:block;
padding:12px;
background:#fff3ed;
color:#ff6b35;
text-decoration:none;
font-weight:bold;
border-radius:6px;
width:120px;
text-align:center;
}

.logout-link:hover{
background:#ff6b35;
color:white;
}

.stat-box{
display:inline-block;
background:#fff3ed;
padding:15px;
border-radius:8px;
margin-right:15px;
min-width:160px;
text-align:center;
}

.stat-title{
font-size:14px;
color:#666;
}

.stat-value{
font-size:24px;
font-weight:bold;
color:#ff6b35;
}

</style>

</head>

<body>

<div class="card">

<h1>
System Admin Dashboard
</h1>

<h3>
Welcome,
<?php echo $_SESSION['name']; ?>
</h3>

<p>
Role: System Administrator
</p>

</div>

<div class="card">

<div class="section-title">
System Statistics
</div>

<div class="stat-box">
<div class="stat-title">
Users
</div>
<div class="stat-value">
👥
</div>
</div>

<div class="stat-box">
<div class="stat-title">
Suggestions
</div>
<div class="stat-value">
🍔
</div>
</div>

<div class="stat-box">
<div class="stat-title">
Complaints
</div>
<div class="stat-value">
📝
</div>
</div>

<div class="stat-box">
<div class="stat-title">
Delivery Issues
</div>
<div class="stat-value">
🚚
</div>
</div>

</div>

<div class="card">

<div class="section-title">
Administration
</div>

<a
href="ManageUsers.php"
class="dashboard-link"
>
Manage Users
</a>

<a
href="ViewSuggestions.php"
class="dashboard-link"
>
View Food Suggestions
</a>

<a
href="ViewComplaints.php"
class="dashboard-link"
>
View Customer Complaints
</a>

<a
href="ViewDeliveryIssues.php"
class="dashboard-link"
>
View Driver Delivery Issues
</a>

</div>

<div class="card">

<a
href="../logout.php"
class="logout-link"
>
Logout
</a>

</div>

</body>

</html>