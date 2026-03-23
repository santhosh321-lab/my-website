<?php
include("db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $query = "DELETE FROM books WHERE book_id='$id'";
    $result = mysqli_query($conn,$query);

    if($result)
    {
        header("Location:view_books.php");
    }
    else
    {
        echo "Delete Failed";
    }
}
else
{
    echo "No Book Selected";
}
?>