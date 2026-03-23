<?php

include("db.php");

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM members WHERE member_id=$id");

header("Location:view_members.php");

?>
<tr>
<th>ID</th>
<th>Name</th>
<th>Contact</th>
<th>Email</th>
<th>Address</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>