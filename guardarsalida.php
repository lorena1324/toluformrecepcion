<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $usuario = $_POST['usuario'];
  $placa = $_POST['placa'];
  $observaciones = $_POST['observaciones'];

  $sql = "INSERT INTO salidas_vehiculos (usuario, placa, observaciones)
          VALUES (?, ?, ?)";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sss", $usuario, $placa, $observaciones);

  if ($stmt->execute()) {
    echo "<script>
            alert('Salida registrada correctamente');
            window.location.href = 'index.html';
          </script>";
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
  $conn->close();
}
?>
