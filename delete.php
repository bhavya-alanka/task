<?php

include("db.php");

if(!isset($_GET['id']))
{
    die("Invalid Request");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare(
"DELETE FROM users WHERE id=?"
);

$stmt->bind_param(
"i",
$id
);

$stmt->execute();

header("Location: users.php");

?>