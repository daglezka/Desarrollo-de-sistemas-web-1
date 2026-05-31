<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Captura de datos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dive">
        <h1>Captura de datos personales</h1>
        <br>
        <h2>Ingresa los datos que se te piden</h2>
        <br>
        <p>Mi primera encuesta</p>
        <hr>
        <form action="resultados.php" method="post">
            <label for="Name">Nombre:</label>
            <input type="text" id="Name" name="Name" value="Ingresa tu nombre"><br><br>
            
            <label for="Age">Edad:</label>
            <input type="number" id="Age" name="Age" value="Ingresa tu edad"><br><br>
            
            <label for="City">Ciudad donde vives:</label>
            <input type="text" id="City" name="City" value="Ingresa tu Ciudad"><br><br>
            
            <label for="Birthday">Fecha de nacimiento:</label>
            <input type="date" id="Birthday" name="Birthday" value="Ingresa tu fecha de nacimiento"><br><br>
            
            <label for="Hobby">Pasatiempo:</label>
            <input type="text" id="Hobby" name="Hobby" value="Ingresa tu pasatiempo"><br><br>
            
            <center><button type="submit">¡Ingresamos datos!</button></center>
        </form>
    </div>
</body>
</html>