<?php
include_once('config.php');

$id = $_GET['id'];

$getFilm = $conn->prepare("SELECT * FROM films WHERE id = :id");
$getFilm->bindParam(':id', $id);
$getFilm->execute();

$data = $getFilm->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Film not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film</title>

    <style>
        form > input {
            margin-bottom: 10px;
            font-size: 20px;
            padding: 10px;
        }

        button {
            background-color: white;
            border: 1px solid black;
            padding: 15px 45px;
            font-size: 25px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <form action="update.php" method="post">

        <input type="hidden" name="id"
        value="<?php echo htmlspecialchars($data['id']); ?>">

        <input type="text" name="name"
        placeholder="Name"
        value="<?php echo htmlspecialchars($data['name']); ?>"><br>

        <input type="text" name="year"
        placeholder="Year"
        value="<?php echo htmlspecialchars($data['year']); ?>"><br>

        <input type="text" name="genre"
        placeholder="Genre"
        value="<?php echo htmlspecialchars($data['genre']); ?>"><br>

        <br><br>

        <button type="submit" name="submit">Update</button>

    </form>

    <a href="dashboard.php">Dashboard</a>

</body>
</html>