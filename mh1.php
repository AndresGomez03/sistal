<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<title>Menu Parametros</title>
<script language="javascript" src="jquery-1.3.2.min.js"></script>
<script type="text/javascript">
function mainmenu(){
$(" #nav ul ").css({display: "none"});
$(" #nav li").hover(function(){
	$(this).find('ul:first:hidden').css({visibility: "visible",display: "none"}).slideDown(400);
	},function(){
		$(this).find('ul:first').slideUp(400);
	});
}
$(document).ready(function(){
	mainmenu();
});
</script>
<style type="text/css">
* { padding:0px; margin:0px; }
body { font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; color:#333333; }
#menu { background-image:url(img/menuH/nav_bg.png); background-repeat:repeat-x; height:30px; width:93%; margin:auto; padding-left:70px; }
#nav { list-style:none; }
#nav li { float:left; background-image:url(img/menuH/nav_li_bg.png); background-repeat:no-repeat; background-position:right; }
#nav li a { display:block; padding:7px 10px; text-decoration:none; color:#CCCCCC; font-weight:bold; }
#nav li a:hover { color:#FFFFFF; }
/* Submenu */
#nav ul.submenu { border:1px solid #000000; padding:5px; position:absolute; list-style:none; background-color:#333333;}
#nav ul.submenu li { float:none; background-image:none; border-bottom:1px solid #999999; width:200px;}
/* Subsubmenu */
#nav ul.subsubmenu { border:1px solid #000000; padding:5px; position:absolute; list-style:none; background-color:#333333; margin-left:150px; margin-top:-30px;}
#nav ul.subsubmenu li { float:none; background-image:none; border-bottom:1px solid #999999; min-width:200px;}

</style>
</head>
<body>
<?
include 'conexion.php';

?>
<div id="menu">
<ul id="nav">

   <li><a href="#">Negocio</a>
    	<ul class="submenu">
        		    <li><a href="ingresar_negocio.php">Nuevo</a>
						
					</li>
					
					
        		    <li><a href="modifica_negocio.php">Editar</a>
					</li>
        		    <li><a href="elimina_negocio.php">Eliminar</a>
					</li>
		 	</li>	
        </ul>
    </li>

   <li><a href="#">Empresa</a>
    	<ul class="submenu">
        		    <li><a href="#">Nuevo</a>
						<ul class="subsubmenu">   					
						 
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
					
        		    <li><a href="#">Editar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='modifica_empresa.php?idNegocio=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
					
        		    <li><a href="#">Eliminar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='elimina_empresa.php?idNegocio=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
		 	</li>	
        </ul>
    </li>
    
    <li><a href="#">Sucursal</a>
    	<ul class="submenu">
        		    <li><a href="#">Nuevo</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_sucursal.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
        		    <li><a href="#">Editar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='modifica_sucursal.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
        		    <li><a href="#">Eliminar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='elimina_sucursal.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
					<li><a href="#">Importar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingSucursal.php?idNegocio=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
		 	</li>	
        </ul>
    </li>
    
    <li><a href="#">Funcionario</a>
    	<ul class="submenu">
        		    <li><a href="#">Nuevo</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ing_fun.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
        		    <li><a href="#">Editar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='modifica_funcionario.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
        		    <li><a href="#">Eliminar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='elimina_funcionario.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
					<li><a href="#">Importar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingFuncionario.php?idNegocio=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
		 	</li>	
        </ul>
    </li>
    
    <li><a href="#">Prenda</a>
    	<ul class="submenu">
        		    <li><a href="#">Nuevo</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='ingresar_prenda.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
        		    <li><a href="#">Editar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='modifica_prenda.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
        		    <li><a href="#">Eliminar</a>
						<ul class="subsubmenu">   					
						 
						 <?
						 $sql4="Select * From negocio ";
					         $result4=mysql_query($sql4);						
						
						 while ($row4=mysql_fetch_array($result4))
					 	  { 
						  echo "<li><a href='elimina_prenda.php?emp=".$row4["ID"]."'>".$row4["Nombre"]."</a></li>";
						  }
						 
						 ?>
						     		
						</ul>
					</li>
		 	</li>	
        </ul>
    </li>


</ul>
</div>


</body>
</html>
