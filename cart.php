<?php
session_start();
include "includes/db.php";
include "includes/header.php";

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    if(isset($_SESSION['cart'][$id]))
    {
        $_SESSION['cart'][$id]++;
    }
    else
    {
        $_SESSION['cart'][$id]=1;
    }

    echo "<div class='alert alert-success text-center'>
            Book Added to Cart
          </div>";
}
?>

<div class="container mt-5">

<h2 class="text-center">Shopping Cart</h2>

<table class="table table-bordered mt-4">

<tr>

<th>Book</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>

</tr>

<?php

$total=0;

if(isset($_SESSION['cart']))
{

foreach($_SESSION['cart'] as $id=>$qty)
{

$result=mysqli_query($conn,"SELECT * FROM books WHERE id=$id");
$row=mysqli_fetch_assoc($result);

$sub=$row['price']*$qty;

$total+=$sub;

?>

<tr>

<td><?php echo $row['title']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $qty; ?></td>

<td>₹<?php echo $sub; ?></td>

</tr>

<?php

}

}

?>

<tr>

<th colspan="3">Grand Total</th>

<th>₹<?php echo $total; ?></th>

</tr>

</table>

<a href="checkout.php" class="btn btn-success">
Proceed to Checkout
</a>

</div>

<?php include "includes/footer.php"; ?>