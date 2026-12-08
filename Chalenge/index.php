<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>

        form>input{
            margin-bottom: 10px;
            font-size: 20px;
            padding: 10px;

        }

        button{
            background: none;
            border: none;
            border: 1px solid black;
            padding: 15px 45px;
            font-size: 25px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    
     <form action="add.php" method="POST">
        <input type="text" name="id" placeholder="ID">
        <input type="text" name="name" placeholder="Name">
        <input type="text" name="year" placeholder="Year">
        <input type="text" name="genre" placeholder="Genre">
        <button type="submit" name="submit" value="Add Film">ADD</button>
    </form>

    
</body>
</html>