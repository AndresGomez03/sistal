<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Formulario Ingreso</title><script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rutF").mask("99999999-*");
	
})
</script>
</head><body>

<?php
include 'conexion.php';



$emp = $_POST['emp'];


$q = $_GET['content'];



$sqlf="SELECT * FROM funcionarios where ID='".$q."'  ";
$resultf = mysql_query($sqlf);
if($rowf = mysql_fetch_array($resultf))
{



	$sqlfi="SELECT * FROM funcionarios where ID='".$q."' and Guia ='0'";
	$resultfi = mysql_query($sqlfi);
	if($rowfi = mysql_fetch_array($resultfi))
	{
		echo "Ya se ingreso ticket <br />";	
	
	
	}else{

		$sqlti="SELECT * FROM ticket where RutFun='".$q."' ";
		$resultti = mysql_query($sqlti);
		if($rowti = mysql_fetch_array($resultti))
		{	
			echo "YA INGRESO ENTREGA<br />";
		
		}else
		{
			mysql_query("INSERT INTO ticket ( RutFun) VALUES ('".$q."')");	
		
	
	}
	}



$sql2="SELECT * FROM funcionarios where ID='".$q."'
	 
			 ";
//echo "<br>".$sql2."</br>";			 
$result2 = mysql_query($sql2);

$numeroRegistros=mysql_num_rows($result2);
if($numeroRegistros>0)
{

echo "<table border='0'>
<tr bgcolor='#CCCCCC'>
<th>Rut</th>
<th>Nombre</th>
<th>Observacion</th>
<th>Recepcion</th>
<th>Fecha Recepcion</th>
</tr>";

while($row2 = mysql_fetch_array($result2))
  {
  echo "<tr bgcolor='#EFEFEF'>";
  echo "<td>".$row2["Rut"]."</td>";
  echo "<td>"." ".$row2["Nombre"]."  ".$row2["ApellidoP"]."  ".$row2["ApellidoM"]."</td>"; 
  echo "<td>".$row2["Voucher"]."</td>"; 
  echo "<td>".$row2["Recepcion"]."</td>";
  echo "<td>".$row2["FechaRecep"]."</td>";
  echo "</tr>";


  }
echo "</table>";

}else{
echo '<h3>No existeEE</h3>';
}




}else
{

echo "No existe rut <br />";


}




?>
<br />
<br />

</body></html>
<br />
<br />

<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>