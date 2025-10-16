<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==2)
{
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head>
<body>
<?
include 'conexion.php';

$sql="select * from funcionarios where EstadoE != '' and Estado != 'RECHAZADO' and IDSucursal != EstadoE ";
$res= mysql_query($sql);
while($row= mysql_fetch_array($res))
{
//echo $row['ID']."<br>";
$acP = $_POST['rut'.$row['Rut']];
//echo $acP."<br>";

$sql2="select * from funcionarios where Rut = '".$acP."' ";
$res2= mysql_query($sql2);
while($row2= mysql_fetch_array($res2))
{
//echo "Rut:".$acP."<br>";
//echo "IDSucursal:".$row2['IDSucursal']."<br>";
//echo "EstadoE:".$row2['EstadoE']."<br>";


$sql3="Update funcionarios Set EstadoE = '".$row2['IDSucursal']."'  where Rut = '".$acP."' ";
mysql_query($sql3);
/*
if(mysql_affected_rows())
{  echo "<br><br><br><h1><div align='center'>Actualizado</div></h1>";} 
else { 	echo "No se pudo"; 	} 
*/
print("<script>window.location.replace('funCE.php ');</script>");


}
}

//echo $sql3."<br>";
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

