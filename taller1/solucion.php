<?php
//------------------------- EJERCICIO 01 ------------------------------
echo "<strong>PRÁCTICA 01</strong><br>";
echo "Distintos formatos para mostrar fecha y hora actual<br><br>";

echo date('Y-m-d H:i:s') . "<br>"; 
echo date('Y-m-d') . "<br>"; 
echo date('d-m-Y H:i:s') . "<br>"; 
echo date('l, j F \o\f Y') . "<br>"; 
echo date('d/m/y') . "<br>"; 
echo date('j/n/Y') . "<br>"; 
echo date('D, M j, Y') . "<br>"; 
echo date('g:i a') . "<br>"; 
echo date('h:i:s A') . "<br>"; 
echo date('H:i:s.v') . "<br>"; 
echo date('F Y') . "<br>"; 
echo date('\W\e\e\k W') . "<br>"; 
echo date('\D\i\a z \d\e\l\ \a\ñ\o'); 
echo "<hr>";

//------------------------- EJERCICIO 02 ------------------------------
echo "<strong>PRÁCTICA 02</strong><br>";
echo "Uso de gettype() para identificar tipos de datos<br><br>";

$numEntero = 12;
$saludo = "Bienvenido";
$numDecimal = 8.4;
$esValido = false;

echo "numEntero = $numEntero -> ", gettype($numEntero) . "<br>";
echo "saludo = $saludo -> ", gettype($saludo) . "<br>";
echo "numDecimal = $numDecimal -> ", gettype($numDecimal) . "<br>";
echo "esValido = $esValido -> ", gettype($esValido);
echo "<hr>";

//------------------------- EJERCICIO 03 ------------------------------
echo "<strong>PRÁCTICA 03</strong><br>";
echo "Comprobación de existencia con isset()<br><br>";

echo "\$saludo = $saludo<br>";
if (isset($saludo)) {
    echo "La variable \$saludo está declarada y su valor es: " . $saludo;
} else {
    echo "La variable \$saludo no existe o tiene valor nulo";
}
echo "<hr>";

//------------------------- EJERCICIO 04 ------------------------------
echo "<strong>PRÁCTICA 04</strong><br>";
echo "Eliminación de variables mediante unset()<br><br>";

unset($saludo);
if (isset($saludo)) {
    echo "La variable \$saludo sigue activa con: " . $saludo;
} else {
    echo "La variable \$saludo fue eliminada o es nula";
}
echo "<hr>";

//------------------------- EJERCICIO 05 ------------------------------
echo "<strong>PRÁCTICA 05</strong><br>";
echo "Verificación de contenido con empty()<br><br>";

if (empty($numDecimal)) {
    echo "La variable \$numDecimal no tiene ningún valor asignado";
} else {
    echo "La variable \$numDecimal almacena el dato: " . $numDecimal;
}
echo "<hr>";

//------------------------- EJERCICIO 06 ------------------------------
echo "<strong>PRÁCTICA 06</strong><br>";
echo "Ordenamiento de un arreglo indexado<br><br>";

$ciudades = ["Bogotá", "Medellín", "Cali", "Barranquilla", "Cartagena", "Pereira", "Manizales", "Bucaramanga"];
echo "<pre>"; print_r($ciudades); echo "</pre><br>";

echo "Orden ascendente (sort):";
sort($ciudades);
echo "<pre>"; print_r($ciudades); echo "</pre>";

echo "Orden descendente (rsort):";
rsort($ciudades);
echo "<pre>"; print_r($ciudades); echo "</pre>";
echo "<hr>";

//------------------------- EJERCICIO 07 ------------------------------
echo "<strong>PRÁCTICA 07</strong><br>";
echo "Ordenamiento por clave en arreglo asociativo<br><br>";

$inventario = [
    "Teclado" => 35,
    "Mouse" => 18,
    "Monitor" => 120,
    "Audífonos" => 40,
    "Cámara" => 55,
    "Micrófono" => 62,
    "Parlantes" => 29,
    "Memoria" => 15
];
echo "<pre>"; print_r($inventario); echo "</pre><br>";

echo "Claves de la A a la Z (ksort):";
ksort($inventario);
echo "<pre>"; print_r($inventario); echo "</pre>";

echo "Claves de la Z a la A (krsort):";
krsort($inventario);
echo "<pre>"; print_r($inventario); echo "</pre>";
echo "<hr>";

//------------------------- EJERCICIO 08 ------------------------------
echo "<strong>PRÁCTICA 08</strong><br>";
echo "Extracción de texto con substr()<br><br>";

$textoOriginal = "Permite obtener un fragmento específico dentro de una cadena de texto.";
$fragmento = substr($textoOriginal, 27, 25);
echo $fragmento;
echo "<hr>";

//------------------------- EJERCICIO 09 ------------------------------
echo "<strong>PRÁCTICA 09</strong><br>";
echo "Conteo exacto de caracteres con mb_strlen()<br><br>";

$oracion = "La plataforma educativa permite gestionar cursos virtuales y descargar certificados oficiales.";
$totalCaracteres = mb_strlen($oracion);
echo "El texto \"$oracion\" cuenta con un total de: $totalCaracteres caracteres.";
echo "<hr>";

