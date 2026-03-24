<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" type="text/css" href="estilo.css">
           </head>
        <body>

<form method="POST" action=""> 
<h1>Formulario</h1>

<h2>nombre</h2>
<input type="text" name="nombre"  >

<h2>apellido</h2>
<input type="text" name="apellido"  >

<h2>dirrecion</h2>
<input type="text" name="direccion"  >

<h2>telefono</h2>
<input type="number" name="telefono"  >
<h2>correo</h2>
<input type="e" name="correo"  >
<br>
<br>
<button type="submit">envia</button>
<?php
include("validacion.php");

?>

</form>




        </body>
 
</html>