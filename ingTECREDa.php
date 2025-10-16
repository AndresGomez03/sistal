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

//$q=$_GET["q"]; //



if(isset($_GET['content']))
$q = $_GET['content'];



$sqlf="SELECT * FROM funcionarios where Region='".$q."' ";
$resultf = mysql_query($sqlf);
if($rowf = mysql_fetch_array($resultf))
{



	$sqlfi="SELECT * FROM funcionarios where Region='".$q."' and Estado = 'ENTREGADO' ";
	$resultfi = mysql_query($sqlfi);
	if($rowfi = mysql_fetch_array($resultfi))
	{
		echo "Ya se ingreso ticket <br />";	
	
	
	}else{

		$sqlti="SELECT * FROM ticket where RutFun='".$q."' ";
		$resultti = mysql_query($sqlti);
		if($rowti = mysql_fetch_array($resultti))
		{	
			echo "Ya ingreso ticket <br />";
		
		}else
		{
			mysql_query("INSERT INTO ticket ( RutFun) VALUES ('".$q."')");	
		
		}
	}


}else
{

echo "No existe credencial <br />";


}


$sql2="SELECT funcionarios.Rut as RutFun, funcionarios.Nombre as Nombre, funcionarios.ApellidoP as ApellidoP , funcionarios.ApellidoM as ApellidoM, sucursal.Nombre as NomSucursal , sucursal.Region as region, sucursal.Comuna as comuna , sucursal.Direccion as dir , empresa.RSocial as RSocial
 FROM ticket join funcionarios on ticket.RutFun = funcionarios.Region
             join sucursal on sucursal.Codigo = funcionarios.IDSucursal
			 join empresa on sucursal.IDEmpresa = empresa.ID
	 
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
<th>Empresa</th>
<th>Sucursal</th>
</tr>";

while($row2 = mysql_fetch_array($result2))
  {
  echo "<tr bgcolor='#EFEFEF'>";
  echo "<td>".$row2["RutFun"]."</td>";
  echo "<td>"." ".$row2["Nombre"]."  ".$row2["ApellidoP"]."  ".$row2["ApellidoM"]."</td>"; 
  echo "<td>".$row2["RSocial"]."</td>";
  echo "<td>".$row2["region"]." - ".$row2["comuna"]." - ".$row2["dir"]."</td>"; 
  echo "</tr>";


  }
echo "</table>";

}else{
echo '<h3>No existe</h3>';
}


/*
$sql  =  sprintf("INSERT INTO ticket ( RutFun) VALUES ('%s')", mysql_real_escape_string($q));

$res=mysql_db_query($BD,$sql,$Con);

if(mysql_affected_rows()){						
	echo "<br><br><br><center><h1>COMPLETADO</h1></center>";		
}
else {		
	echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";		
} 

$sql2="SELECT * FROM ticket ";
$result2 = mysql_query($sql2);

echo "<table border='0'>
<tr bgcolor='#CCCCCC'>
<th>ID</th>
<th>RutFun</th>
</tr>";

while($row2 = mysql_fetch_array($result2))
  {
  echo "<tr bgcolor='#EFEFEF'>";
  echo "<td>".$row2["ID"]."</td>";
  echo "<td>".$row2["RutFun"]."</td>"; 
  echo "</tr>";

  
  echo " <input name='rfan' type='hidden' value= ".$row2["RFantasia"].">";
  echo " <input name='rut' type='hidden' value= ".$row2["Rut"].">";
  echo " <input name='giro' type='hidden' value= ".$row2["Giro"].">";
  

  }
echo "</table>";
*/

/*
$sql2="SELECT * FROM empresa WHERE ID = '".$q."' ";
$result2 = mysql_query($sql2);

echo "<table border='0'>
<tr bgcolor='#CCCCCC'>
<th>Rut Empresa</th>
<th>Razon Fantasia</th>
<th>Razon Social</th>
</tr>";

while($row2 = mysql_fetch_array($result2))
  {
  echo "<tr bgcolor='#EFEFEF'>";
  echo "<td>".$row2["Rut"]."</td>";
  echo "<td>".$row2["RFantasia"]."</td>";
 // echo "<td> ".$row2["Giro"]."</td>";
  echo "<td>".$row2["Direccion"]."</td>";
 // echo "<td>".$row2["RSocial"]."</td>";
//  echo "<td>".$row2["ID"]."</td>";
  echo "</tr>";

  echo " <input name='rfan' type='hidden' value= ".$row2["RFantasia"].">";
  echo " <input name='rut' type='hidden' value= ".$row2["Rut"].">";
  echo " <input name='giro' type='hidden' value= ".$row2["Giro"].">";
  echo " <input name='dire' type='hidden' value= ".$row2["Direccion"].">";
  echo " <input name='rsoc' type='hidden' value= ".$row2["RSocial"].">";
  echo " <input name='idE' type='hidden' value= ".$row2["ID"].">";
  echo " <input name='idNeg' type='hidden' value= ".$row2["IDNegocio"].">";

  }
echo "</table>";

*/

/*
$sql="SELECT * FROM sucursal WHERE IDEmpresa = '".$q."'  ORDER BY Region, Comuna, Direccion";
$result = mysql_query($sql);
//echo "<br><h2>2- Seleccione Direccion Laboral:</h2><br>";

echo '<select name="sucu" >';
echo "<option value=''>Seleccionar</option>";
while($row = mysql_fetch_array($result))
  {
// echo "<option value = '".$row['Codigo']."' >" .$row['Direccion']." , ". $row['Comuna'];  }
 
  echo "<option value = '".$row['Codigo']."' >".$row['Region']." , " .$row['Comuna']." , ". $row['Direccion'];  }
 
 
echo "</select>";  
*/


?>
<br />
<br />

</body></html>
<?
mysql_close($Con);
?> 