<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1)
{
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head><body>

<?php

include 'conexion.php';
$fechahoy=strftime( "%Y-%m-%d", time() );

$sql=mysql_query("SELECT * FROM arreglo where FechaCorte='0000-00-00' group by IDProducto , RutFun , ID order by IDProducto , RutFun , ID");
while($row=mysql_fetch_array($sql))
{

$idf=$_POST['id'.$row['ID']];
$rutf=$_POST['mas'.$row['RutFun']];
$idprod=$_POST['idp'.$row['IDProducto']];

	if (!empty($rutf) and !empty($idprod))
	{
	$sql2="Update arreglo  Set FechaCorte ='".$fechahoy."' Where ID ='".$idf."' ";
	mysql_query($sql2);
	set_time_limit(360); 

//echo $sql2."<br>";   ////Eliminar esta linea

	}
}


print("<script>window.location.replace('arrOk.php ');</script>"); 



?>

</body></html>
<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>