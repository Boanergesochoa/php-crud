<?php
include("connection.php");
$con = connection();

$sql = "SELECT * FROM recuperacion_is";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="CSS/style.css" rel="stylesheet">
    <title>Users CRUD</title>
</head>

<body>
    <div class="users-form">
        <h1>rejistro de dato</h1>
        <form action="insert_user.php" method="POST">
            <input type="text" name="Fecha"placeholder="fecha" >
            <input type="text" name="Hora inicio"placeholder="Hora inicio" >
            <input type="text" name="hora final"placeholder="hora final">
            <input type="text" name="estado"placeholder="estado">

            <input type="submit" value="Agregar">
        </form>
    </div>

    <div class="users-table">
        <h2>registro de datos</h2>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Fecha</th>
                    <th>Hora inicio</th>
                    <th>Hora final</th>
                    <th>estado</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($query)): ?>
                    <tr>
                        <th><?= $row['id'] ?></th>
                        <th><?= $row['Fecha'] ?></th>
                        <th><?= $row['Hora_inicio'] ?></th>
                        <th><?= $row['hora_final'] ?></th>
                        <th><?= $row['estado'] ?></th>
                        <th><a href="update.php?id<?= $row['id'] ?>"></a></th>
                        <th><a href="delete_user.php<?= $row['id'] ?>" ></a></th>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>

</html>