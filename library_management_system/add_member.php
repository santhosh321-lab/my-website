<?php
include("db.php");

if(isset($_POST['submit']))
{

$name=$_POST['name'];
$contact=$_POST['contact'];
$email=$_POST['email'];
$address=$_POST['address'];
$date=$_POST['date'];
$status=$_POST['status'];

$query="INSERT INTO members(full_name,contact_number,email,address,membership_date,membership_status)
VALUES('$name','$contact','$email','$address','$date','$status')";

mysqli_query($conn,$query);

echo "Member Added Successfully";

}
?>
<div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>
<link rel="stylesheet" href="css/style.css">

<div class="content">

<div class="header">Add Member</div>
<form method="POST">

<label>Full Name</label>
<input type="text" name="name" required>

<label>Contact Number</label>
<input type="text" name="contact" required>

<label>Email</label>
<input type="email" name="email">

<label>Address</label>
<input type="text" name="address">

<label>Membership Date</label>
<input type="date" name="date">

<label>Status</label>
<select name="status">
<option value="active">Active</option>
<option value="suspended">Suspended</option>
</select>

<button name="submit">Add Member</button>

</form>

</div>