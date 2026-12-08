<?php  
include_once('config.php');

if(isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];


    $sql = "UPDATE films SET  name = ':name', year = ':year', genre = ':genre' WHERE id = ':id'";

    $insert = $conn->prepare($sql);

    $insert->bindParam(':id', $id);
    $insert->bindParam(':name', $name);
    $insert->bindParam(':year', $year);
    $insert->bindParam(':genre', $genre);
    $insert->execute();

    header("Location:dashboard.php");
}
?>