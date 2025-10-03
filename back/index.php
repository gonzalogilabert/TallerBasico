<html>
<h1>Taller de inicio de php</h1>
</br></br>

<hr>

<?php
//Es copdigo php
//esto se genera en servidor, en el sevidor de aplicaciones
echo "lo que queramos";
echo "</br></br>";
echo $today = date("d.m.y");
?>

<hr>
</br></br>
<?php
//Es copdigo php
//esto se genera en servidor, en el sevidor de aplicaciones
echo "Session I";
?>

<?php   
$Nombre="Gonzalo";
$Nombre="Guille";
echo $Nombre;
echo $Nombre;

//Indexado
$frutas=["limon", "pera"];
//Asociativo
$personas=["nombre" => "Juan", "edad" =>30];


class Persona{
    public $nombre;
    Public $edad;
}
$oNombre= new Persona();
$oNombre->nombre= "Juan";
$oNombre->edad=30;

//Parar pintar el objeto entero por pantalla
var_dump($oNombre);

//echo $oNombre;

?>

</html>