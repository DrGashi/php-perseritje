<?php
    include_once('config.php');
    if(isset($_POST['id'])){
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "UPDATE users SET name=:name, email=:email, password=:password WHERE id=:id";
        $prep = $conn->prepare($sql);
        $prep->bindParam(":id", $id);
        $prep->bindParam(':name', $name);
        $prep->bindParam(':email', $email);
        $prep->bindParam(':password', $password);

        $prep->execute();
        header('Location:dashboard.php');
    }

?>