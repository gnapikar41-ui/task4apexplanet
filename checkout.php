<?php
session_start();
include "includes/db.php";
include "includes/header.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['cart']))
{
    echo "<div class='container mt-5'>
            <div class='alert alert-warning'>
            Cart is Empty
            </div>
          </div>";

    include "includes/footer.php";
    exit();
}

$total=0;

foreach($_SESSION['cart'] as $id=>$qty)
{

$r=mysqli_query($conn,"SELECT * FROM books WHERE id=$id");

$row=mysqli_fetch_assoc($r);

$total+=$row['price']*$qty;

}

mysqli_query($conn,"INSERT INTO orders(user_id,total_amount,status)
VALUES
(
".$_SESSION['user_id'].",
$total,
'Pending'
)");

$order_id=mysqli_insert_id($conn);

foreach($_SESSION['cart'] as $id=>$qty)
{

$r=mysqli_query($conn,"SELECT * FROM books WHERE id=$id");

$row=mysqli_fetch_assoc($r);

mysqli_query($conn,"
INSERT INTO order_items(order_id,book_id,quantity,price)
VALUES
(
$order_id,
$id,
$qty,
".$row['price']."
)");

}

unset($_SESSION['cart']);

?>

<div class="container mt-5">

<div class="alert alert-success">

<h2>Order Placed Successfully 🎉</h2>

<h4>Your Order ID :
<?php echo $order_id; ?>
</h4>

</div>

<a href="books.php" class="btn btn-primary">
Continue Shopping
</a>

</div>

<?php include "includes/footer.php"; ?>