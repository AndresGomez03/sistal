<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head><body>

<?php
//$fechahoy=strftime( "%d-%m-%Y", time() );
//echo $fechahoy;
//echo "<br>";
$fechahoy=strftime( "%Y-%m-%d", time() );
//echo $fechahoy2;

include 'conexion.php';

$sql=mysql_query("select * from funcionarios where Despacho='2011-03-14'");
$tot=mysql_num_rows($sql);
echo $tot."<br>";
while($row=mysql_fetch_array($sql))
{


	$sqll="UPDATE login SET rol = '3' WHERE Rut = '".$row['Rut']."' ";
mysql_query($sqll);
	set_time_limit(150); 
//echo $sqll."<br>";
//	}//while funcionarios 2
	
}//while funcionarios 1



?>

</body></html>