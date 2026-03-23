<?php
include("db.php");

$total_books=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books"));

$total_members=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM members"));

$issued_books=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM book_issue WHERE issue_status='Issued'"));

$returned_books=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM book_issue WHERE issue_status='Returned'"));

$overdue_books=mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM book_issue 
WHERE due_date < CURDATE() 
AND issue_status='Issued'
"));

?>
<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<style>

body{
    
margin:0;
font-family:Arial;
background:#fff8f0;
}

.menu{
width:220px;
height:100vh;
background:#ff9966;
position:fixed;
padding-top:20px;
}

.menu a{
display:block;
padding:12px;
color:white;
text-decoration:none;
}

.menu a:hover{
background:#ff6600;
}

.content{
margin-left:230px;
padding:30px;
}

.header{
background:#ffcc66;
padding:15px;
font-size:22px;
}

.card{
display:inline-block;
width:200px;
padding:20px;
margin:10px;
background:white;
border-radius:10px;
box-shadow:0 0 8px rgba(0,0,0,0.2);
text-align:center;
}

</style>

</head>

<body>
    

<div class="menu">
<a href="dashboard.php">Dashboard</a>
<a href="add_member.php">Add Member</a>
<a href="view_members.php">View Members</a>
<a href="add_book.php">Add Book</a>
<a href="view_books.php">View Books</a>
<a href="issue_book.php">Issue Book</a>
<a href="return_book.php">Return Book</a>
<a href="tracking.php">Tracking</a>
<a href="fine.php">Fine</a>
<a href="report.php">Reports</a>
<a href="overdue_books.php">Overdue Books</a>
<a href="student.php">Students</a>
<a href="logout.php">Logout</a>
</div>
<div class="content">
<div class="header">
Library Management System 
</div>
<div class="dashboard">

<div class="card">
<h3>Total Books</h3>
<p><?php echo $total_books; ?></p>
</div>

<div class="card">
<h3>Total Members</h3>
<p><?php echo $total_members; ?></p>
</div>

<div class="card">
<h3>Issued Books</h3>
<p><?php echo $issued_books; ?></p>
</div>

<div class="card">
<h3>Returned Books</h3>
<p><?php echo $returned_books; ?></p>
</div>

<div class="card">
<h3>Overdue Books</h3>
<p><?php echo $overdue_books; ?></p>
</div>

</div>

</body>
</html>