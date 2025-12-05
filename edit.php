
<!-- modifier function -->
 <?php
require 'conn.php';

$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    $sql_update = "UPDATE users 
                   SET name='$name', email='$email', age='$age' 
                   WHERE id=$id";

    if (mysqli_query($conn, $sql_update)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erreur lors de la modification.";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h1>Modifier utilisateur</h1>

<form method="POST">
    Nom : <input type="text" name="name" value="<?= $user['name'] ?>"><br><br>
    Email : <input type="email" name="email" value="<?= $user['email'] ?>"><br><br>
    Age : <input type="number" name="age" value="<?= $user['age'] ?>"><br><br>

    <button type="submit" name="submit">Modifier</button>
</form>

</body>
</html>
