<?php
include("../config/db.php");

$sql="SELECT * FROM books";
$result=mysqli_query($conn,$sql);
?>
<?php
$status = ($row['quantity'] > 0) ? "Available" : "Out of Stock";
?>

<td style="color:<?php echo ($row['quantity'] > 0) ? 'green' : 'red'; ?>;">
<?php echo $status; ?>

</td>
<html>
<head>

<link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header>View Books</header>

<div class="container">

<div class="card">
<link rel="stylesheet" href="css/style.css">
<table border="1" width="100%">
<link rel="stylesheet" href="../css/style.css">
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Publisher</th>
<th>Category</th>
<th>Quantity</th>
<th>Availability</th>
<th>Action</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{
?>
<tr>

<td><?php echo $row['book_id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
<td><?php echo $row['publisher']; ?></td>
<td><?php echo $row['category']; ?></td>
<td><?php echo $row['quantity']; ?></td>

<?php
$status = ($row['quantity'] > 0) ? "Available" : "Out of Stock";
?>

<td style="color:<?php echo ($row['quantity'] > 0) ? 'green' : 'red'; ?>;">
<?php echo $status; ?>
</td>

<td>
<a href="edit_book.php?id=<?php echo $row['book_id']; ?>">Edit</a>
<a href="delete_book.php?id=<?php echo $row['book_id']; ?>">Delete</a>
</td>

</tr>


<?php } ?>

</table>

</div>

</div>

</body>
</html>