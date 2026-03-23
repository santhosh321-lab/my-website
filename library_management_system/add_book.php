<?php
include("db.php");

if(isset($_POST['submit']))
{

$title=$_POST['title'];
$author=$_POST['author'];
$publisher=$_POST['publisher'];
$isbn=$_POST['isbn'];
$category=$_POST['category'];
$quantity=$_POST['quantity'];

$query="INSERT INTO books(title,author,publisher,isbn,category,quantity)
VALUES('$title','$author','$publisher','$isbn','$category','$quantity')";

mysqli_query($conn,$query);

echo "Book Added Successfully";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>

<style>

form{
width:400px;
margin:50px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 8px gray;
}

input,select{
width:100%;
padding:10px;
margin:10px 0;
}

button{
background:orange;
color:white;
border:none;
padding:10px;
width:100%;
}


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
</a></div>
<form method="POST">

<h2>Add Book</h2>

<input type="text" name="title" placeholder="Book Title" required>

<input type="text" name="author" placeholder="Author" required>

<input type="text" name="publisher" placeholder="Publisher">

<input type="text" name="isbn" placeholder="ISBN" required>

<select name="category">
<option>Science</option>
<option>Technology</option>
<option>History</option>
<option>Literature</option>
</select>

<input type="number" name="quantity" placeholder="Quantity">

<button name="submit">Add Book</button>

</form>

</body>
</html>