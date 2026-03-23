<?php
include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM members WHERE member_id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$member_id= $_POST['member_id'];
$full_name= $_POST['full_name'];
$contact_number = $_POST['contact_number'];
$email = $_POST['email'];
$address = $_POST['address'];
$membership_date = $_POST['membership_date'];
$membership_status = $_POST['membership_status'];


mysqli_query($conn,"UPDATE members 
SET name='$name', contact='$contact', email='$email',
address='$address', date='$date', status='$status'
WHERE member_id=$id");

header("Location:view_members.php");
}
?>

<h2>Edit Member</h2>

<form method="POST">

<label>member_id</label>
<input type="text" member_id="id" value="<?php echo $row['member_id']; ?>">

<label></label>
<input type="text" full_name="name" value="<?php echo $row['full_name']; ?>">

<label>contact_number</label>
<input type="text" name="contact_number" value="<?php echo $row['contact_number']; ?>">

<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email']; ?>">

<label>Address</label>
<input type="text" name="address" value="<?php echo $row['address']; ?>">

<label>membership_date</label>
<input type="date" name="membership_date" value="<?php echo $row['membership_date']; ?>"
<label>membership_status</label>
<input type="text" name="membership_status" value="<?php echo $row['membership_status']; ?>"

<label>Status</label>
<select name="status">
<option value="active">Active</option>
<option value="suspended">Suspended</option>
</select>

<button name="update">Update Member</button>

</form>