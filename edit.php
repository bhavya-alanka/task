<?php

include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,
          "SELECT * FROM users WHERE id=$id");

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];

    mysqli_query($conn,
    "UPDATE users SET
     first_name='$first_name',
     last_name='$last_name',
     email='$email'
     WHERE id=$id");

    header("Location: users.php");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>

<body>

<h2>Edit User</h2>

<form method="POST">

    First Name:
    <input type="text"
           name="first_name"
           value="<?php echo $row['first_name']; ?>">
    <br><br>

    Last Name:
    <input type="text"
           name="last_name"
           value="<?php echo $row['last_name']; ?>">
    <br><br>

    Email:
    <input type="email"
           name="email"
           value="<?php echo $row['email']; ?>">
    <br><br>

    <button type="submit"
            name="update">
        Update User
    </button>

</form>

</body>
</html>