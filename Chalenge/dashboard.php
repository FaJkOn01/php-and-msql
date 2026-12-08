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

$getUsers = $conn->prepare("SELECT * FROM films");
$getUsers->execute();
$films = $getUsers->fetchAll();
?>

<table border="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Year</th>
            <th>Genre</th>
        </tr>
    </thead>

    <tbody>

        <?php
        foreach($films as $user) {
        ?>

        <tr>
            <td><?= $user['id']; ?></td>
            <td><?= $user['name']; ?></td>
            <td><?= $user['year']; ?></td>
            <td><?= $user['genre']; ?></td>
        </tr>

        <?php
        }
        ?>

    </tbody>
</table>

</body>
</html>