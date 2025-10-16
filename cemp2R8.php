<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==8 or $_SESSION["k_rol"]==5 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{
 include 'conexion.php';
 
include 'm9b.php';

 
 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
            .btnIngresa
            {
            background: url(/img/continuar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 30px;
	    width: 90px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
             
            
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:25px;
    		
            }
                      
</style>

</head>
<body class="body">

<?
if (isset($_SESSION['k_usuario'])) 
{
$rut = $_SESSION["k_rut"];
$fechahoy=strftime( "%Y-%m-%d", time() );
//echo "EMPRESA<BR>";/////////////////////////
$rt = $_POST['rut'];//echo "Rut Empresa: ".$rt."<br>";
//$idEmp= $_POST['idE'];//echo "ID EMpresa: ".$idEmp."<br>";
$idSuc= $_POST['sucu'];
$idNeg= $_POST['idNeg'];
	if ( empty($idSuc))
	{
	echo "<br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Debe Seleccionar Sucursal</font></center><br>"; 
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
	echo "<br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Ha ingresado la misma dirección Laboral</font></center><br>"; 
	}

	else 
	{//negocios distintos/////////////
		$sql8 = "select * from tallaje where RutFun = '".$rut."' ";
		$res8 = mysql_query($sql8);
		while ($fil8 = mysql_fetch_array($res8))
		{// echo $fil8['IDProducto']."<br>";
			$sql0= "select * from prenda where ID = '".$fil8['IDProducto']."' and Genero = '".$genero1."'  ";
			$res0 = mysql_query($sql0);
			while ($fil0 = mysql_fetch_array($res0))
			{
			//	echo $fil8['IDProducto']." -  ".$fil0['ID']."<br>";
				$sq9 = mysql_query("SELECT * FROM prenda where IDNegocio= '".$idNeg ."' and Tipo='".$fil0['Tipo']."' ");
				while ($fil9 = mysql_fetch_array($sq9))
				{	
				//	echo $fil9['Descripcion']." -ID- ".$fil9['ID']."<br>";
				$sqlv = "Update tallaje set IDProducto = '".$fil9['ID']."'  Where RutFun= '".$rut."' and IDProducto = '".$fil8['IDProducto']."' " ;
				mysql_query($sqlv);
				//	echo $sqlv."<br>";
				}//while prenda idNeg
			}//while prenda idproducto		
		}
//echo "id sucursal anterior".$idSuca."<br>";

/*
	$sqlSuc= "select negocio.ID as IDNegocio from sucursal inner join empresa on sucursal.IDEmpresa = empresa.ID
					   inner join negocio on negocio.ID = empresa.IDNegocio
			where  sucursal.Codigo= ".$idSuc."";
	$resSuc = mysql_query($sqlSuc);
	while ($filSuc = mysql_fetch_array($resSuc))
	{
		$idNeg  = $filSuc['IDNegocio'];
		//echo "IdNeg=".$idNeg."<br>";
	}
*/	

	$sql="Update funcionarios Set IDSucursal='".$idSuc."', EstadoE = '".$idSuca."' Where Rut='".$rut."'";
	mysql_query($sql);
		if(mysql_affected_rows())
		{  
		
		//echo "<br><br><br><h3><div align='center'> <BR>  La Direccion de despacho de los productos se ha actualizado, presione continuar para seguir con el proceso<br><br><a href = 'm9.php'>Continuar</a></div></h3>";
		
		echo "<br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>La dirección de despacho de los productos se ha actualizado</font></center><br>";
		
		} 
		else 
		{ 
			echo "<br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Ha ocurrido un problema, favor volver a intentar</font></center><br>";
		} 
/////////////////*****************************************	

	
	}// else negocios distintos/////////////////

}//while funcionaroa 
///////////////******************************************
////////////////	

	}////fin else para insertar 
}
?>
</body>
</html>

<br>
<br>
<br>
<br>

	
	<h2 align='center'><font face='BCH Beta Light' color='#003366' size='+2'><a href='cempR8.php'>Volver</a></font></center>


<?php 
echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>";
//include'pie.php';
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>