//------------------------- EJERCICIO 10 ------------------------------
echo "<strong>PRÁCTICA 10</strong><br>";
echo "Conversión de cadena a arreglo con explode()<br><br>";

$datosSeparados = "Carlos*Lucía*Andrés*Camila";
echo $datosSeparados . "<br>";
$listaPersonas = explode("*", $datosSeparados);
echo "<pre>"; print_r($listaPersonas); echo "</pre>";
echo "<hr>";

//------------------------- EJERCICIO 11 ------------------------------
echo "<strong>PRÁCTICA 11</strong><br>";
echo "Reemplazo de caracteres con strtr()<br><br>";

$parrafo = "El desarrollo web moderno combina lógica en el servidor con interfaces dinámicas para el usuario.";
echo $parrafo . "<br>";
$parrafoModificado = strtr($parrafo, "aeiou", "AEIOU");
echo $parrafoModificado;
echo "<hr>";

//------------------------- EJERCICIO 12 ------------------------------
echo "<strong>PRÁCTICA 12</strong><br>";
echo "Primera letra en mayúscula usando ucfirst()<br><br>";

$usuario = "sebastian";
echo "Texto original: $usuario<br>";
echo "Con inicial en mayúscula: " . ucfirst($usuario);
echo "<hr>";

//------------------------- EJERCICIO 13 ------------------------------
echo "<strong>PRÁCTICA 13</strong><br>";
echo "Conversión a minúsculas con strtolower()<br><br>";

$correoMayus = "CONTACTO.SOPORTE2026@EMPRESA.COM";
echo "Correo original: $correoMayus<br>";
echo "Correo normalizado: " . strtolower($correoMayus);
echo "<hr>";

//------------------------- EJERCICIO 14 ------------------------------
echo "<strong>PRÁCTICA 14</strong><br>";
echo "Longitud de una palabra con strlen()<br><br>";

$palabraClave = "Programacion";
echo $palabraClave . "<br>";
echo "La palabra $palabraClave contiene esta cantidad de letras: " . strlen($palabraClave);
echo "<hr>";

//------------------------- EJERCICIO 15 ------------------------------
echo "<strong>PRÁCTICA 15</strong><br>";
echo "Extraer usuario de un correo con strstr()<br><br>";

$correoCompleto = "sebastian.dev@tecnologia.com";
echo "Dirección completa: $correoCompleto<br>";
echo "Nombre de usuario antes del arroba: " . strstr($correoCompleto, "@", true);
echo "<hr>";

//------------------------- EJERCICIO 16 ------------------------------
echo "<strong>PRÁCTICA 16</strong><br>";
echo "Sustitución múltiple con str_replace()<br><br>";

$mensaje = "practicando logica de programacion en el curso virtual";
echo $mensaje . "<br>";
$mensajeCifrado = str_replace(["a", "e", "i"], ["@", "3", "1"], $mensaje);
echo $mensajeCifrado;
echo "<hr>";

//------------------------- EJERCICIO 17 ------------------------------
echo "<strong>PRÁCTICA 17</strong><br>";
echo "Ubicación de un carácter con strpos()<br><br>";

$correoBusqueda = "sebastian.dev@tecnologia.com";
echo $correoBusqueda . "<br>";
echo "El símbolo @ está ubicado en el índice: " . strpos($correoBusqueda, "@");
echo "<hr>";

//------------------------- EJERCICIO 18 ------------------------------
echo "<strong>PRÁCTICA 18</strong><br>";
echo "Cálculo de raíz cuadrada con sqrt()<br><br>";

$area = 81;
echo "El área del cuadrado es de $area m²<br>";
echo "La medida de cada lado (raíz cuadrada) es: " . sqrt($area);
echo "<hr>";

//------------------------- EJERCICIO 19 ------------------------------
echo "<strong>PRÁCTICA 19</strong><br>";
echo "Obtener caracteres finales con substr()<br><br>";

$codigoProducto = "PROD-9482";
echo "El código es: $codigoProducto<br>";
echo "Los últimos 4 dígitos de $codigoProducto son: " . substr($codigoProducto, -4);
echo "<hr>";

//------------------------- EJERCICIO 20 ------------------------------
echo "<strong>PRÁCTICA 20</strong><br>";
echo "Búsqueda dentro de un arreglo con in_array()<br><br>";

$invitados = ["Mateo", "Valeria", "Nicolás", "Mariana", "Samuel", "Gabriela", "Tomás"];
echo "<pre>"; print_r($invitados); echo "</pre>";

$buscarInvitado1 = "Mariana";
echo "Consultando a: $buscarInvitado1<br>";
if (in_array($buscarInvitado1, $invitados)) {
    echo "Confirmado: $buscarInvitado1 sí está en la lista de invitados.";
} else {
    echo "Aviso: $buscarInvitado1 NO figura en la lista.";
}
echo "<br><br>";

$buscarInvitado2 = "Fernando";
echo "Consultando a: $buscarInvitado2<br>";
if (in_array($buscarInvitado2, $invitados)) {
    echo "Confirmado: $buscarInvitado2 sí está en la lista de invitados.";
} else {
    echo "Aviso: $buscarInvitado2 NO figura en la lista.";
}
?>