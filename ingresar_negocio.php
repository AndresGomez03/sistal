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
  if($_SESSION["k_rol"]==2)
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

<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>
<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>

<link href="css/tablaMant.css" rel="stylesheet" type="text/css"   />

<TITLE>INGRESAR NUEVO NEGOCIO</TITLE>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body background="img/nubes.jpg">

<!-- tabla que divide la pantalla, para verla poner border="1" -->
<table border="0" width="100%"><tr>
<td valign="top" width="150px">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>
   <li><a href='#'><span>Mantenedor</span></a>   	
      <ul>
         <li><a href='#'><span>Negocio</span></a>
            <ul>
               <li>
               <a href='ingresar_negocio.php'><span>Nuevo</span></a>	            
               </li>               
               <li><a href='#'><span>Editar</span></a>
               	   <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
               <li><a href='#'><span>Eiminar</span></a>
               	   <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
            </ul>
         </li>
         
         
         <li><a href='#'><span>Empresa</span></a>
            <ul>
               <li><a href='#'><span>Nuevo</span></a>
               	    <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
               <li><a href='#'><span>Editar</span></a>
                    <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
               <li><a href='#'><span>Eiminar</span></a>
               	    <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
            </ul>
         </li>
         <li><a href='#'><span>Sucursal</span></a>
            <ul>
               <li><a href='#'><span>Nuevo</span></a>
               	    <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
               <li><a href='#'><span>Editar</span></a>
               	    <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
               <li><a href='#'><span>Eiminar</span></a>
               	    <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
            </ul>
         </li>
        <li><a href='#'><span>Prenda</span></a>
            <ul>
               <li><a href='#'><span>Nuevo</span></a>
               	     <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
               <li><a href='#'><span>Editar</span>
               	     <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </a></li>
               <li><a href='#'><span>Eiminar</span></a>
               	     <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
            </ul>
         </li>
         <li><a href='#'><span>Funcionario</span></a>
            <ul>
               <li><a href='#'><span>Nuevo</span></a>
               	    <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
               <li><a href='#'><span>Editar</span></a>
               	   <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
               <li><a href='#'><span>Eiminar</span></a>
               	   <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_empresa.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
	            </ul>
               </li>
            </ul>
         </li>
      </ul>
   </li>
   
   
   <li><a href='#'><span>Operaciones</span></a>
      <ul>
         <li><a href='#'><span>Product 1</span></a></li>         
      </ul>
   </li>
   <li><a href='#'><span>Documentos</span></a></li>
   <li><a href='#'><span>Consultas</span></a></li>
   <li><a href='#'><span>Envios</span></a></li>
   <li><a href='cerrar_sesion.php'><span>Cerrar sesion</span></a></li>
</ul>
</div>

<!-- fin menu vertical desplegable -->


</td>
<td valign="top">


<div align="center"  >

<form id="form1" name="form1" method="post" action="ingresar_negocio1.php">
 


<table border="00" cellpadding="00" cellspacing="00"  class="tabla1">

<tr  class="modo2">
<td colspan="2" align="center">
<strong>INGRESAR NEGOCIO O GRUPO CORPORATIVO</strong>
</td>
</tr>



<tr class="modo1">
<td align="center">
Nombre (*)
</td>
<td >
<input name="nombre"  id="Nombre" type="text"  size="50">


</td>
</tr>
     



<tr  class="modo1">
<td align="center">
Contacto (*)
</td>
<td >
<input name="contacto" id="Contacto" type="text" size="50">
</td>
</tr>


<tr class="modo1">
<td align="center">
Telefono
</td>
<td >
<input name="telefono" type="text" id="Telefono" size="50">
</td>
</tr>


<tr  class="modo1">
<td align="center">
E-Mail
</td>
<td >
<input name="email" type="text" id="Email" size="50">
</td>
</tr>

<tr class="modo1">
<td align="center">
Fecha
</td>
<td >
<input name="Fecha" type="text" id="fecha" size="50">
</td>
</tr>

<tr class="modo1">
<td align="center">
Maternal
</td>
<td >
<select name="maternal">
<option value="SI">SI</option>
<option value="NO">NO</option>
</select>


</td>
</tr>

<tr class="modo1">
<td align="center">
Cantidad Maxima partes de abajo Dama
</td>
<td >
<input name="cantbajo" type="text" maxlength="2" >
</td>
</tr>

<tr class="modo1">
<td align="center">
Cantidad Maxima partes de abajo Varon
</td>
<td >
<input name="cantbajovaron" type="text" maxlength="2" >
</td>
</tr>

<tr class="modo1">
<td colspan="2" align="center">
<input name="enviar" type="submit"  id="enviar" value="Enviar">
</td>
</tr>

</table>
        
 </form>
   
</div>



</td>

</tr></table>
<!-- fin tabla divide pantalla-->

</body>
</html>


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>