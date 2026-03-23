<?php
include("db.php");

$today=date("Y-m-d");

$sql="SELECT * FROM book_issue 
WHERE due_date < '$today' 
AND issue_status='Issued'";

$result=mysqli_query($conn,$sql);
?>

<html>

<head>

<title>Overdue Books</title>

<link rel="stylesheet" href="../css/style.css">
<style>
.card{width:100%;
    background:#e6d9c8;
    font-family:Arial}
.topbar{
width:200%;
background:#ffcc66;
padding:10px;
margin-bottom:20px;
}

.back-btn{
background:#ff6600;
width:200px;
color:white;
padding:8px 14px;
text-decoration:none;
border-radius:5px;
font-weight:bold;
}

.back-btn:hover{
background:#ff8533;
}
</style>
</head>

<body>
    <div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>
<link rel="stylesheet" href="css/style.css">

<header><h2>Overdue Books</h2></header>

<div class="container">

<div class="card">

<table border="1" width="100%">

<tr>
<th>Issue ID</th>
<th>Book ID</th>
<th>Member ID</th>
<th>Due Date</th>
<th>Status</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['issue_id']; ?></td>
<td><?php echo $row['book_id']; ?></td>
<td><?php echo $row['member_id']; ?></td>
<td><?php echo $row['due_date']; ?></td>
<td style="color:red;">OVERDUE</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>