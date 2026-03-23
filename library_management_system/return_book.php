<?php
include("db.php");

if(isset($_POST['submit']))
{

$issue=$_POST['issue'];
$return=$_POST['return'];

$query="SELECT due_date FROM book_issue WHERE issue_id='$issue'";
$result=mysqli_query($conn,$query);
$row=mysqli_fetch_assoc($result);

$due=$row['due_date'];

$days=(strtotime($return)-strtotime($due))/86400;

if($days>0)
{
$fine=$days*5;
}
else
{
$fine=0;
}

$query2="INSERT INTO book_return(issue_id,return_date,fine_amount)
VALUES('$issue','$return','$fine')";

mysqli_query($conn,$query2);

echo "Book Returned Successfully";

}
?>
<div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>
<link rel="stylesheet" href="css/style.css">

<div class="content">

<div class="header">Return Book</div>

<form method="POST">

<label>Issue ID</label>
<input type="number" name="issue">

<label>Return Date</label>
<input type="date" name="return">

<button name="submit">Return Book</button>

</form>

</div>