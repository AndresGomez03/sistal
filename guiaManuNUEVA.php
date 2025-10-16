<?php 
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<?
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==4)
  {   
?>

<? 
include 'conexion.php';
include 'cabecera2.php';


?>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<!--[if IE 6]><style>#menu ul li.nivel1 {margin-bottom:-1px}</style><![endif]-->
<!--[if IE 7]><style>#menu ul li.nivel1 {margin-bottom:-2px}</style><![endif]-->

<!-- contenido javascript -->

<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>


<!-- fin contenido javascript -->

<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
          
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		
            }
                      
</style>




</head>
<body class="body">



<?
//parametroe que se reciben del menu (la opcion de negocio como vigilatesm, mujeres , etc)
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 

?>

<!-- tabla que divide la pantalla, para verla poner border="1" -->
<table border="0" width="100%"><tr>
<td valign="top" width="180px">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>

<li><a href='inicioE.php'><span>Resumen</span></a></li>
<li><a href='#'><span>Procesos</span></a>   	
       <ul>
         <li><a href='pdFaOk1d.php'><span>Envio a Cierre</span></a></li>
         <li><a href='guiaManu.php'><span>Ingreso Despacho</span></a></li>
         <li><a href='ingTE.php'><span>Datos Recepción</span></a></li>
		 <li><a href='#'><span>Ingreso Factura</span></a></li>
         <li><a href='arr'><span>Registro Composturas</span></a></li>
         <li><a href='#'><span>Despacho Composturas</span></a></li>
       </ul>
<li><a href='#'><span>Consultas</span></a>   	
       <ul>
         <li><a href='oc.php'><span>Orden de Corte</span></a></li>
         <li><a href='pdC1.php'><span>Detalle Despacho</span></a></li>
         <li><a href='pdFaARR.php.php'><span>Detalle Composturas</span></a></li>
         <li><a href='#'><span>Por Facturar</span></a></li>
         <li><a href='pdFaTN.php'><span>Total Funcionarios</span></a></li>
       </ul>
<li><a href='mPssProv.php'><span>Cambiar Contraseña</span></a></li>
<li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>



<!-- fin menu vertical desplegable --></td>
<td valign="top">

<div align="center">

<?

?>

<?
$sql4="Select * From negocio  where IDNegocio='".$emp."'  ";
$result4=mysql_query($sql4);
?>

<center>

<form>
 Segmento:
<select name="users" onChange="showUser(this.value)">
<option value="">Seleccionar Segmento:</option>
<?
while ($row4=mysql_fetch_array($result4))
{ 
  echo '<option value="'.$row4["ID"].'">'.$row4["Nombre"]; 

  }
?>
</select><br>
</form>


<div align="center">




<form action="guiaManu.php?emp=<? echo $emp; ?>" method="post">

<div id="txtHint">
<!-- <b>Seleccione Empresa a la que pertenece</b> -->
</div>

<br>

Cierre:

<select name="DespachoN">
        
   <?
   
	if($DespachoN == "1")
		{
		echo '<option selected="True" value="">Todos</option>';
		echo '<option value="1"  selected="True"  >1</option>';   				
		echo '<option  value="2">2</option>';
		}
		
		else if ($DespachoN == "2"){
		echo '<option  value="">Todos</option>';
		echo '<option value="1">1</option>';   				
		echo '<option  value="2"  selected="True" >2</option>';
		
		}else
		{
		echo '<option selected="True" value="">Todos</option>';
		echo '<option value="1">1</option>';   				
		echo '<option  value="2" >2</option>';

		}		
	?>
</select>


<br />
<br>

Buscar:
<input type="hidden" name="emp" size="22" maxlength="150" value="<? echo $emp;?>">
<input type="submit"  name="submit" value="Buscar">

</form>

<br />

