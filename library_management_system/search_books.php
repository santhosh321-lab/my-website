<?php
include("db.php");
?>

<!DOCTYPE html>
<html>
<head>

<title>Search Books</title>

<link rel="stylesheet" href="css/style.css">

<style>

.search-box{
background:white;
padding:20px;
width:500px;
border-radius:10px;
box-shadow:0 0 8px gray;
margin-bottom:25px;
}

</style>

</head>

<body>

<div class="content">

<div class="header">
Search Books
</div>

<div class="search-box">
<form method="GET">

<label>Search Book</label>

<input type="text" name="search" placeholder="Enter Title, Author, ISBN or Category">

<button type="submit">Search</button>

</form>

</div>

<table>

<tr>

<th>Book ID</th>
<th>Title</th>
<th>Author</th>
<th>Publisher</th>
<th>ISBN</th>
<th>Category</th>
<th>Quantity</th>

</tr>

<?php

if(isset($_GET['search']))
{

$search=$_GET['search'];

$query="SELECT * FROM books
WHERE title LIKE '%$search%'
OR author LIKE '%$search%'
OR isbn LIKE '%$search%'
OR category LIKE '%$search%'";

}
else
{

$query="SELECT * FROM books";

}

$result=mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>

<td>".$row['book_id']."</td>
<td>".$row['title']."</td>
<td>".$row['author']."</td>
<td>".$row['publisher']."</td>
<td>".$row['isbn']."</td>
<td>".$row['category']."</td>
<td>".$row['quantity']."</td>

</tr>";

}

?>

</table>

</div>

</body>
</html>