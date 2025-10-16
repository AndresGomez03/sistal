<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==4)
{
 
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=Encuesta.xls");
header("Pragma: no-cache");
header("Expires: 0");
   ?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />


</head><body>

<?
include 'conexion.php';
$idNegocio = $_GET['emp'];
$emp = $_GET["emp"];

?>

<br />

<?

echo '<table align="center" border="1" cellpadding="0" cellspacing="0" width="90%">';
echo "<th bgcolor='#CCCCCC' ><a class='ord'>Rut</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Nombre</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Email</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Segmento</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Recibiste tu uniforme en el plazo señalado??</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >La talla del uniforme recibido, es la misma que tienes ingresada en el portal?</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Como evaluas las prendas entregadas en relacion a las costuras, el pegado de botones, durabilidad de los forros, peeling, etc.?</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Consideras que las telas de las prendas del uniforme tienen la calidad necesaria para ser utilizadas durante toda la temporada?</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Las prendas de tu uniforme te permiten sentir comodidad al utilizarlo?</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >El portal me permite ingresar mis tallas de manera facil y rapida?</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Tus dudas o consultas, fueron respondidas dentro de las 48 horas establecidas?</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Como evaluas tu experiencia con el beneficio del uniforme?</a></th>";
echo "<th bgcolor='#CCCCCC'><a class='ord' >Si deseas realizar alguna sugerencia y/o comentario, favor ingresalo aqui </a></th>";


echo"</tr>";


$sqlarrr="SELECT * FROM encuesta  order by RutFun";
$resarrr=mysql_query($sqlarrr);
 while ( $filar = mysql_fetch_array($resarrr))
  {


 
$sql="SELECT * FROM funcionarios WHERE Rut = '".$filar['RutFun']."' ";
$res=mysql_query($sql);


while ($row=mysql_fetch_array($res))
{
$i++;

$sq9="SELECT IDEmpresa, Direccion , Comuna, Region FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{


$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))
{

echo "<tr>";


echo "<td>".$row['Rut']."</td>";
echo "<td>".$row['Nombre']."</td>";
echo "<td>".$row['Email']."</td>";
echo "<td>".$row8['Nombre']."</td>";
echo "<td>".$filar['respuesta1']."</td>";
echo "<td>".$filar['respuesta2']."</td>";
echo "<td>".$filar['respuesta3']."</td>";
echo "<td>".$filar['respuesta4']."</td>";
echo "<td>".$filar['respuesta5']."</td>";
echo "<td>".$filar['respuesta7']."</td>";
echo "<td>".$filar['respuesta8']."</td>";
echo "<td>".$filar['respuesta9']."</td>";
echo "<td>".$filar['respuesta6']."</td>";





}//while empresa
}//while sucursal
}
}


////////////
echo "</table>	</td></tr></table>";

?>
</form>
  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">

    </td></tr>
    </table>
	</div>
</body>
</html>
<br />
<br />


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>