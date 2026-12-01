<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

</head>
<body>

<?php 
include_once('config.php');
$getUsers = $conn->prepare("SELECT * FROM users");
$getUsers->execute();
$users = $getUsers->fetchAll();


?>



    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Name</th>
                <th>Surname</th>
                <th>Password</th>
                <th>Email</th>
                <th>Update</th>
            </tr>
        </thead>

        <?php
        foreach($users as $user) {
 
        

        ?>
        <tr>
            <td><?=  $user['id']; ?></td>
            <td><?=  $user['username']; ?></td>
            <td><?=  $user['name']; ?></td>
            <td><?=  $user['surname']; ?></td>
            <td><?=   $user['password']; ?></td>
            <td><?=   $user['email']; ?></td>
  
        </tr>

    </table>
    <?php
    }


    ?>

    
</body>
</html>