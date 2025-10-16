<?php 

session_start();

if(!$_SESSION) {

  session_destroy();

  header("Location: intranet.php"); }

else {

if($_SESSION["k_rol"]==3 or $_SESSION["k_rol"]==15 or $_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==4 or $_SESSION["k_rol"]==16 or $_SESSION["k_rol"]==17 )

{





include 'conexion.php';

include 'm16.php';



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

<center>

<?


$emp =  $_SESSION["k_idnegocio"];
$rutF =  $_SESSION["k_rut"];


if(!empty($_POST["comu"]))
{
	$comuna = $_POST["comu"];
}
else if(!empty($_GET["comu"]))
{
	$comuna = $_GET["comu"];
}



echo '<tr class="modo1"><td colspan="8"><font face="BCH Beta Light"  color="#003366"><div align="center"><h3>SELECCIONE COMUNA Y DIRECCI&Oacute;N LABORAL ACTUAL</h3></div></td></tr>';
?>

<br />
<form action="cempR16.php?emp=<? echo $emp;?>&comu=<? echo $comuna;?>" name="frmC" id="frmC" method="post">
<?
$sqlc="SELECT distinct Comuna  FROM sucursal  ORDER BY Comuna";
$resultc = mysql_query($sqlc);
?>
<div align='center'  >


	<?
	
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





<form action="cemp2R16.php" method="post">


<?php

$IDSucursal = "";

$sql222="SELECT sucursal.Direccion as Direccion, sucursal.Codigo as IDSucursal  FROM funcionarios join sucursal on funcionarios.IDSucursal = sucursal.Codigo  WHERE Rut = '".$rutF."' ";
$result222 = mysql_query($sql222);

//echo "NumRegistro".mysql_num_rows($result222)."<br>";



while($row222 = mysql_fetch_array($result222))

{

//  echo "diiree-".$row222["IDSucursal"]."<br>";

	$IDSucursal = $row222["IDSucursal"];  

}

if(!empty($comuna))
{
	$com = "and Comuna = '".$comuna."' ";
}

$sql="SELECT * FROM sucursal  where 1=1 ".$com."  ORDER BY Comuna, Nombre, Direccion, Region";

//echo "sql= ".$sql ."</br>";

$result = mysql_query($sql);

//echo "NumRegistro".mysql_num_rows($result)."<br>";

echo '<br>';

echo '<br>';

echo '<tr class="modo1"><td colspan="8"><font color="#003366"><div align="center"><h3></h3></div></td></tr>';

echo '<br>';

echo '<select name="sucu" >';

echo "<option value='0'>Seleccionar</option>";

while($row = mysql_fetch_array($result))

{

if($row['Codigo'] == $IDSucursal)
{
	 echo "<option selected value = '".$row['Codigo']."' > " .$row['Nombre']." /// ".$row['Direccion'] ;  
}
else
{
	 echo "<option value = '".$row['Codigo']."' > " .$row['Nombre']." /// ".$row['Direccion'] ;  
}





}

echo "</select>";  





?><br />

<br />





<input type="submit" name="submit" value="" class="btnIngresa" />



</div>



</form>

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