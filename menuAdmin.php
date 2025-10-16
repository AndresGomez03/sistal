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
  

include 'conexion.php';
 include 'cabecera2.php';
?>

<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
<link rel="stylesheet" href="css/menuBC.css" type="text/css" />

<!--[if IE 6]><style>#menu ul li.nivel1 {margin-bottom:-1px}</style><![endif]-->
<!--[if IE 7]><style>#menu ul li.nivel1 {margin-bottom:-2px}</style><![endif]-->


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
            margin-left:10px;
    		
            }
                      
</style>

</head>
<body class="body">

<table border="00" cellpadding="00" cellspacing="00" class="tabla">
<tr class="modo2">
  <td width="30%"valign="top" style="padding-left:10px;">Usuario :<strong><span class="Estilo4">
  </span>
   <?php 
	if (isset($_SESSION['k_usuario'])) 
	{
	   echo '<b>'.$_SESSION['k_nombres'].'</b>';
	}	
	?>
</strong>
    </td>
	<td  width="50%" valign="top"><? include'reloj.php' ;?></td>
    <td width="20%" valign="top"><div align="center" style="font-size:14px"><strong><a href="cerrar_sesion.php" class="Estilo5">Cerrar Sesion</a> </strong></div></td>
</tr>
</table>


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
						  echo "<li><a href='ingresar_empresax.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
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


<!--
<li><a    href="m1.php"  title="Empresas"><b>Mantenedor</b></a></li>
		    <li><a    href="m2.php"  title="Operaciones"><b>Operaciones</b></a></li>
		    <li><a   id="current"href="m3.php"  title="Documentos"><b>Documentos</b></a></li>
		    <li><a   href="m4.php"  title="Consultas"><b>Consultas</b></a></li>	
		    <li><a   href="m5.php"  title="Envios"><b>Envios</b></a></li>			 	 
		    <li><a   href="cerrar_sesion.php"  title="Cerrar sesion"><b>Cerrar sesion</b></a></li>	 	 
-->


</body>
</html>

<?php 



}
else
{session_destroy();
 header("Location: intranet.php");}
}

?>