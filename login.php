<?php
session_start();
include "includes/db.php";

$error = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // --------------------------
    // Check Admin Login
    // --------------------------

    $admin = mysqli_query($conn,"
        SELECT * FROM admin
        WHERE username='$email'
        AND password='$password'
    ");

    if(mysqli_num_rows($admin) > 0)
    {
        $row = mysqli_fetch_assoc($admin);

        $_SESSION['admin'] = $row['username'];

        header("Location: admin/dashboard.php");
        exit();
    }

    // --------------------------
    // Check User Login
    // --------------------------

    $user = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($user) > 0)
    {
        $row = mysqli_fetch_assoc($user);

        if(password_verify($password, $row['password']))
        {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];

            header("Location: index.php");
            exit();
        }
    }

    $error = "Invalid Username/Email or Password";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>BookStore Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
}

.login-box{
    width:450px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

</style>

</head>

<body>

<div class="login-box">

<h1 class="text-center mb-4">BookStore Login</h1>

<?php if($error!=""){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Email / Admin Username</label>
<input type="text" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-primary w-100">
Login
</button>

</form>

<div class="text-center mt-3">
<a href="register.php">Create New Account</a>
</div>

</div>

</body>
</html>