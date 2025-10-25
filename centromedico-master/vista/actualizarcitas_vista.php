<?php
$mensaje='';
try{
	$conexion = new PDO('mysql:host=localhost;dbname=centromedico','root','');
}catch(PDOException $e){
	echo "Error: ". $e->getMessage();
}
//SELECT PARA MEDICOS
$medicos = $conexion -> prepare("SELECT * FROM medicos");

$medicos ->execute();
$medicos = $medicos ->fetchAll();
if(!$medicos)
	$mensaje .= 'No hay medicos, por favor registre primero! <br />';
//SELECT PARA CONSULTORIOS
$consultorios = $conexion -> prepare("SELECT * FROM consultorios");

$consultorios ->execute();
$consultorios = $consultorios ->fetchAll();
if(!$consultorios)
	$mensaje .= 'No hay consultorios, por favor registre primero! <br />';
//SELECT PARA PACIENTES
$pacientes = $conexion -> prepare("SELECT * FROM pacientes");

$pacientes ->execute();
$pacientes = $pacientes ->fetchAll();
if(!$pacientes)
	$mensaje .= 'No hay pacientes, por favor registre primero! <br />';

?>
<?php include 'plantillas/header.php'; ?>
<section class="main">
	<div class="wrapp">
		<?php include 'plantillas/nav.php'; ?>
		<article>
			<div class="mensaje">
				<h2>CITAS</h2>
			</div>
			<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
				<h2>Editar Citas</h2>
				<label>Fecha:</label>
				<input type="date" name="citfecha" placeholder="Fecha:" required/>
				<label>Hora:</label>
				<input type="time" name="cithora" value="11:45" max="20:30" min="08:00" step="60" required>
			
					<input type="submit" name="enviar" value="Actualizar">
				</form>
				<?php  if(!empty($mensaje)): ?>
					<ul>
						<?php echo $mensaje; ?>
					</ul>
				<?php  endif; ?>
			</article>
		</section>
		
	</body>
	</html>
