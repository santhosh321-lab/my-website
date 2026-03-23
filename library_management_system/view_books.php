<?php
include("db.php");

$query = "SELECT * FROM books";
$result = mysqli_query($conn,$query);
?>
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
}</style>
<div class="topbar">

<a href="dashboard.php" class="back-btn">
<i class="fa fa-arrow-left"></i> Back to Dashboard
</a>

</div>
<<link rel="stylesheet" href="css/style.css">
 <div class="search-box"> <form method="GET"> 
    <label><h2>Search Book</h2></label> <input type="text" name="search" placeholder="Enter Title, Author, ISBN or Category">
     <button type="submit">Search</button> </form> </div>

     <h2>View Books</h2>

<table border="1">
<tr>
<th>Book ID</th>
<th>Title</th>
<th>Author</th>
<th>Publisher</th>
<th>Category</th>
<th>Quantity</th>
<th>Status</th>
<th>E/D</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result)) {
    // Determine availability
    $status = ($row['quantity'] > 0) ? "Available" : "Out of Stock";

    echo "<tr>";
        echo "<td>".$row['book_id']."</td>";
        echo "<td>".$row['title']."</td>";
        echo "<td>".$row['author']."</td>";
        echo "<td>".$row['publisher']."</td>";
        echo "<td>".$row['category']."</td>";
        echo "<td>".$row['quantity']."</td>";
        echo "<td>".$status."</td>";
        // Actions column
        echo "<td>
                <a href='edit_book.php?id=".$row['book_id']."'>Edit</a> |
                <a href='delete_book.php?id=".$row['book_id']."' onclick=\"return confirm('Are you sure you want to delete this book?')\">Delete</a>
              </td>";
    echo "</tr>";
}


?>
</td>
