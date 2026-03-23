<?php
include("db.php");

if(isset($_GET['id']))
{
$id = $_GET['id'];

$query = "SELECT * FROM books WHERE book_id='$id'";
$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);
}
else
{
echo "No Book Selected";
exit();
}
?>

<html>
<head>
<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header>Edit Book</header>

<div class="container">

<div class="card">

<form method="post">

<label>Title</label>
<input type="text" name="title" value="<?php echo $row['title']; ?>">

<label>Author</label>
<input type="text" name="author" value="<?php echo $row['author']; ?>">

<label>Publisher</label>
<input type="text" name="publisher" value="<?php echo $row['publisher']; ?>">

<label>Category</label>
<input type="text" name="category" value="<?php echo $row['category']; ?>">

<label>Quantity</label>
<input type="number" name="quantity" value="<?php echo $row['quantity']; ?>">

<button name="update">Update Book</button>

</form>

</div>

</div>

</body>
</html>