<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Formulario PHP</title>
</head>
<center>
<body >

    <h2>Formulario</h2>

    <form action="backend.php" method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <br><br>

        <button type="submit" name="accion" value="guardar">
            Guardar
        </button>
    </form>

</body>
</center>
</html>