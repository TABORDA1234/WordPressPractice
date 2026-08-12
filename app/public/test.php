<?php 

//variables
$age = 22;

$nombre = 'Juan';

$IsSessionReady = true;

//funciones
function saludar($nombre){
    echo "Hola $nombre";
}
saludar('Juan');

//arrays
$food = array('Pizza', 'Hamburguesa', 'Sushi'); 


//imprimir un array que se detenga solo
$count = 0;
while($count < count($food)){
    echo $food[$count];
    $count++;
}

//definir una constante
//primero el nombre de la variable despues el valor
define('PI', 3.1416);
//no hace falta poner $ para llamar a una constante
echo PI;

?>
