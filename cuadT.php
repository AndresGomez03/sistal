<?php 

/*
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4)
{


*/
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<META NAME="googlebot" CONTENT="noarchive,nofollow"> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>


<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />

<script language="JavaScript" src="js/checkbox.js" type="text/javascript"></script>

<script language="JavaScript" src="js/jquery-1.3.2.min.js" type="text/javascript"></script>

<script type="text/javascript">
$(function(){
		$("#rut8").mask("99999999-*");
	
})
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

<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform3.submit();
        });
    });
</script>

</head><body>
<?
include 'conexion.php';
include 'cambia_fecha.php';
include 'cabecera.php'; 
require('code39.php');


?>

<br />
<div align="center"> 
<h1>CUADRATURA</h1>

<?


$emp =  $_GET["emp"];


if(empty($idemp ))
{
$idemp =  $_GET["idemp"];
}

//echo "idemp:".$idemp."<br />";
//echo "idemppppp:<br />";


if(empty($sexo))
{
$sexo=  $_GET["sexo"];
}

//echo "sexo=".$sexo."<br />";

if(empty($sucu))
{
$sucu =  $_GET["sucu"];
}

?>

</div>
<br />

<?

$fechahoy=strftime( "%Y-%m-%d", time() );


$sql4="Select * From empresa  where IDNegocio='".$emp."'  ";
$result4=mysql_query($sql4);
?>

<center>

<!-- <b>Seleccione Empresa a la que pertenece</b> 
<form action="cuadT.php?emp=<? //echo $emp .'&idemp='.$idemp.'&sexo='.$sexo.'&sucu='.$sucu; ?>" method="post">

<div id="txtHint">

</div>



<br />
<br />

<input type="hidden" name="emp" size="22" maxlength="150" value="<? //echo $emp;?>">


<input type="submit"  name="submit" value="Buscar">
-->
</form>


<?
echo '<form method="post" action="cuadT.php?emp='.$emp.'&idemp='.$idemp.'&sexo='.$sexo.'&sucu='.$sucu.'" name="myform">    ';

?>
<br />	  

<table width="30%"  cellpadding="00" cellspacing="00" class="tabla1">
<tr><td colspan='2'><hr noshade></td></tr>
<tr  class="modo2">
<td colspan="2">
Confirmacion Entrega
</td>
</tr>

<tr  class="modo1">
<td>
G&eacute;nero:
</td>
<td>

<select name="sexo" onchange="myform.submit();">
        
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
	?>
</select>

</td>
</tr>
</form>
<tr  class="modo1">
<td>

<?
echo '<form method="post" action="cuadT.php?emp='.$emp.'&idemp='.$idemp.'&sexo='.$sexo.'&sucu="'.$sucu.' name="myform2">    ';

?>
Empresa:

</td>
<td>
<select name="idemp" onchange="myform2.submit();">
<option value=''>Seleccionar</option>
	  <?
$sqlE="Select * From empresa  where IDNegocio='".$emp."'  ";
$resE=mysql_query($sqlE);
while ($rowE=mysql_fetch_array($resE))
{ 
	if($idemp == $rowE["ID"])
	{
	  echo '<option  selected="True"  value="'.$rowE["ID"].'">'.$rowE["RFantasia"]; 
	 }else{
	  echo '<option value="'.$rowE["ID"].'">'.$rowE["RFantasia"]; 
	 } 

}
?>
	  
</select>
</td>
</tr>

</form>

<tr  class="modo1">


<?

if(!empty($idemp))
{

echo '<form method="post" action="cuadT.php?emp='.$emp.'&idemp='.$idemp.'&sexo='.$sexo.'&sucu='.$sucu.'" name="myform3">    ';

	$sql="SELECT * FROM sucursal WHERE IDEmpresa = '".$idemp."'  ORDER BY Region, Comuna, Direccion";
	$result = mysql_query($sql);
		
	
	?>
	<td>
	Sucursal
	</td>
	
	<td>	
	<select name="sucu"  onchange="myform3.submit();" >	
	<?	
	echo "<option value=''>Seleccionar</option>";
	while($row = mysql_fetch_array($result))
	{
		if($sucu == $row['Codigo'])	
		{	
			echo "<option  selected='True'  value = '".$row['Codigo']."' >".$row['Region']." , " .$row['Comuna']." , ". $row['Direccion'];  
		}else
		{
			echo "<option value = '".$row['Codigo']."' >".$row['Region']." , " .$row['Comuna']." , ". $row['Direccion'];  
		}
	} 
?>

</select>

</td>

</form>

<?
}//empty($idemp)
else{
?>
<td>Sucursal</td>
<td></td>
<?
}
?>
</tr>
</table>



</center>
<br />

