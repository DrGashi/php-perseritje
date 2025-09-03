<?php
    include_once("config.php");
    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $password=$_POST['password'];

        $sql="INSERT INTO users(name, email, password) VALUES (:name, :email, :password)";
        $sqlQuery = $conn->prepare($sql);
        
        $sqlQuery->bindParam(':name', $name);
        $sqlQuery->bindParam(':email', $email);
        $sqlQuery->bindParam(':password', $password);

        $sqlQuery->execute();
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <title>Add User</title>
    </head>
    <body>
        <fieldset>
            <legend>Add User</legend>
            <form action="add.php" method="post">
                <input type="text" name="name" id="name" placeholder="Name"><br>
                <input type="text" name="email" id="email" placeholder="Email"><br>
                <input type="password" name="password" id="password" placeholder="Password"><br>
                <button type="submit" name="submit">Add</button>
            </form>
        </fieldset>
    </body>
</html>