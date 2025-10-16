<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />
<title>SISTAL</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut8").mask("99999999-*");
	
})
</script>
<script type="text/javascript">
function showUser(str)
{
if (str=="")
  {
  document.getElementById("txtHint").innerHTML="";
  return;
  }
if (window.XMLHttpRequest)
  {// code for IE7+, Firefox, Chrome, Opera, Safari
  xmlhttp=new XMLHttpRequest();
  }

else
  {// code for IE6, IE5
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }

xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {
    document.getElementById("txtHint").innerHTML=xmlhttp.responseText;
    }
  }
xmlhttp.open("GET","pdSuc.php?q="+str,true);
xmlhttp.send();
}
</script>

<script type="text/javascript">
function seleccionar_todo(){
   for (i=0;i<document.nombreform.elements.length;i++)
      if(document.nombreform.elements[i].type == "checkbox")
         document.nombreform.elements[i].checked=1
} 


function deseleccionar_todo(){
   for (i=0;i<document.nombreform.elements.length;i++)
      if(document.nombreform.elements[i].type == "checkbox")
         document.nombreform.elements[i].checked=0
} 
</script>

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform.submit();
        });
    });
</script>

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform2.submit();
        });
    });
</script>

<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
          
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    		overflow-x: hidden;
 	    position:relative;	
            }
                      
</style>
</head>
<body class="body">
<?

include 'conexion.php';
include 'cambia_fecha.php';
include 'cabecera2.php';

?>


<!-- tabla que divide la pantalla, para verla poner border="1" -->
<table border="0" width="100%"><tr>
<td valign="top" width="237">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>

<li><a href='pdC1.php'><span>Cortes Disponibles</span></a></li>
<li><a href='pdFaINDProv.php'><span>Funcionarios</span></a>
 <ul>
	   <li><a href='pdFaINDProv.php'><span>Busqueda</span></a></li>
	   <li><a href='IngMan.php'><span>Ingreso de Tallas</span></a></li>
         <li><a href='arr.php'><span>Registro de Cambios</span></a></li>
         </ul>

<li><a href='#'><span>Procesos</span></a>   	
       <ul>
	     <li><a href='guiaManu.php'><span>Despacho Uniformes</span></a></li>
		 <li><a href='devolucionSet.php'><span>Devoluci&oacute;n Uniforme</span></a></li>
   <?php /*?>      <li><a href='ingTE.php'><span>Datos Recepci&oacute;n</span></a></li><?php */?>
		 <li><a href='ingTF.php'><span>Ingreso Factura</span></a></li>
         <li><a href='guiaManuC.php'><span>Despacho Composturas</span></a></li>
		 <?php /*?><li><a href='ingTEC.php'><span>Datos Recepción Composturas</span></a></li><?php */?>
       </ul>
<li><a href='#'><span>Consultas</span></a>   	
       <ul>
	  	 <li><a href='oc.php'><span>Curva de Tallas</span></a></li>
         <li><a href='pdC1.php'><span>Detalle Despacho</span></a></li>
		 <li><a href='pdSuc.php'><span>Funcionarios por Sucursal</span></a></li>
		 <li><a href='pdFaDE.php'><span>Uniformes Despachados</span></a></li>
		 <li><a href='pdFaEN.php'><span>Uniformes Entregados</span></a></li>
         <li><a href='pdFaRF.php'><span>Uniformes Facturados</span></a></li>
         <li><a href='pdFaARRProv.php'><span>Cambios por Funcionario</span></a></li>
		 <li><a href='pdFaARR.php'><span>Cambios por Prenda</span></a></li>
        </ul>
<li><a href='mPssProv.php'><span>Cambiar Contrase&ntilde;a</span></a></li>
<li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>



<!-- fin menu vertical desplegable --></td>
<td width="1053" valign="top">

<div align="left">


<font face="Calibri" color="#003366"></font><div align="left">
  
  <h3><font color="#003366" face="Calibri">DETALLE FUNCIONARIOS POR SUCURSAL</font></h3>
</div><br />
<?


if(!empty($_POST["comu"]))
{
	$comuna = $_POST["comu"];
}
else if(!empty($_GET["comu"]))
{
	$comuna = $_GET["comu"];
}

$emp =  $_SESSION["k_idnegocio"];
//echo "emp=".$emp ."<br>";
$sexo =  $_POST["sexo"];
$sucu =  $_POST["sucu"];

$fechahoy=strftime( "%Y-%m-%d", time() );


