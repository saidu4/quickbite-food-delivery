<?php

session_start();

if(
!isset($_SESSION['role'])
||
$_SESSION['role'] != 'driver'
)
{
header("Location: ../login.php");
exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Driver Dashboard</title>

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
min-width:150px;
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
Driver Dashboard
</h1>

<h3>
Welcome,
<?php echo $_SESSION['name']; ?>
</h3>

<p>
Role: Driver
</p>

</div>

<div class="card">

<div class="section-title">
Driver Statistics
</div>

<div class="stat-box">
<div class="stat-title">
Assigned Orders
</div>
<div class="stat-value">
📦
</div>
</div>

<div class="stat-box">
<div class="stat-title">
Deliveries
</div>
<div class="stat-value">
🚚
</div>
</div>

<div class="stat-box">
<div class="stat-title">
Reports
</div>
<div class="stat-value">
⚠️
</div>
</div>

</div>

<div class="card">

<div class="section-title">
Driver Management
</div>

<a
href="AssignedOrders.php"
class="dashboard-link"
>
Assigned Orders
</a>

<a
href="UpdateDeliveryStatus.php"
class="dashboard-link"
>
Update Delivery Status
</a>

<a
href="ReportIssue.php"
class="dashboard-link"
>
Report Delivery Issue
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