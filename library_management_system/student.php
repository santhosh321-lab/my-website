<?php
include("db.php");

if(isset($_POST['submit']))
{

$name=$_POST['name'];
$dob=$_POST['dob'];
$email=$_POST['email'];
$contact=$_POST['contact'];
$address=$_POST['address'];

$query="INSERT INTO students(name,date_of_birth,email,contact_number,address)
VALUES('$name','$dob','$email','$contact','$address')";

mysqli_query($conn,$query);

echo "Student Added Successfully";

}
?>
<div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>
<link rel="stylesheet" href="css/style.css">

<div class="content">

<div class="header">Student Details</div>

<form method="POST">

<label>Name</label>
<input type="text" name="name">

<label>Date of Birth</label>
<input type="date" name="dob">

<label>Email</label>
<input type="email" name="email">

<label>Contact Number</label>
<input type="text" name="contact">

<label>Address</label>
<input type="text" name="address">

<button name="submit">Add Student</button>

</form>

</div>