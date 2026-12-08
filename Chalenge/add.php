<?php

include_once('config.php');

if(isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];

    $sql = "INSERT INTO films (id, name, year, genre) VALUES (:id, :name, :year, :genre)";

    $insert = $conn->prepare($sql);

    $insert->bindParam(':id', $id);
    $insert->bindParam(':name', $name);
    $insert->bindParam(':year', $year);
    $insert->bindParam(':genre', $genre);
    $insert->execute();

    echo "Films added successfully!";
}

?>