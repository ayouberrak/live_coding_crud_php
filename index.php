<!-- show info function -->
 <?php


    require 'conn.php';

    $sql = "SELECT * FROM users";
    $result = mysqli_query($conn, $sql);



?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs</title>
</head>
<body>

<h1>Utilisateurs</h1>

<a href="add.php">Ajouter un utilisateur</a>

<table border="1" cellpadding="8" style="margin-top:20px;">
    <tr>
        <th>ID</th><th>Nom</th><th>Email</th><th>Age</th><th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['age'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="confirm('Supprimer ?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>

</body>
</html>

