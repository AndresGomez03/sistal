<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==5 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4 )
{


include 'conexion.php';
include 'm8.php';

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>



<link href="css/tblAm.css" rel="stylesheet" type="text/css"   />



</head>
<body>
<center>

<td width="800"><img src="img/medidas.jpg" width="800" height="500"></td> 


</center>
</body>
</html>

<?php 
echo "<br><br><br><br><br><br><br><br>";
//	include'pie.php';


}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>