<?
if(isset($_POST['submit']))
{

$emp =  $_POST["emp"];
$DespachoN =  $_POST["DespachoN"];
$sucu =  $_POST["sucu"];

//echo "sucu= ".$sucu." .sex= ".$sexo." .neg=".$emp."<br />";

//////************** consultas de tabla
$qry=mysql_query("SELECT * FROM prenda where IDNegocio='".$emp."'  order by ID ASC");
$t=mysql_num_rows($qry);

$Despacho = "";

if($DespachoN=="")
{
	$Despacho = "";
}else
{
	$Despacho=  " and DespachoN = '" . $DespachoN . "' ";
}

$suc = "";

if($sucu=="")
{
	$suc = "";
}else
{
	$suc =  " and IDSucursal = '" . $sucu . "' ";
}




$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."'  ".$Despacho." ".$suc." and DespachoN != '' AND DespachoN != '0' AND Guia = ''  order by Rut ASC ";
	$txt_criterio = "";
	if ($_GET["criterio"]!="")
	{
		$txt_criterio = $_GET["criterio"];
		$criterio = " where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."' and EstadoT='OK' ".$Despacho."   ".$suc." and DespachoN != '' AND DespachoN != '0' AND Guia = ''  and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
	
	}

$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );


$numeroRegistros=mysql_num_rows($res);
if($numeroRegistros<=0)
{
    
	echo "<div align='center'>";
    echo "<font face='verdana' size='-2'>No se encontraron resultados, busque nuevamente</font>";
    echo "</div>";
	
	
		
}else
{// si hay registros para la busqueda

echo "<hr noshade>";

    if(!isset($orden))
    {
       $orden="ID";
    }
    $tamPag=5000;
    if(!isset($_GET["pagina"]))
    {
       $pagina=1;
       $inicio=1;
       $final=$tamPag;
    }else{
       $pagina = $_GET["pagina"];
    }
    $limitInf=($pagina-1)*$tamPag;
    $numPags=ceil($numeroRegistros/$tamPag);
    if(!isset($pagina))
    {
       $pagina=1;
       $inicio=1;
       $final=$tamPag;
    }else
	  {
       $seccionActual=intval(($pagina-1)/$tamPag);
       $inicio=($seccionActual*$tamPag)+1;
       if($pagina<$numPags)
       {
          $final=$inicio+$tamPag-1;
       }else{
          $final=$numPags;
       }
       if ($final>$numPags){
          $final=$numPags;
       }
    }
//////////creacion de la consulta con limites
$sql="SELECT * FROM funcionarios ".$criterio." LIMIT ".$limitInf.",".$tamPag;

if(mysql_affected_rows())
{ 

	if($fil=mysql_fetch_array(mysql_query($sql)))
	{		
		$ndes=$fil['DespachoN'];
		$fdes=$fil['Despacho'];
	}
	
	$numd= $ndes+1;
 	//echo $fdes;
	$fdesa=cambiaNormal($fdes);	
}
else 
{

// echo $fdes;
 $fdesa=cambiaNormal($fdes);
$ndes='0';
$numd='1';
echo "<b></b>";
}

?>


<br />
<div align="center">
<table width="60%">
<tr>
<td align="center" width="20%">
</td>

<?
$sqlD="SELECT * FROM funcionarios WHERE Estado NOT LIKE  'RECHAZADO'
AND Estado NOT LIKE  'PENDIENTE'
AND IDNegocio =  '".$emp."'
AND EstadoT =  'OK'
AND DespachoN != ''
AND DespachoN != '0'
AND Guia = ''
ORDER BY Rut ASC 
LIMIT 0 , 1";

$resD=mysql_query($sqlD);

	if($filD=mysql_fetch_array(mysql_query($sqlD)))
	{		
		$ndes=$filD['DespachoN'];
				
		$fdes=$filD['Despacho'];
	}
	
	$fdesa=cambiaNormal($fdes);	

?>



<?
echo '<form action="guiaManu1.php?emp='.$emp.'" method="post" name="nombreform" id="nombreform" >';
?>


<td align="center" width="20%">N&uacute;mero de Gu&iacute;a
  <input type="text" name="numDoc" value="">
  
  <td align="center" width="20%">N&uacute;mero de Voucher
  <input type="text" name="numVou" value="">
  
  <td align="center" width="20%">Empresa Despacho
  <input type="text" name="EmpDes" value="">

</td>
<td align="center" width="20%">
<? 
echo '<input type="hidden" name="emp" value="'.$emp.'">';
?>

</td>
</tr>

</table>
<?
/*
echo '<a href="pdFaOk1de.php?emp=<? echo $emp; ?>&sexo='.$sexo.'&sucu='.$sucu.'" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>';
*/
?>
<br />
<center>
<table>
<td colspan="3">
<input name="submit" type="submit" value="Enviar Seleccionados"/>
</td>
</tr>
</table>
</center>

</div>

<table width="100%">
<td>
<a href="javascript:seleccionar_todo()">Marcar todos</a> |
<a href="javascript:deseleccionar_todo()">Desmarcar todos</a>
</td>
<td align="right">
<!--
<form action="pdFaOk1d.php" method="get">
Buscar Funcionaria:
<input type="text" name="criterio" size="22" maxlength="150">
<input type="submit" value="Buscar">
</form>
-->

</td>
</table>


<?
if(isset($txt_criterio))
{


}
//echo "</div>";


echo '<table align="center" bgcolor="#AAAAAA" border="0" cellpadding="0" cellspacing="0" width="90%">
';
echo "<tr><td>";

echo '<table align="center" border="0" cellpadding="4" cellspacing="1" width="100%">
		<tr bgcolor="#ccddee" class="small">' ;

echo "<th bgcolor='#CCCCCC' rowspan='2'>Enviar</th>";
echo "<th bgcolor='#CCCCCC' rowspan='2'><a class='ord' href='#'>Rut</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='#'>Nombre</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=".$emp."&pagina = ".$pagina."&orden=ApellidoP&criterio=".$txt_criterio."'>ApellidoP</a></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=$emp&pagina = ".$pagina."&orden=ApellidoM&criterio=".$txt_criterio."'>ApellidoM</a></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=$emp&pagina=
".$pagina."&orden=Sexo&criterio=".$txt_criterio."'>Base</a></th>";

echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=$emp&pagina = ".$pagina."&orden=Maternal&criterio=".$txt_criterio."'>Maternal</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=$emp&pagina = ".$pagina."&orden=Empresa&criterio=".$txt_criterio."'>Empresa</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=$emp&pagina = ".$pagina."&orden=DireccionLaboral&criterio=".$txt_criterio."'>DireccionLaboral</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=$emp&pagina = ".$pagina."&orden=Comuna&criterio=".$txt_criterio."'>Comuna</a></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=$emp&pagina = ".$pagina."&orden=Region&criterio=".$txt_criterio."'>Region</a></th>";


echo"<tr>";

$qryP=mysql_query("SELECT * FROM prenda where IDNegocio='".$emp."' order by ID ASC");

$model="";
$idmodel="";
$contM=0;



$pieces = explode(";", $model);
$idpieces = explode(";", $idmodel);
//echo $pieces[0]; // piece1
//echo $pieces[1]; // piece2


for($j=0 ; $j < $contM ; $j++)
{
//echo"<td>".$pieces[$j]."</td>";
echo "<th th bgcolor='#CCCCCC'>".$pieces[$j]."</th>";

}


echo"</tr>";

while ($row=mysql_fetch_array($res))
{

$i++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{

$sq8="SELECT * FROM negocio where ID = '".$row['IDNegocio']."' ";//total funcionarios 
$res8=mysql_query($sq8) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row8=mysql_fetch_array($res8))

{

echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FF9900';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";

echo "<td align='center'><input name='mas".$row['Rut']."'  id='op".$i."' type='checkbox' onclick='colorea(".$i.",".$i.")' value='".$row['Rut']."'></td> <td>".$row['Rut']."</td><td>".$row['Nombre']."</td><td>".$row['ApellidoP']."</td><td>".$row['ApellidoM']."</td><td>".$row['Sexo']."</td><td>".$row['Maternal']."</td><td>".$row8['RFantasia']."</td><td>".$row9['Direccion']."</td><td>".$row9['Comuna']."</td><td>".$row9['Region']."</td>";	



		for($i=0 ; $i < $contM ; $i++)
		{		
		
				
		$sq="SELECT * FROM tallaje where RutFun='".$row['Rut']."' and IDProducto = ".$idpieces[$i]." and TallaFinal IS NOT NULL order by IDProducto ASC ";
		$rs=mysql_query($sq) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
		set_time_limit(150); 
		
		if(mysql_affected_rows())
		{
			while ($row2=mysql_fetch_array($rs))
			{
			if($sexo=="")
			{
				//echo"<td>SI".$idpieces[$i]."</td>";
				$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'   order by ID ASC ";
			}else
			{
				$sql7="SELECT * FROM prenda where ID='".$row2['IDProducto']."'  and Genero = '" . $sexo . "'   order by ID ASC ";		
			}	
				
			$rs7=mysql_query($sql7) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );	
			
			
				
			}
		
		}
		else{
		//echo"<td></td>";		
		}
		
	    }//fin for 


		
	
	
}//while empresa
}//while sucursal

}//while funcionarios}
}/////////////
echo "</table>
	</td></tr></table>";

