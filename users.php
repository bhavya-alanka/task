<?php
include("db.php");

$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search = "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';

if($sort == 'name'){
    $order = "first_name ASC";
}
elseif($sort == 'email'){
    $order = "email ASC";
}
else{
    $order = "id ASC";
}

if(isset($_GET['search']) && !empty($_GET['search']))
{
    $search = $_GET['search'];

    $result = mysqli_query($conn,
    "SELECT * FROM users
     WHERE first_name LIKE '%$search%'
     OR last_name LIKE '%$search%'
     OR email LIKE '%$search%'
     ORDER BY $order LIMIT $start,$limit");

    $countQuery = mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users
     WHERE first_name LIKE '%$search%'
     OR last_name LIKE '%$search%'
     OR email LIKE '%$search%'");
}
else
{
    $result = mysqli_query($conn,
    "SELECT * FROM users ORDER BY $order LIMIT $start,$limit");

    $countQuery = mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users");
}

$totalRecords = mysqli_fetch_assoc($countQuery)['total'];
$totalPages = ceil($totalRecords / $limit);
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

        h2{
            text-align:center;
        }

        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .add-btn{
            background:#4CAF50;
            color:white;
            padding:10px 15px;
            border-radius:5px;
            text-decoration:none;
        }

        form{
            margin-bottom:20px;
        }

        input[type="text"]{
            padding:10px;
            width:250px;
        }

        button{
            padding:10px 15px;
            background:#2196F3;
            color:white;
            border:none;
            cursor:pointer;
            border-radius:5px;
        }

        table{
            width:100%;
            background:white;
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

        .edit{
            background:orange;
            color:white;
            padding:5px 10px;
            border-radius:5px;
            text-decoration:none;
        }

        .delete{
            background:red;
            color:white;
            padding:5px 10px;
            border-radius:5px;
            text-decoration:none;
        }
        body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#74ebd5,#ACB6E5);
    padding:20px;
}

h2{
    text-align:center;
    color:#333;
}

table{
    width:100%;
    background:white;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

tr:hover{
    background:#f5f5f5;
}

button:hover,
.add-btn:hover,
.edit:hover,
.delete:hover{
    opacity:0.8;
    transition:0.3s;
}
.dashboard-card{
    width:250px;
    margin:20px auto;
    padding:15px;
    background:white;
    text-align:center;
    font-size:20px;
    font-weight:bold;
    border-radius:10px;
    box-shadow:0px 4px 10px rgba(0,0,0,0.2);
}
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#74ebd5,#ACB6E5);
    padding:20px;
}

table{
    width:100%;
    background:white;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

tr:hover{
    background:#f5f5f5;
    transition:0.3s;
}

.edit:hover,
.delete:hover,
.add-btn:hover,
button:hover{
    opacity:0.8;
}
    </style>
</head>

<body>

<h2>Registered Users</h2>
<?php
$count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$count_row = mysqli_fetch_assoc($count_result);
?>

<div class="dashboard-card">
    Total Users: <?php echo $count_row['total']; ?>
</div>

<div class="top-bar">
    <a class="add-btn" href="register.php">Add New User</a>
</div>

<form method="GET">
    <input
        type="text"
        name="search"
        placeholder="Search user..."
        value="<?php echo $search; ?>">

    <button type="submit">Search</button>
</form>
<br>
<div style="margin-bottom:15px;">

<a href="?sort=id"
style="padding:8px 12px;background:#3F5EFB;color:black;text-decoration:none;border-radius:5px;gap:10px">
Sort by ID
</a>

<a href="?sort=name"
style="padding:8px 12px;background:white;color:black;text-decoration:none;border-radius:5px;gap:100px">
Sort by Name
</a>

<a href="?sort=email"
style="padding:8px 12px;background:#AA50AA;color:black;text-decoration:none;border-radius:5px;gap:100px">
Sort by Email
</a>

</div>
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

        <a class="delete"
           href="delete.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete this user?');">
           Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>
<br><br>

<div style="text-align:center;">
<?php
for($i=1; $i<=$totalPages; $i++)
{
    echo "<a href='?page=$i&search=$search'
    style='padding:8px 12px;
    margin:5px;
    background:#4CAF50;
    color:white;
    text-decoration:none;
    border-radius:5px;'>$i</a>";
}
?>
</div>

</body>
</html>