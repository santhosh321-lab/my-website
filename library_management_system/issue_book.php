<?php
include("db.php");

if(isset($_POST['submit']))
{

$book=$_POST['book'];
$member=$_POST['member'];
$issue=$_POST['issue'];
$due=$_POST['due'];

$query="INSERT INTO book_issue(book_id,member_id,issue_date,due_date)
VALUES('$book','$member','$issue','$due')";

mysqli_query($conn,$query);

echo "Book Issued Successfully";

}
?>
<div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>
<link rel="stylesheet" href="css/style.css">

<div class="content">

<div class="header">Issue Book</div>

<form method="POST">

<label>Book ID</label>
<input type="number" name="book" required>

<label>Member ID</label>
<input type="number" name="member" required>

<label>Issue Date</label>
<input type="date" name="issue">

<label>Due Date</label>
<input type="date" name="due">

<button name="submit">Issue Book</button>

</form>

</div>