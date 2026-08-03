<?php
include "includes/db.php";
include "includes/header.php";

$result = mysqli_query($conn,"SELECT * FROM books");
?>

<div class="container mt-5">

<h2 class="text-center mb-4">Available Books</h2>

<div class="row">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="col-md-3 mb-4">

<div class="card h-100">

<img src="https://picsum.photos/300/250?random=<?php echo $row['id']; ?>" class="card-img-top">

<div class="card-body">

<h5><?php echo $row['title']; ?></h5>

<p>
Author:
<?php echo $row['author']; ?>
</p>

<h4 class="text-success">
₹<?php echo $row['price']; ?>
</h4>

<a href="book_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
View Details
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<?php include "includes/footer.php"; ?>