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
<td valign="top" width="150px">

<!-- menu vertical desplegable -->
<div id='flyout_menu'>
<ul>
   <li><a href='#'><span>Mantenedor</span></a>   	
      <ul>
         <li><a href='#'><span>Negocio</span></a>
            <ul>
               <li>
               <a href='#'><span>Nuevo</span></a>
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

<!-- 
aca va el contenido de la pagina (dentro del <body>), sin cabecera del html (sin etiquetas <html>, <head>)
-->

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