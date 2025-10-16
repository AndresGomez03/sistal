<?php 

 include 'conexion.php';
  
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
<br>
<br>

<?

$rut = $_POST["rutF"];
$rt = $_POST['rutF'];

$fechahoy=strftime( "%Y-%m-%d", time() );
//echo "EMPRESA<BR>";/////////////////////////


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

//echo "Aq:".$sqlp;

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
					//echo $sqlv."<br>";
				}//while prenda idNeg
			}//while prenda idproducto		
		}

	

	$sql="Update funcionarios Set IDSucursal='".$idSuc."', EstadoE = '".$idSuca."' Where Rut='".$rut."'";
	mysql_query($sql);
		if(mysql_affected_rows())
		{  echo "<br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>La direcci&oacute;n de despacho de los productos se ha cambiado con &eacute;xito, recuerde actualizar la p&aacute:gina anterior para visualizar los cambios,</font></center><br>";
		
		} 
		else 
		{ 	echo "<br><br><center><font face='BCH Beta Light' color='#003366' size='+2'>Ha ocurrido un problema, favor volver a intentar</font></center><br>"; 	} 
/////////////////*****************************************	

	
	}// else negocios distintos/////////////////

}//while funcionaroa 
///////////////******************************************
////////////////	

	}////fin else para insertar 

?>
</body>
</html>

<br>
<br>
<br>
<br>
	

<?php 
echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>";

?>