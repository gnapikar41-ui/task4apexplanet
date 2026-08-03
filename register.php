<?php
include "includes/db.php";

$message = "";

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "<div class='alert alert-danger'>Email already exists.</div>";
    }
    else
    {
        $sql = "INSERT INTO users(name,email,password,phone,address)
                VALUES('$name','$email','$password','$phone','$address')";

        if(mysqli_query($conn,$sql))
        {
            $message = "<div class='alert alert-success'>
            Registration Successful. <a href='login.php'>Login Now</a>
            </div>";
        }
        else
        {
            $message = "<div class='alert alert-danger'>Registration Failed.</div>";
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<div class="container mt-5" style="max-width:600px;">

<h2 class="text-center mb-4">User Registration</h2>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control" required>
</div>

<div class="mb-3">
<label>Address</label>
<textarea name="address" class="form-control" required></textarea>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary w-100" name="register">
Register
</button>

</form>

</div>

<?php include "includes/footer.php"; ?>