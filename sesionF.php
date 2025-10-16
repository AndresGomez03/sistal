<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==3)
{
 include 'conexion.php';
?>
<html>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<head>
<!--<link href="css/tablaCab.css" rel="stylesheet" type="text/css"   />-->
<title>Area Usuario</title>
</head>
<body>
<a href="cerrar_sesion.php" class="Estilo5">Cerrar Sesión</a><br>


	<?php 
	if (isset($_SESSION['k_usuario'])) 
	{
			$rut = $_SESSION["k_rut"];
				echo "Tabla Login<br><br>";
			    echo '<b>Nombre Usuario:'.$_SESSION["k_usuario"].'</b><br>';
				echo '<b>Password:'.$_SESSION["k_password"].'</b><br>';
				echo '<b>Nombre:'.$_SESSION["k_nombres"].'</b><br>';
				echo '<b>ApellidoP:'.$_SESSION["k_apellidoP"].'</b><br>';
				echo '<b>ApellidoM:'.$_SESSION["k_apellidoM"].'</b><br>';
				echo '<b>Rut:'.$_SESSION["k_rut"] .'</b><br>';
				echo '<b>Cargo:'.$_SESSION["k_cargo"].'</b><br>';
				echo '<b>ID:'.$_SESSION["k_id"].'</b><br>';
				echo '<b>Email:'.$_SESSION["k_email"].'</b><br>';
				echo '<b>Rol:'.$_SESSION["k_rol"].'</b><br>';
	   
	$sql = mysql_query("SELECT * FROM funcionarios WHERE Rut = '$rut'");
	while ($fila = mysql_fetch_array($sql))
	{
	echo "<br><br><br>Tabla Funcionaria:<br><br>";
	echo "ID:". $fila['ID']."<br>";
	$idsuc = $fila['IDSucursal'];
	echo "IDSucursal:".$fila['IDSucursal']."<br>";
	echo "Rut:".$fila['Rut']."<br>";
	echo "Nombre:".$fila['Nombre']."<br>";
	echo "ApellidoP:".$fila['ApellidoP']."<br>";
	echo "ApellidoM:".$fila['ApellidoM']."<br>";
	echo "Sexo:".$fila['Sexo']."<br>";
	echo "Cargo:".$fila['Cargo']."<br>";
	echo "Email:".$fila['Email']."<br>";
	echo "Telefono:".$fila['Telefono']."<br>";
	echo "Celular:".$fila['Celular']."<br>";
	echo "TallaPromedio:".$fila['TallaPromedio']."<br>";
	echo "DireccionDespacho:".$fila['DireccionDespacho']."<br>";
	echo "Altura:".$fila['Altura']."<br>";
	echo "Busto:".$fila['Busto']."<br>";
	echo "Cadera:".$fila['Cadera']."<br>";
	echo "Manga:".$fila['Manga']."<br>";
				
	
		$sql2 = mysql_query("SELECT * FROM sucursal WHERE Codigo = '$idsuc'");
		while ($fila2 = mysql_fetch_array($sql2))
		{
		echo "<br><br><br>Tabla Sucursal:<br><br>";
		echo "ID:". $fila2['ID']."<br>";
		echo "Codigo:". $fila2['Codigo']."<br>";
		echo "IDEmpresa:".$fila2['IDEmpresa']."<br>";
		$idemp = $fila2['IDEmpresa'];
		echo "Nombre:".$fila2['Nombre']."<br>";
		echo "Comuna:".$fila2['Comuna']."<br>";
		echo "Region:".$fila2['Region']."<br>";
		echo "Direccion:".$fila2['Direccion']."<br>";
		echo "Telefono:".$fila2['Telefono']."<br>";
		echo "Email:".$fila2['Email']."<br>";
		echo "Encargado:".$fila2['Encargado']."<br>";

			$sql3 = mysql_query("SELECT * FROM empresa WHERE ID = '$idemp'");
			while ($fila3 = mysql_fetch_array($sql3))
			{
			echo "<br><br><br>Tabla Empresa:<br><br>";
			echo "ID:". $fila3['ID']."<br>";
			echo "Rut:".$fila2['Rut']."<br>";
			echo "RSocial:".$fila3['RSocial']."<br>";
			echo "RFantasia:".$fila3['RFantasia']."<br>";
			echo "Nombre:".$fila3['Nombre']."<br>";
			echo "Giro:".$fila3['Giro']."<br>";
			echo "Direccion:".$fila3['Direccion']."<br>";
			echo "Telefono:".$fila3['Telefono']."<br>";
			echo "Email:".$fila3['EmailFactE']."<br>";
			echo "Encargado:".$fila3['Encargado']."<br>";
			echo "NumeroOC:".$fila3['NumeroOC']."<br>";
			echo "FechaOC:".$fila3['FechaOC']."<br>";			
			}//Fin while  Tabla Empresa

		}//Fin while  Tabla Sucursal
	
	}//Fin while  Tabla funcionarios
	
	}	
	?>
 </body>
</html>

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>
