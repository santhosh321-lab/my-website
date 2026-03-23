<?php
include("db.php");

$result=mysqli_query($conn,"SELECT * FROM fines");
?>
<div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>

</div>
<link rel="stylesheet" href="css/style.css">

<div class="content">

<div class="header">Fine Records</div>

<table>

<tr>
<th>Fine ID</th>
<th>Issue ID</th>
<th>Overdue Days</th>
<th>Total Fine</th>
<th>Status</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>
<td>".$row['fine_id']."</td>
<td>".$row['issue_id']."</td>
<td>".$row['overdue_days']."</td>
<td>".$row['total_fine']."</td>
<td>".$row['payment_status']."</td>
</tr>";

}

?>

</table>

</div>