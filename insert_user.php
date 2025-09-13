<?php
include("connection.php");
$con = connection();

$id = null;
$fecha = $_POST['Fecha'];
$Hora_inicio = $_POST['Hora_inicio'];
$hora_final = $_POST['hora_final'];
$estado = $_POST['estado'];

$sql = "INSERT INTO recuperacion_is VALUES('$id','$fecha','$Hora_inicio','$hora_final','$estado')";
$query = mysqli_query($con, $sql);

if($query){
    Header("Location: index.php");
}else{

}

?>



