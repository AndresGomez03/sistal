<?


include("conexion.php");  
include 'cabecera2.php';

?>

<html>
<head>

<style type="text/css">
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		
            }
			
	.Estilo1 {font-size: 14px}
.Estilo6 {font-family: "BCH Beta Bold"}

.Estilo7 {color: #233A6C}
                      
</style>

</head>
<body class="body">

<div align="right">
<table border="0" width="100%"  >  
<tr>
	<td></td>
	
</tr>
</table>
</div>


<?php 

//session_start(); 
// Este fichero recibe y procesa los datos del formulario de recuperacion de contraseña 
// en el que se escriben usuario y email 

// recogemos las variables enviadas por el formulario 
$email=$_POST['email']; 



mysql_connect($Ser,$Usu,$Pas)or die ('Ha fallado la Coneccion: '.mysql_error());
mysql_select_db($BD)or die ('Error o No existe la Base de Datos: '.mysql_error());


if(empty($email))
{

echo "<br><br><br><br>";
echo "<h3 align='center' >Debe ingresar E-mail</h3>";
echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>";
//header("Location:intranet.php"); 

}
else{



	// Consultamos si existe $nombreusuario + $emailusuario 
	$res=mysql_query("SELECT COUNT(*) FROM login WHERE  email='$email'"); 
	
	if (mysql_num_rows($res)==0) { 
	// Si no existe, datos incorrectos y fin del proceso y volvemos al formulario de recuperacion 
	
	echo "<h3 align='center' >El Email: ".$email." No Se encuentra registrado</h3>";
	header("Location:intranet.php"); 
	} 
	else { 
		// Si existe, buscamos en la bd 
		$res=mysql_query("SELECT * FROM login WHERE email='$email'"); 
		$row=mysql_fetch_assoc($res); 
		$claveusuario=$row['password']; 
		$nombreusuario=$row['usuario'];
		
		// enviamos el email de recuperacion 
		$headers = "MIME-Version: 1.0\r\n"; 
		$headers = "Content-type: text/html; charset=iso-8859-1\r\n"; 
		$headers .= 'From: <contacto@sistal.cl>' . "\r\n";
		mail($email, "Recuperacion de Contrasena o Usuario", "Su nombre de usuario es: $nombreusuario y su contrase&ntilde;a es: $claveusuario", $headers); 
		
		echo "<br><h1 align= 'center'  class='Estilo1 Estilo6 Estilo7' > Completado sus datos fueron enviados a: $email </h2><br><br><br><br><br><a href='intranet.php'><h1 align='center'  class='Estilo1 Estilo6 Estilo7'>Volver</h3></a><br><br><br><br>";
	} 

}




?> 



</body>

</html>

