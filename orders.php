<?php
session_start();
include "includes/db.php";
include "includes/header.php";

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,"
SELECT * FROM orders
WHERE user_id='$user_id'
ORDER BY id DESC
");
?>

<div class="container mt-5">

<h2 class="mb-4">My Orders</h2>

<?php if(mysqli_num_rows($result) > 0){ ?>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>Order ID</th>
<th>Total Amount</th>
<th>Status</th>
<th>Order Date</th>
</tr>
</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>#<?php echo $row['id']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td>
<?php
if($row['status']=="Pending")
{
    echo "<span class='badge bg-warning text-dark'>Pending</span>";
}
elseif($row['status']=="Processing")
{
    echo "<span class='badge bg-info'>Processing</span>";
}
elseif($row['status']=="Delivered")
{
    echo "<span class='badge bg-success'>Delivered</span>";
}
else
{
    echo "<span class='badge bg-danger'>Cancelled</span>";
}
?>
</td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<?php } else { ?>

<div class="alert alert-info">
No orders found.
</div>

<?php } ?>

</div>

<?php include "includes/footer.php"; ?>