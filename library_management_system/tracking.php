<?php
include("db.php");

$result=mysqli_query($conn,"SELECT * FROM book_tracking");
?>

<div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>
<link rel="stylesheet" href="css/style.css">
<style>
    
.card{
display:inline-block;
width:500px;
padding:20px;
margin:50px;
background:white;
border-radius:10px;
box-shadow:0 0 8px rgba(0,0,0,0.2);
text-align:center;
}
</style>
<div class="content">

<div class="header">Book Tracking</div>

<table>

<tr>
<th>Tracking ID</th>
<th>Book ID</th>
<th>Status</th>
<th>Last Updated</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>
<td>".$row['tracking_id']."</td>
<td>".$row['book_id']."</td>
<td>".$row['status']."</td>
<td>".$row['last_updated']."</td>
</tr>";

}

?>

</table>

</div>