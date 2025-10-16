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
               <a href='#'><span>Nuevo</span></a>
	            <ul>	               
	               <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_negocio.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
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




<?php


$nombre1 = $_POST['nombre'];
$nombre = strtoupper($nombre1);

$contacto1 = $_POST['contacto'];
$contacto = strtoupper($contacto1);

$telefono1 = $_POST['telefono'];
$telefono = strtoupper($telefono1);

$email1 = strtoupper($_POST['email']);
$email = strtoupper($email1);

$fecha1 = $_POST['fecha'];
$fecha = date("Y-m-d");;

$maternal = strtoupper($_POST['maternal']);

$cantbajo = $_POST['cantbajo'];

$cantbajovaron = $_POST['cantbajovaron'];


$result = mysql_query("SELECT * FROM negocio WHERE Nombre = '".$nombre."'");
	if ($row = mysql_fetch_array($result) )
{
echo " <br><br><br> <h2 align='center'>El Negocio ya se encuentra registrado</h2>";
}
else {

// Inserto los datos en la tabla
$sql  =  sprintf("INSERT INTO negocio ( Nombre, FechaInicio, Contacto, Telefono, Email , Maternal , CantBajo) VALUES ('%s','%s', '%s','%s','%s','%s','%s')", mysql_real_escape_string($nombre), mysql_real_escape_string($fecha), mysql_real_escape_string($contacto), mysql_real_escape_string($telefono), mysql_real_escape_string($email1), mysql_real_escape_string($maternal), mysql_real_escape_string($cantbajo), mysql_real_escape_string($cantbajovaron)	);

			$res=mysql_db_query($BD,$sql,$Con);
	
			if(mysql_affected_rows()){
						
				echo "<br><br><br><center><h1>COMPLETADO</h1></center>";
		
				} else {
		
				echo "<center>No se pudo Guardar en la Base Datos, Intentelo Nuevamente</center>";
		
			} /* Cierre del else */
}	




?>

</div>


</td>

</tr></table>
<!-- fin tabla divide pantalla-->

<br>
<br>
  



</body>
</html>


<?php 
}
else
{session_destroy();
 header("Location: intranet.php");}
}
?>