?>
</form>
  <br>
  <div align="center">
    <table border="0" cellspacing="0" cellpadding="0" align="center">
    <tr><td align="center" valign="top">
<?
    if($pagina>1)
    {
       echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina-1)."&orden=".$orden."&criterio=".$txt_criterio."' &emp=".$emp." >";
       echo "<font face='verdana' size='-2'>anterior</font>";
       echo "</a> ";
    }
    for($i=$inicio;$i<=$final;$i++)
    {
       if($i==$pagina)
       {
          echo "<font face='verdana' size='-2'><b>".$i."</b> </font>";
       }else{
          echo "<a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".$i."&orden=".$orden."&criterio=".$txt_criterio."' &emp=".$emp." >";
          echo "<font face='verdana' size='-2'>".$i."</font></a> ";
       }
    }
    if($pagina<$numPags)
   {
       echo " <a class='p' href='".$_SERVER["PHP_SELF"]."?pagina=".($pagina+1)."&orden=".$orden."&criterio=".$txt_criterio."' &emp=".$emp." >";
       echo "<font face='verdana' size='-2'>siguiente</font></a>";
   }
//////////fin de la paginacion
?>
    </td></tr>
    </table>
	</div>


<?

//echo "nd=".$_POST['numDoc']."<br />";
/*
$s = 0;
	if(empty($_POST['numDoc'] ))
	{
	echo '<h3> Debe ingresar numero de guia </h3>';
	}
	else
	{
		
		$sqlR="SELECT * FROM funcionarios WHERE Estado NOT LIKE  'RECHAZADO'
		AND Estado NOT LIKE  'PENDIENTE'
		AND IDNegocio =  '".$emp."'
		AND EstadoT =  'OK'
		AND DespachoN != ''
		AND DespachoN != '0'
		AND Guia = ''
		ORDER BY DespachoN DESC 
		";
		
		$resR=mysql_query($sqlR);
		
        while ($rowR=mysql_fetch_array($resR))
		{ 		
				 
				 if($_POST['mas'.$rowR['Rut'] ])
				 {
					$sqlUp = "Update funcionarios set  Guia = '".$_POST['numDoc']."'  Where Rut ='".$rowR['Rut']."' " ;
					//echo $sqlUp."<br />";
					mysql_query($sqlUp);		 
					if(mysql_affected_rows())
					{
					$s = $s + 1 ;
						
					}
										
				 }
		
		}//while fun
		if($s > 0)
		{
		echo '<h3 align="center" >  Completado  </h3> <br /><br /><br /><br />';
		?>
		<center>
		<a href='guiaManu.php<? echo "?emp=".$emp ; ?>'>Volver</a>
		</center>
		
		<br /><br /><br /><br /><br /><br /><br /><br /><br />
		<?
		
		}
			
	}
*/

} // is submit

//else
//{

?>


	
	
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