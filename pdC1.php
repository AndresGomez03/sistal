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

document.getElementById('preload').style.visibility='hidden';



    }

  }

  

  str = <? echo "2".$emp; ?>;

  str = document.getElementsByName("users")[0].value;

  

xmlhttp.open("GET","pdC1_.php?q="+str,true);

xmlhttp.send();

}

</script>

<!-- fin contenido javascript -->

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
//parametroe que se reciben del menu (la opcion de negocio como vigilatesm, mujeres , etc)
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 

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
         <li><a href='ingTE.php'><span>Datos Recepci&oacute;n</span></a></li>
		 <li><a href='ingTF.php'><span>Ingreso Factura</span></a></li>
         <li><a href='guiaManuC.php'><span>Despacho Composturas</span></a></li>
		 <li><a href='ingTEC.php'><span>Datos Recepci�n Composturas</span></a></li>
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

<div align="left"  >
  <div align="left">
<?
$emp=0;

if($_SESSION["k_idnegocio"]!=0)
{
$emp= $_SESSION["k_idnegocio"];
}
else if ($_POST['emp']!="")
{  
  $emp = $_POST['emp'];  
  }
  else if($_GET['emp']!= "")
  {
  $emp = $_GET['emp'];  	
  }





 $sql4="Select * From negocio where ID = '$emp' ";

 $result4=mysql_query($sql4);						



 while ($row4=mysql_fetch_array($result4))

  { 

//  echo "<li><a href='pdC1.php?emp=".$row4["ID"]."'>".$row4["RFantasia"]."</a></li>";

	echo '<h2 align="left"><font color="#003366" face="Calibri">'.$row4["Nombre"].'</font></h2><br />';

  }


 echo "<li><a href='pdC1TA.php'>Cortes temporada anterior</a></li>";

echo '<br>';
$sqld=mysql_query("select distinct DespachoN from funcionarios where DespachoN !='' and IDNegocio= '$emp' group by DespachoN ASC ");

if(mysql_affected_rows())


{ 

?>

<div align="left">

<form>

 <b><font color="#003366" face='Calibri' size='+1'>Seleccione N� Corte</font></b>

<select name="users" id="despacho" onChange="showUser(this.value)">

<option value=""><font color="#003366" face='Calibri' size='1'>Seleccionar:</font></option>

<?

	while ($fil=mysql_fetch_array($sqld))

	{

	echo "<option value='".$fil['DespachoN'].";".$emp."' onclick='preshow()'>".$fil['DespachoN']."</option>";

	}

?>

</select>

</form>

<marquee id="preload" style="visibility:hidden;background-color:#FF0033;height:22px;width:200px"> €€€€€€€€€€ . . .Procesando, Espere Por Favor . . .!!!!!!!!!!</marquee> 

<?

}//fin if affected rows

?>

</div><br />



<div id="txtHint">



</div>





<?







?>





<br />

<br /><br />

<br />
</table>

</body>

</html>

<?php 

}

else

{session_destroy();

 header("Location: intranet.php");}

}

?>