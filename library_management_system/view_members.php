<?php
include("db.php");

$sql="SELECT * FROM members";
$result=mysqli_query($conn,$sql);
?>

<html>

<head>
<link rel="stylesheet" href="../css/style.css">
<style>
.topbar{
width:100%;
background:#ffcc66;
padding:10px;
margin-bottom:20px;
}

.back-btn{
background:#ff6600;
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
<div class="header">Members List</div>
<div class="container">

<div class="card">

<table border="1" width="100%">

<tr>
<th>member_id</th>
<th>full_name</th>
<th>contact_number</th>
<th>email</th>
<th>address</th>
<th>membership_date</th>
<th>membership_status</th>
<th>E/D</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{



echo "<tr>";

echo "<td>".$row['member_id']."</td>";
echo "<td>".$row['full_name']."</td>";
echo "<td>".$row['contact_number']."</td>";
echo "<td>".$row['email']."</td>";
echo "<td>".$row['address']."</td>";
echo "<td>".$row['membership_date']."</td>";
echo "<td>".$row['membership_status']."</td>";

echo "<td>
<a href='edit_member.php?id=".$row['member_id']."'>Edit</a> |
<a href='delete_member.php?id=".$row['member_id']."' onclick=\"return confirm('Are you sure you want to delete this member?')\">Delete</a>
</td>";

echo "</tr>";

}
?>



<?php  ?>

</table>

</div>

</div>

</body>
</html>