$sql4="Select * From negocio where ID='".$emp."'";
$result4=mysql_query($sql4);
//echo $sql4;
while ($row4=mysql_fetch_array($result4))
  { 
	echo '<h3><font face="Calibri" color="#003366">'.$row4["Nombre"].'</font></h3>';
	$segmento = $row4["Nombre"];
  }

?>
  <br /> 
  <br />
</div>

<center>

<!--
<form>
 Empresa:
<select name="users" onChange="showUser(this.value)">
<option value="">Seleccionar Empresa:</option>
<?

?>
</select><br>
</form>
-->


<form action="pdSuc.php?emp=<? echo $emp;?>&comu=<? echo $comuna;?>" name="frmC" id="frmC" method="post">
<?
$sqlc="SELECT distinct Comuna  FROM sucursal  ORDER BY Comuna";
$resultc = mysql_query($sqlc);
?>
<div align='left'  >


	<?
	echo "<font face='Calibri' size='+1' color='#003366'>Comuna:</font>";
	
	echo '<select name="comu" onchange="this.form.submit()">';
	echo "<option value=''>Seleccionar comuna</option>";
	while($rowc = mysql_fetch_array($resultc))
	{		  
	  if($comuna==$rowc['Comuna']){
		echo "<option selected='true' value = '".$rowc['Comuna']."' >". $rowc['Comuna']."" ;	  
	  }else
	  {
		echo "<option value = '".$rowc['Comuna']."' >". $rowc['Comuna']."";	  
	  }
	}	 
	echo "</select>";  
	?>

</form>


<form action="pdSuc.php?emp=<? echo $emp; ?>&sexo=<? echo $sexo; ?>&comu=<? echo $comuna;?>" method="post">

  <div align="left">
  <!--
<div id="txtHint">

</div>
-->
    
    
  <?

  if(!empty($comuna))
{
	$com = "and Comuna = '".$comuna."' ";
}
  
$sql="SELECT * FROM sucursal   where 1=1 ".$com."  ORDER BY Comuna  , Direccion, Region";
$result = mysql_query($sql);

echo "<font face='Calibri' size='+1' color='#003366'>Sucursal:</font>";
?>
  <select name="sucu"  >
    <?
echo "<option value=''><font face='Calibri' size='+1' color='#003366'>Seleccionar</font></option>";
while($row = mysql_fetch_array($result))
{
	if($sucu==$row['Codigo'] )
	{
		  echo "<option selected='true' value = '".$row['Codigo']."' >". $row['Comuna'].", " .$row['Direccion']." , ".$row['Region'] ;
	}else
	{
		  echo "<option value = '".$row['Codigo']."' >". $row['Comuna'].", " .$row['Direccion']." , ".$row['Region'] ;
	}
  
}
 
 
echo "</select>";  
?>
    
    
    
    <br />	  
    <br />
    	  

<?php /*?><font face="Calibri">G&eacute;nero:</font>

    <select name="sexo">
    
    <?
   
	if($sexo == "DAMA")
		{
		echo '<option selected="True" value="">Todos</option>';
		echo '<option value="DAMA"  selected="True"  >DAMA</option>';   				
		echo '<option  value="VARON">VARON</option>';
		}
		
		else if ($sexo == "VARON"){
		echo '<option  value="">Todos</option>';
		echo '<option value="DAMA">DAMA</option>';   				
		echo '<option  value="VARON"  selected="True" >VARON</option>';
		
		}else
		{
		echo '<option selected="True" value="">Todos</option>';
		echo '<option value="DAMA">DAMA</option>';   				
		echo '<option  value="VARON" >VARON</option>';

		}		
	?><?php */?>
  </select>
    
<font face="Calibri" size="+1" color="#003366"></font>
  <input type="hidden" name="emp" size="22" maxlength="150" value="<? echo $emp;?>">
  <input type="submit"  name="submit" value="Buscar">
    
  </div>
</form>

<?
if(isset($_POST['submit']))
{


$sexo =  $_POST["sexo"];
$sucu =  $_POST["sucu"];

//echo "sucu= ".$sucu." .sex= ".$sexo." .neg=".$emp."<br />";

//////************** consultas de tabla
$qry=mysql_query("SELECT * FROM prenda where IDNegocio='".$emp."'  order by ID ASC");
$t=mysql_num_rows($qry);

$sex = "";

if($sexo=="")
{
	$sex = "";
}else
{
	$sex =  " and Sexo = '" . $sexo . "' ";
}

$suc = "";

if($sucu=="")
{
	$suc = "";
}else
{
	$suc =  " and IDSucursal = '" . $sucu . "' ";
}

$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."'  ".$sex." ".$suc."  order by Rut ASC ";
	$txt_criterio = "";
	if ($_GET["criterio"]!="")
	{
		$txt_criterio = $_GET["criterio"];
		$criterio = " where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."' and EstadoT='OK' ".$sex."   ".$suc."  and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
	
	}

$sql="SELECT * FROM funcionarios ".$criterio;
$res=mysql_query($sql) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );


