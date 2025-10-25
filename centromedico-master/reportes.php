<?php session_start();
if (isset($_SESSION['usuario'])){
	header('Location: vista/reporte_vista.php');
}else{
	header('Location: login.php');
}	
?>