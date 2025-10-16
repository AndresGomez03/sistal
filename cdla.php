<?php 
/*
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==6 or $_SESSION["k_rol"]==1)
{

*/
 include 'conexion.php';
//include 'cabeceraf.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head><body>
<?
/*
if (isset($_SESSION['k_usuario'])) 
{*/
//$rut = $_SESSION["k_rut"];

$rut = $_POST["rutfunci"];
$fechahoy=strftime( "%Y-%m-%d", time() );
//echo "EMPRESA<BR>";/////////////////////////
$rt = $_POST['rut'];//echo "Rut Empresa: ".$rt."<br>";
$idEmp= $_POST['idE'];//echo "ID EMpresa: ".$idEmp."<br>";
$idSuc= $_POST['sucu'];
$idNeg= $_POST['idNeg'];
	if (empty($idEmp) or empty($idSuc))
	{
	echo "<br><br><h3><div align='center'>Debe Seleccionar Empresa y Sucursal <br><br><a href = 'cdl.php'>Continuar</a></div></h3>"; 
	}
	else
	{////se puede insertar

/////////////************************************
$sqlp = "select * from funcionarios where Rut = '".$rut."' ";
$rp = mysql_query($sqlp);
while ($fl = mysql_fetch_array($rp))
{
//echo "IDNegocio funcionaria: ".$fl['IDNegocio']."<br>";
//echo "IDNegocio empresa seleccionada:".$idNeg."<br><br>";
$idSuca=$fl['IDSucursal'];

	if($fl['IDNegocio'] == $idNeg and $idSuca == $idSuc)
	{
	echo "<br><br><h3><div align='center'>Ha ingresado la misma Direccion Laboral <br><br><a href = 'frm.php'>Continuar</a></div></h3>"; 
	}
	else 
	{//negocios distintos/////////////
		$sql8 = "select * from tallaje where RutFun = '".$rut."' ";
		$res8 = mysql_query($sql8);
		while ($fil8 = mysql_fetch_array($res8))
		{// echo $fil8['IDProducto']."<br>";
			$sql0= "select * from prenda where ID = '".$fil8['IDProducto']."' ";
			$res0 = mysql_query($sql0);
			while ($fil0 = mysql_fetch_array($res0))
			{
			//	echo $fil8['IDProducto']." -  ".$fil0['ID']."<br>";
				$sq9 = mysql_query("SELECT * FROM prenda where IDNegocio= '".$idNeg ."' and Tipo='".$fil0['Tipo']."' ");
				while ($fil9 = mysql_fetch_array($sq9))
				{	
				//	echo $fil9['Descripcion']." -ID- ".$fil9['ID']."<br>";
				$sqlv = "Update tallaje set IDProducto = '".$fil9['ID']."'  Where RutFun= '".$rut."' and IDProducto = '".$fil8['IDProducto']."' " ;
			//	mysql_query($sqlv);

	//				echo $sqlv."<br>";
				}//while prenda idNeg
			}//while prenda idproducto		
	 	}//while tallaje
		
//echo "id sucursal anterior".$idSuca."<br>";;
	$sql="Update funcionarios Set IDSucursal='$idSuc', IDNegocio='$idNeg', EstadoE = '".$idSuca."' Where Rut='".$rut."'";
	mysql_query($sql);
//	echo $sql."<br>";

		if(mysql_affected_rows())
		{  echo "<br><br><br><h3><div align='center'>COMPLETADO<BR>  La Direccion de despacho de los productos ha cambiado<br><br></div></h3>";} 
		else { 	echo "No se pudo"; 	} 
/////////////////*****************************************	
		
	}// else negocios distintos/////////////////

}//while funcionaroa 
///////////////******************************************
////////////////	


	}////fin else para insertar 
//}
?>
</body>
</html>

<?php 
echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>";
include'pie.php';

/*
}
else
{session_destroy();
 header("Location: intranet.php");}
}
*/

?>