//echo $sql;

$numeroRegistros=mysql_num_rows($res);

if($numeroRegistros<=0)
{
    
	echo "<div align='left'>";
    echo "<font face='calibri' color='#003366' size='+1'>No se encontraron resultados, busque nuevamente</font>";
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
</center>
<div align="left">
<table width="60%">
<tr>

<?
$sqlD="SELECT * FROM funcionarios WHERE Estado NOT LIKE  'RECHAZADO'
AND Estado NOT LIKE  'PENDIENTE'
AND IDNegocio =  '".$emp."'
AND EstadoT =  'OK'
AND DespachoN != ''
AND DespachoN != '0'
AND Guia != '0'
AND Recepcion != ''
AND Factura = ''
ORDER BY DespachoN DESC 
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
echo '<form action="ingTFa.php?emp='.$emp.'" method="post" name="nombreform" id="nombreform" >';
?>



<td align="center" width="20%">
<? 
echo '<input type="hidden" name="emp" value="'.$emp.'">';
?></td>
</tr>
</table>
<?



?>
<br />
<left>
<table>


</table>
</left>

</div>

<table width="100%">

</table>


<?
if(isset($txt_criterio))
{


}
//echo "</div>";


echo '<table align="left" bgcolor="#FFFFFF" border="0" cellpadding="0" cellspacing="0" width="90%">';
echo "<tr><td>";
echo '<table align="left" border="1" cellpadding="0" cellspacing="0" width="100%"><tr bgcolor="#FFFFFF" class="small">';
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Rut</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Nombre Completo</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Base</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Maternal</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>DireccionLaboral</font></th>";
echo "<th bgcolor='#CCCCCC'rowspan='2'><font color='#003366' face='Calibri' size='+0'>Comuna</font></th>";



echo"<tr>";

$qryP=mysql_query("SELECT * FROM prenda where IDNegocio='".$emp."' order by ID ASC");

$model="";
$idmodel="";
$contM=0;


while ($rw=mysql_fetch_array($qry))
{
//echo "<th th bgcolor='#CCCCCC'>".$rw['Modelo']."</th>";

$contM=$contM+1;
$model = $rw['Modelo'].";".$model ;
$idmodel = $rw['ID'].";".$idmodel ; 
}

$pieces = explode(";", $model);
$idpieces = explode(";", $idmodel);
//echo $pieces[0]; // piece1
//echo $pieces[1]; // piece2


for($j=0 ; $j < $contM ; $j++)
{
//echo"<td>".$pieces[$j]."</td>";
//echo "<th th bgcolor='#CCCCCC'>".$pieces[$j]."</th>";

}


echo"</tr>";

while ($row=mysql_fetch_array($res))
{

$i++;
$sq9="SELECT * FROM sucursal where Codigo = '".$row['IDSucursal']."' ";//total funcionarios 
$res9=mysql_query($sq9) or die( "Error en la consulta: $sql, el error  es: " . mysql_error() );
while ($row9=mysql_fetch_array($res9))
{


echo "<tr bgcolor='#FFFFFF' class='tabla' id='t".$i."' onclick='coloreaf(".$i.",".$i.")' onMouseOver='this.style.backgroundColor='#FFFFFF';this.style.cursor='hand';' onMouseOut='coloreamosout(".$i.",".$i.")'>";

echo "<td align='left'><font color='#003366'>".$row['Rut']."</font></td><td align='left'><font color='#003366'>".$row['ApellidoP']." ".$row['ApellidoM']." ".$row['Nombre']."</font></td><td align='left'><font color='#003366'>".$row['Sexo']."</font></td><td align='left'><font color='#003366'>".$row['Maternal']."</font></td><td align='left'><font color='#003366'>".$row9['Direccion']."</font></td><td align='left'><font color='#003366'>".$row9['Comuna']."</font></td>";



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
			
			while ($row7=mysql_fetch_array($rs7))
			{
		//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
				if (empty($row2['TallaFinal']))
				{
				echo "<td></td>";
				}
				else{				
					//echo "<td><table><tr><td>(".$row2['Cantidad'].")</td><td>".$row2['TallaFinal']."</td><td>L".$row2['LargoManga']."</td></tr></table></td>";		
				   }
			}	//while prenda
				
			}
		
		}
		else{
		//echo"<td></td>";		
		}
		
	    }//fin for 


		
	
	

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


	</table>
	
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