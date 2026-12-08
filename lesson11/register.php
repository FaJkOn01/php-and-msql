<?php


include_once('config.php');


if(isset($_POST["submit"]))
{
    $name = $_POST["name"];
    $username = $_POST["username"];
    $surname = $_POST["surname"];
    $email = $_POST["email"];
    $tempPass = $_POST["password"];
    $password = password_hash($tempPass, PASSWORD_DEFAULT);

    if(empty($name) || empty($username) || empty($surname) || empty($email) || empty($tempPass)){
        echo "Please fill in all fields.";
    }
    else{
        $sql = "SELECT * FROM users WHERE username=:username;

        $tempSQL = $conn->prepare(sql);
        $tempSQL->bindParam(':username', $username);
        $tempSQL->execute();

        if($tempSQL->rowCount() > 0){
            echo "Username already exists.";
        }else{
            $sql = "INSERT INTO users (name, username, surname, email, password) VALUES (:name, :username, :surname, :email, :password)";
            $insertSql = $conn->prepare($sql);
            $insertSql->bindParam(':name', $name);
            $insertSql->bindParam(':username', $username);
            $insertSql->bindParam(':surname', $surname);
            $insertSql->bindParam(':email', $email);
            $insertSql->bindParam(':password', $password);

            if($insertSql->execute()){
                echo "Registration successful.";
                header("refresh: 2; url=login.php");
            }else{
                echo "Error occurred during registration.";
        }
        }
    }
}
       
    




?>