<?
if(isset($_POST['submit']))
{

	if(empty($emp))
	{
		$emp =  $_POST["emp"];
	}
	//echo "emp=".$emp."<br />";
	
	if(empty($idemp))
	{
		$idemp =  $_POST["idemp"];
	}
	//echo "idemp=".$idemp."<br />";
	
	if(empty($sexo))
	{
		$sexo =  $_POST["sexo"];
	}
	//echo "sexo=".$sexo."<br />";
	
	//$sexo =  $_GET["sexo"];
	if(empty($sucu))
	{
		$sucu =  $_POST["sucu"];
	}
	//echo "sucu=".$sucu."<br />";
	
	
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
	
	$sqlFun=mysql_query("select * from funcionarios where  Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and   IDNegocio='".$emp."'  ".$sex." ".$suc."   ");
	
	$pdf = new PDF_Code39();
	
	$i = 1;

	while($rowFun=mysql_fetch_array($sqlFun))
	{
		$rutFun=$_POST['mas'.$rowFun['Rut']];
	
		
		if(!empty($rutFun) )
		{	
			$nomFun= $rowFun['Nombre']." ".$rowFun['ApellidoP']." ".$rowFun['ApellidoM'];
	
			//crea paginas con 6 codigos de barras
			if((($i % 6) == 0) or ($i == 1))
			{
				$pdf->AddPage();
				$j = 3;
				$k = 10;		
				$c = 18;		
			}	
			$pdf->SetFont('Arial','B',10);  
			
			$cord = $c + 13;
	
			$pdf->SetXY($j,$c);
			$pdf->Multicell(0,2," ".$nomFun." \n \n ".$rutFun."  \n \n ".$rowFun['Sexo']."");
			
			$pdf->Code39($j, $cord, $rowFun['ID']);	
			
			$c = $c + 45;
			
			$i = $i + 1;	
	
		
		}//fin if enmptu rut	
	}// fin while

/*     CREACION TICKETS             */
////////// creacion  de PDF con codigos de barra
 $pdf->Output("etiquetas.pdf","");
////////// fin creacion  de PDF con codigos de barra
?>

<center>
<a href="etiquetas.pdf">Ver Documento PDF</a>
</center>

<?





}else
{       ////// post submit (si NO apreta boton)

if(empty($emp))
{
	$emp =  $_GET["emp"];
}

if(empty($idemp))
{
	$idemp =  $_GET["idemp"];
}

if(empty($sexo))
{
	$sexo =  $_GET["sexo"];
}

//$sexo =  $_GET["sexo"];
if(empty($sucu))
{
	$sucu =  $_GET["sucu"];
}

//$sucu =  $_GET["sucu"];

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

$criterio = "where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' AND EstadoT =  'OK'  and DespachoN != '' AND DespachoN != '0' AND Guia = '' and IDNegocio='".$emp."'  ".$sex." ".$suc."  order by Prioridad ASC ";
	$txt_criterio = "";
	if ($_GET["criterio"]!="")
	{
		$txt_criterio = $_GET["criterio"];
		$criterio = " where Estado NOT LIKE 'RECHAZADO' and Estado NOT LIKE 'PENDIENTE' and IDNegocio='".$emp."' and EstadoT='OK' ".$sex."   ".$suc." and DespachoN != '' AND DespachoN != '0' AND Guia = ''  and (ID like '%" . $txt_criterio . "%' or Rut like '%" . $txt_criterio . "%' or Nombre like '%" . $txt_criterio . "%' or ApellidoP like '%" . $txt_criterio . "%' or ApellidoM like '%" . $txt_criterio . "%'or Email like '%" . $txt_criterio . "%' )" ;
	
	}

$sql="SELECT * FROM funcionarios ".$criterio;

//echo "SQL= ".$sql."<br />";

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
echo '<form action="cuadT.php?emp='.$emp.'" method="post" name="nombreform" id="nombreform" >';
?>


<td align="center" width="20%">&nbsp;</td>
<td align="center" width="20%">
<? 
echo '<input type="hidden" name="emp" value="'.$emp.'">';
?>

<input type="hidden" name="sexo"  value="<? echo $sexo;?>">
<input type="hidden" name="sucu"  value="<? echo $sucu;?>">
<input type="hidden" name="idemp"  value="<? echo $idemp;?>">

</td>
</tr>

</table>
<?
/*
echo '<a href="pdFaOk1de.php?emp=<? echo $emp; ?>&sexo='.$sexo.'&sucu='.$sucu.'" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>';
*/
?>

<center>
<table>
<tr>
<td colspan="3">
<input name="submit" type="submit" value="Enviar Seleccionados"/>
</td>
</tr>
<tr>
<td colspan="2">
Total: 
</td>
<td>
<? echo $numeroRegistros; ?>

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


echo "<th bgcolor='#CCCCCC'colspan='7'><a class='ord' href='".$_SERVER["PHP_SELF"]."?emp=$emp&pagina = ".$pagina."&orden=Estado&criterio=".$txt_criterio."'>Modelos y Tallas</a></th>";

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

$sq8="SELECT * FROM empresa where ID = '".$row9['IDEmpresa']."' ";//total funcionarios 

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
			
			while ($row7=mysql_fetch_array($rs7))
			{
		//	echo "Producto-".$row2['IDProducto']."-Talla-".$row2['TallaFinal']."---";
				if (empty($row2['TallaFinal']))
				{
				echo "<td></td>";
				}
				else{				
					echo "<td><table><tr><td>(".$row2['Cantidad'].")</td><td>".$row2['TallaFinal']."</td><td>L".$row2['LargoManga']."</td></tr></table></td>";		
				   }
			}	//while prenda
				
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

//} // is submit

//else
//{

?>

</body>
</html>
<br />
<br />
<?
 
}//else submit

include'pie.php' ; ?>


<?php 
/*

}
else
{session_destroy();
 header("Location: intranet.php");}
}
*/

?>