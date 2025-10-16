<?php 

session_start();

if(!$_SESSION) {

  session_destroy();

  header("Location: intranet.php"); }

else {

if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==15  or $_SESSION["k_rol"]==16 or $_SESSION["k_rol"]==17 )

{

 include 'conexion.php';

include 'm16.php';







?>









<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>Tallas</title>





<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

<style type="text/css">

            .btnIngresa

            {

            background: url(/img/continuar.png) no-repeat;

            cursor:pointer;

            border: none;

            height: 24px;

	    width: 73px;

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



include 'conexion.php';



include 'cambia_fecha.php';







$rutF = $_SESSION["k_rut"];

$sqlfuncio = mysql_query("SELECT * FROM documento WHERE Rut = '".$rutF."' and Temporada ='3' and Ciclo != 'CERRADO' ");
while ($fila = mysql_fetch_array($sqlfuncio))
	{
$estado = $fila['PVenta'];
	$guia = $fila['GuiaC'];

}








?>

<center>

<br><br>



<div align="center">



 <table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">

  <tr class="modo1">

 <!--<tr><td colspan='2'><hr noshade></td></tr>-->



<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS CONFIRMADOS</h3></div></td></tr>

</tr>

<tr  class="modo1">

<th  bgcolor='#CCCCCC'>N&uacute;mero Ficha</th>

<th bgcolor='#CCCCCC'>Fecha Confirmaci&oacute;n Productos</th>

</tr>



<tr class="modo2">

<?



$queryf=mysql_query("select * from documento where Rut = '".$rutF."' and Temporada ='3' and Ciclo != 'CERRADO'");

while ($filasf=mysql_fetch_array($queryf))

{

echo "<td align='center'><b>".$filasf['ID']."</b></td>";

/******** FECHA CONFIRMACION **************/

$query2=mysql_query("select * from tallaje_hist where RutFun = '".$rutF."' and Maternal ='3' ORDER BY IDProducto ");

if ($filas2=mysql_fetch_array($query2))

{

echo "<td align='center'><b>".cambiaNormal($filas2['FechaModificacion'])."</b></td>";

}

echo "</tr></table>";







/************************/

?>



<br>


 <table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">



<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>

 

 

<?

//echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";





//echo "<br>";



//echo "<tr><th colspan='4' bgcolor='#0B0B61'>DATOS PERSONALES</th></tr>";

echo "<tr class='modo1'>";
echo "<th  bgcolor='#CCCCCC'>Rut</th>";
echo "<th  bgcolor='#CCCCCC'>Nombre</th>";

echo "</tr>";
echo "<tr  class='modo2'>";
echo "<td>".$filasf['Rut']."</td><td>".$filasf['ApellidoP']." ".$filasf['ApellidoM'].", ".$filasf['Nombre']."</td></tr></table>";



/**************EMPRESA Y SUCURSAL******************/



$querysuc=mysql_query("select * from sucursal where Codigo = '".$filasf['IDSucursal']."' ");

while ($filasuc=mysql_fetch_array($querysuc))

{ 



//echo $filasf['IDSucursal']."<br>";

//echo $filasuc['IDEmpresa']."<br>";



	$queryemp=mysql_query("select * from negocio where ID = '".$filasf['IDNegocio']."' ");

	while ($filaemp=mysql_fetch_array($queryemp))

	{



//echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";

?>

<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">

<?



echo "<br>";

echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>DATOS SEGMENTO Y DIRECCI&Oacute;N</h3></div></td></tr>';

echo "<tr class='modo1'>";

echo "<th  bgcolor='#CCCCCC'>Segmento</th>";
echo "<th  bgcolor='#CCCCCC'>Direcci&oacute;n</th>";
echo "<th  bgcolor='#CCCCCC'>Regi&oacute;n</th>";
echo "</tr>";
echo "<tr  class='modo2'>";
echo "<td>".$filaemp['Nombre']."</td><td>".$filasuc['Direccion'].", ".$filasuc['Comuna']."</td><td>".$filasuc['Region']."</td></tr></table>";


	}

}

/***************************/



/************TABLA PRODUCTOS Y TALLAS*********/



//echo " <table align='center' border='1' cellspacing='1' cellpadding='0'>";

?>

<table width="100%" border="1" cellpadding="00" cellspacing="00" class="tabla">

<?





echo "<br>";

//echo "<tr><td colspan='3'><hr noshade></td></tr>";

echo '<tr class="modo1x"><td colspan="8"><font color="#FFFFFF"><div align="center"><h3>ESTADO DE SU UNIFORME</h3></div></td></tr>';

//echo "<tr class='modo1'>";

echo "<tr class='modo1'>";

echo "<th  bgcolor='#CCCCCC'>Estado</th>";
echo "<th  bgcolor='#CCCCCC'>n&Uacute;mero Guia</th>";
echo "<th  bgcolor='#CCCCCC'>Fecha Guia despacho</th>";
echo "<th  bgcolor='#CCCCCC'>Voucher</th>";
echo "<th  bgcolor='#CCCCCC'>Empresa Transporte</th>";

echo "</tr>";

echo "<tr  class='modo2'>";

echo "<td>&nbsp;".$filasf['PVenta']."</td>";



if($filasf['GuiaC']=="0"){

echo "<td>&nbsp;</td>";

}else{

echo "<td>&nbsp;".$filasf['GuiaC']."</td>";

}

if($filasf['FEnvioCambio']=="0000-00-00"){

echo "<td>&nbsp;</td>";

}else{

echo "<td>&nbsp;".cambiaNormal($filasf['FEnvioCambio'])."</td>";

}



echo "<td>&nbsp;".$filasf['VoucherC']."</td>";

echo "<td>&nbsp;".$filasf['EmpTranspC']."</td>";

echo "</tr></table>";


/*
$query=mysql_query("select *  from tallaje where RutFun = '".$rutF."' ");
while ($filas=mysql_fetch_array($query))
{
echo "<tr class='modo2'>";
	$queryp=mysql_query("select GuiaC , VoucherC, FEnvioCambio,EmpTranspC, PVenta from funcionarios where Rut = '".$rutF."'");
	while ($filasp=mysql_fetch_array($queryp))
	{	
	//echo "<td>".$filasp['Descripcion']."</td><td>".$filasp['Modelo']."</td>";
	}//while prenda	


	$queryCant=mysql_query("select * from tallaje where RutFun = '".$rutF."' and IDProducto = '".$filas['IDProducto']."' ");
	if($filasCant=mysql_fetch_array($queryCant)){

		echo "<td>".$filasCant['Cantidad']."</td>";

	}else{

		echo "<td>N</td>";

	}	

	echo "<td>".$filasp['PVenta']."</td>";	
	echo "<td>".$filasp['GuiaC']."</td>";	
	echo "<td>".cambiaNormal($filasp['FEnvioCambio'])."</td>";
	echo "<td>".$filasp['VoucherC']."</td>";
	echo "<td>".$filasp['EmpTranspC']."</td>";	

echo "</tr>";

	

}//while tallaje
*/


}//while funcionarios



?>

</table>

<br><br><br>
<?
if($guia>0)
{
?>  
<div align="center">
            <p><font color="#003366" size=5>Si recibiste tu(s) cambio(s) solicitado(s), confirme aqui.</font></p>
            <p>
			<form action="usu17a.php" method="post" >
              <input type="hidden" name="conforme2" value="conforme" />
              <input type="hidden" name="rutfun2" value="<? echo $rutfun;?>" /></form>
              <p align="center"><a href="usu17a.php" class="Estilo5"><img src="img/recepcionconforme.jpg" width="149" height="43" /> </a>                  </p>
              </p>
              <p>&nbsp;  </p>
</div>

              <?
}
else
{
?>
            </a></p>
             <p><font color="#003366" size=5>Tu(s) cambio(s) se encuentra(n) en proceso</font></p>
            
    
<?
}
?>

</body>

</html>







<?php 





//include 'pie.php';



}

else

{session_destroy();

 header("Location: intranet.php");}

}





?>