<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include "includes/header.php";
?>

<div class="container mt-5">

<div class="card p-4">

<h2>
Welcome,
<?php echo $_SESSION['user_name']; ?>
🎉
</h2>

<hr>

<h4>User Dashboard</h4>

<p>You have successfully logged in.</p>

<a href="books.php" class="btn btn-primary">
Browse Books
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</div>

<?php include "includes/footer.php"; ?>