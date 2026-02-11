<?php
$host = "localhost";
$user = "root";       // cambia si tienes otro usuario
$pass = "";           // cambia si tienes contraseña
$db   = "inlotrans";

$conn = new mysqli($host, $user, $pass, $db);
//$conexion = new PDO("mysql:host=$host;dbname=$db",$user,$pass);

   
if ($conn->connect_error) {
  die("Error de conexión: " . $conn->connect_error);

}else{
      echo "Conexion Exitosa a la db $db";
}

?>
