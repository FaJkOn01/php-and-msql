<?php
include_once('config.php');

$batman = $_GET['id'];

$sql = "DELETE FROM films WHERE id = :id";

$getUsers = $conn->prepare($sql);

$getUsers->bindParam(':id', $id);

$getUsers->execute();

header("Location:dashboard.php");


?> 