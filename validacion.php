<?php
	 if($_SERVER["REQUEST_METHOD"]=="POST"){
        
	$nombre=trim($_POST['nombre']);
    $apellido=trim($_POST['apellido']);
    $direccion=trim($_POST['direccion']);
    $telefono=trim($_POST['telefono']);
    $correo=trim($_POST['correo']);


if(empty($nombre)){
        echo "<h3>el campo nombre esta vacio</h3>";
}
if(empty($apellido)){
        echo "<h3>el campo apellido esta vacio</h3>";
}
if(empty($direccion)){
        echo "<h3>el campo direccion esta vacio</h3>";
}
if(empty($telefono)){
        echo "<h3>el campo telefono esta vacio</h3>";
}
if(empty($correo)){
        echo "<h3>el campo correo esta vacio</h3>";
}  
    $abc = "/^[a-z A-Z ñÑ áéíóúÁÉÍÓÚ\s]+$/";
    if (!preg_match($abc, $nombre)) {
        echo "<h3>El nombre no es válido</h3>";
    } 
       if (!preg_match($abc, $apellido)) {
        echo "<h3>El apellido no es válido</h3>";
    } 
    
    $numeroTelef = "/^(0414|0424|0412|0422|0416|0426)[0-9]{7}$/";
    if (!preg_match($numeroTelef, $telefono)) {
        echo "<h3>El número de teléfono es incorrecto</h3>";
    }


if(strlen($telefono) !== 11){

echo "<h3>el numero de telefono debe ser maximo 11 numeros</h3>";
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    echo "<h3>el correo es incorrecto</h3>";
}
else{
    echo " 
    <h4>nombre:$nombre</h4>
    <h4>apellido:$apellido</h4>
    <h4>direccion:$direccion</h4>
    <h4>telefono:$telefono</h4>
    <h4>correo:$correo</h4>
    
    ";
}
     }

?>







     