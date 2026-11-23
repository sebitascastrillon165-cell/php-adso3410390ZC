<?php
// $_POST es un array asociativo que trae los datos enviados por POST del formulario
// isset = Determina si la variable esta declarada y es diferete a nulo
$nombre = isset($_POST["txtNombre"]) ? $_POST["txtNombre"] : "";
$email = isset($_POST["txtEmail"]) ? $_POST["txtEmail"] : "";

// Operador Nulo Seguro
// Si es String se pone "" para inidicar que es nulo (Vacio), y si es un dato numerico se debe poner 0 y para edad -1
$telefono = $_POST["txtTelefono"] ?? 0;
$ciudad = $_POST["txtCiudad"] ?? "";
$edad = $_POST["txtEdad"] ?? -1;
if ($edad >= 18) {
    $msg = "Usted es mayor de edad";
} elseif ($edad >= 0) {
    $msg = "Usted es menor de edad";
} else {
    $msg = "Edad incorrecta";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <div class="campo"> 
            <label>Nombre: <?php echo $nombre ?></label>
        </div>
        <div class="campo"> 
            <label>Email: <?php echo $email ?></label>
        </div>
        <div class="campo"> 
            <label>Telefono: <?php echo $telefono ?></label>
        </div>
        <div class="campo">
            <label>Ciudad: <?php echo $ciudad;?></label>
        </div>
        <div class="campo">
            <label>Edad: <?php echo $edad;?></label>
        </div>
        <div class="campo">
            <label>Mayoria edad: <?php echo $msg;?></label>
        </div>
    </main>
</body>
</html>
