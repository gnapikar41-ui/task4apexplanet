<?php
include "includes/db.php";
include "includes/header.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM books WHERE id='$id'");
$book = mysqli_fetch_assoc($result);
?>

<div class="container mt-5">

<div class="row">

<div class="col-md-4">

<img src="images/<?php echo $book['image']; ?>"
class="img-fluid">

</div>

<div class="col-md-8">

<h2><?php echo $book['title']; ?></h2>

<h5><?php echo $book['author']; ?></h5>

<h3 class="text-success">
₹<?php echo $book['price']; ?>
</h3>

<p>
<?php echo $book['description']; ?>
</p>

<a href="cart.php?id=<?php echo $book['id']; ?>"
class="btn btn-success">
Add To Cart
</a>

</div>

</div>

</div>

<?php include "includes/footer.php"; ?>