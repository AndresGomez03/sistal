<html>

<?php

include ('conexion.php');

//$IdLogin = $_POST['txtId'];
$rol1 = $_POST['listRol'];
$rol = strtoupper($rol1);

$rut1 = $_POST['rut'];
$rut = strtoupper($rut1);

$usuario = $_POST['txtUsuario'];
//$usuario= strtoupper($usuario1);

$password = $_POST['txtPass'];
//$password= strtoupper($password1);

$email1 = $_POST['txtEmail'];
$email = strtoupper($email1);

$nombres1 = $_POST['txtNombres'];
$nombres = strtoupper($nombres1);

$apellidoP1 = $_POST['txtApellidoP'];
$apellidoP = strtoupper($apellidoP1);

$apellidoM1 = $_POST['txtApellidoM'];
$apellidoM = strtoupper($apellidoP1);

$cargo1 = $_POST['cargo'];
$cargo = strtoupper($cargo1);

if (empty($rut1) or empty($rol1) or empty($usuario) or empty($password) )
{
echo "Debe ingresar todos los datos";
}

else{

// Inserto los datos en la tabla
$sql  =  sprintf(
   				  "INSERT INTO login ( rol, usuario, password, email, nombres, ApellidoP,Rut, ApellidoM, Cargo ) VALUES ('%s','%s', '%s','%s','%s','%s','%s','%s','%s')", 
            	 mysql_real_escape_string($rol), mysql_real_escape_string($usuario), mysql_real_escape_string($password), mysql_real_escape_string($email), mysql_real_escape_string($nombres), mysql_real_escape_string($apellidoP), mysql_real_escape_string($rut), mysql_real_escape_string($apellidoM), mysql_real_escape_string($cargo)
				);

			$res=mysql_db_query($BD,$sql,$Con);
	
			if(mysql_affected_rows()){
						
				echo "<br><br><br><center><h1>COMPLETADO</h1></center>";
		
				} else {
		
				echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";
		
			} /* Cierre del else */
}	
?>

<br>
<br>
  
<table align="center">
<td><a href='ingresar_funcionario.php'><b>Ingresar Otro Usuario</b></a></td>
</table>
</html>