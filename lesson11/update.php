<?php  
include_once('config.php');

if(isset($_POST['submit'])) {
    $username = $_POST['username'];
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $password = $_POST['password'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET username = '$username', name = '$name', surname = '$surname', password = '$password', email = '$email' WHERE id = $id";

    $insert = $conn->prepare($sql);

    $prep->bindParam(':username', $username);
    $prep->bindParam(':name', $name);
    $prep->bindParam(':surname', $surname);
    $prep->bindParam(':password', $password);
    $prep->bindParam(':email', $email);
    $prep->execute();

    header("Location:dashboard.php");
}
?>