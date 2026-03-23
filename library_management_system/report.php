<?php
include("db.php");

$result=mysqli_query($conn,"SELECT * FROM book_issue");
?>
<div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>
<link rel="stylesheet" href="css/style.css">

<div class="content">

<div class="header">Issued Books Report</div>

<table>

<tr>
<th>Issue ID</th>
<th>Book ID</th>
<th>Member ID</th>
<th>Issue Date</th>
<th>Due Date</th>
<th>Status</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>
<td>".$row['issue_id']."</td>
<td>".$row['book_id']."</td>
<td>".$row['member_id']."</td>
<td>".$row['issue_date']."</td>
<td>".$row['due_date']."</td>
<td>".$row['issue_status']."</td>
</tr>";

}

?>

</table>

</div>