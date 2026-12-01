<?php  

include_once ('config.php');
$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE id = $id";

$prep = $conn->prepare($sql);

$prep->execute();

$data = $prep->fetch();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>

    <style>
        form>input{
            margin-bottom: 10px;
            font-size: 20px;
            padding: 5px;
        }

        button{
            background-color: none;
            border: none;
            border: 1px solid black;
            padding: 10px 40px;
            font-size: 20px;
            cursor: pointer;
        }


    </style>
</head>
<body>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?php echo $data['id'] ?>">
        <input type="text" name="username" placeholder="Username" value="<?php echo $data['username'] ?>"><br>
        <input type="text" name="name" placeholder="Name" value="<?php echo $data['name'] ?>"><br>
        <input type="text" name="surname" placeholder="Surname" value="<?php echo $data['surname'] ?>"><br>
        <input type="password" name="password" placeholder="Password" value="<?php echo $data['password'] ?>"><br>
        <input type="email" name="email" placeholder="Email" value="<?php echo $data['email'] ?>"><br>

        <br><br>
        <button type="submit" name="submit">Update</button>
    </form>
    <a href="dashboard.php">Dashboard</a>


    
</body>
</html>