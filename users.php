<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Users</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            padding:20px;
        }

        table{
            width:100%;
            background:White;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #ddd;
            padding:12px;
            text-align:center;
        }

        th{
            background:#4CAF50;
            color:white;
        }

        a{
            text-decoration:none;
            padding:5px 10px;
            border-radius:5px;
        }

        .edit{
            background:orange;
            color:white;
        }

        .delete{
            background:red;
            color:white;
        }
    </style>
</head>

<body>

<h2>Registered Users</h2>
      <a href="register.php">Add new User</a><br><br>
<table>

<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['first_name']; ?></td>
    <td><?php echo $row['last_name']; ?></td>
    <td><?php echo $row['email']; ?></td>

    <td>
        <a class="edit"
           href="edit.php?id=<?php echo $row['id']; ?>">
           Edit
        </a>

       <a class="delete" href="delete.php?id=<?php echo $row['id']; ?>"
        onclick="return confirm('Are you sure you want to delete this user?');">
          Delete
       </a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>