
<!--  add function -->
<?php

    require "conn.php";

    if(isset($_POST['submit'])) {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $age = $_POST['age'];

        $sql = "    INSERT INTO users (name, email, age)
                    VALUES ('$name', '$email', '$age')";

        $result = mysqli_query($conn, $sql);

        if($result) {
            header("Location: index.php");
            exit;
        }else {
            echo "Error WHile inserting";
        }
    }


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter utilisateur</title>
</head>
<body>

<h1>Ajouter un utilisateur</h1>

<form action="" method="POST">
    Nom : <input type="text" name="name" required><br><br>
    Email : <input type="email" name="email" required><br><br>
    Age : <input type="number" name="age" required><br><br>
    <button type="submit" name="submit">Ajouter</button>
</form>

</body>
</html>


