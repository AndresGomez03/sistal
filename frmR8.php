<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
if($_SESSION["k_rol"]==8 or $_SESSION["k_rol"]==2  )
{
 include 'conexion.php';
include 'm9a.php';
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<head>

<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />

<title>Formulario</title>
<script type="text/javascript" src="js/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="js/jquery.maskedinput-1.2.2.js"></script>

<script language="javascript">
function show_popup(id) {
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == "none") {
            obj.style.display = "";
        }
    }
}
function hide_popup(id){
    if (document.getElementById){
        obj = document.getElementById(id);
        if (obj.style.display == ""){
            obj.style.display = "none";
        }
    }
}
</script>

<script type="text/javascript">
$(function(){
		$("#rut").mask("99999999-*");
	
})
</script>

<style type="text/css">
		.combo
		{
		 width: 70px;
		}
		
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
             
            .btnGuardar
            {
            background: url(/img/btnGuardar.jpg) no-repeat;
            cursor:pointer;
            border: none;
            height: 45px;
	    width: 130px;
	    padding: 10px;
	    line-height: 48px;
            color : transparent;
            }
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:25px;
    		
            }
                      
.Estilo4 {font-family: "BCH Beta Bold"}
.Estilo5 {font-family: "BCH Beta Light"}
</style>

</head>
<body class="body">
<p>
        <?php 
$genero1="";

if (isset($_SESSION['k_usuario'])) 
{
$rut = $_SESSION["k_rut"];

$sqli = mysql_query("SELECT * FROM funcionarios WHERE Rut = '$rut' and Estado = 'RECHAZADO' ");
  if(mysql_affected_rows())
  { echo "<br><br><br><center><h1>NO TIENE PERMISOS</h1></center>";} 
  else 
  {


	$sql = mysql_query("SELECT * FROM funcionarios WHERE Rut = '".$rut."'");
	while ($fila = mysql_fetch_array($sql))
	{
	

	$idsuc = $fila['IDSucursal'];
	$rutF = $fila['Rut'];
	$nomF= 	$fila['Nombre'];
	$appF= 	$fila['ApellidoP'];
	$apmF= 	$fila['ApellidoM'];
	$cargoF= $fila['Cargo'];
	$mailF = $fila['Email'];
	$telF= 	$fila['Telefono'];
	$celF = $fila['Celular'];
	$alturaF= 	$fila['Altura'];
	$bustoF= $fila['Busto'];
	$caderaF= 	$fila['Cadera'];
	$cinturaF= $fila['Cintura'];
	$mangaF= $fila['Manga'];
	$tprom =$fila['TallaPromedio'];
	$dird = $fila['DireccionDespacho'];
	$comun = $fila['Comuna'];
	$idNego = $fila['IDNegocio'];	
	$generoooo = $fila['Sexo'];
	$genero1 = $fila['Sexo'];
	$genero = $fila['Sexo'];
	$tipoF = $fila['Tipo'];
	
		$sql2 = mysql_query("SELECT * FROM sucursal WHERE Codigo = '$idsuc'");
		while ($fila2 = mysql_fetch_array($sql2))
		{
		$idemp = $fila2['IDEmpresa'];
		$nomb=$fila2['Nombre'];
		$dirS=$fila2['Direccion'];
		$comS=$fila2['Comuna'];
		$regS=$fila2['Region'];
		$encS=$fila2['SucursalR'];
		$telS=$fila2['Telefono'];
		$mailS=$fila2['Email'];

			$sql3 = mysql_query("SELECT * FROM empresa WHERE ID = '$idemp'");
			while ($fila3 = mysql_fetch_array($sql3))
			{ 
			$rsocE =$fila3['RSocial'];
			$rfanE =$fila3['RFantasia'];
			$mailE =$fila3['Email'];
			$dirE =$fila3['Direccion'];
			$comE =$fila3['Comuna'];
			$regE =$fila3['Region'];
			$idNegos = $fila3['IDNegocio'];
			$rutE= $fila3['Rut'];
									
			}//Fin while  Tabla Empresa
		}//Fin while  Tabla Sucursal
	}//Fin while  Tabla funcionarios
	

	//echo "idNego-".$idNego."<br>";
	
	$sqlNegocio = mysql_query("SELECT * FROM negocio WHERE ID = ".$idNego." ");
	if($filaNegocio = mysql_fetch_array($sqlNegocio))
	{
		$segmento = $filaNegocio['Nombre'];
		$mat = $filaNegocio['Maternal'];		
		
		if($tipoF=="NUEVO" or $tipoF=="REINTEGRO")
		{
			$maxAbajo = $filaNegocio['CantBajoNuevo'];		
			$maxAbajoVaron = $filaNegocio['CantBajoNuevoV'];
		}else
		{
			$maxAbajo = $filaNegocio['CantBajo'];		
			$maxAbajoVaron = $filaNegocio['CantBajoVaron'];
		}
				
		//$maxAbajoNuevo = $filaNegocio['CantBajoNuevo'];
		//$maxAbajoNuevoV = $filaNegocio['CantBajoNuevoV'];
		
		
		
		$red = $filaNegocio['RED'];
	}
	
?></p>
   <div align="center">
      <table width="80%" border="1" cellpadding="00" cellspacing="00" class="tabla">
	   <br>
	   <br>
        <tr class="modo1x">
          <td colspan="8"><div align="center">
            <h2><font face="BCH Beta Light" color="#FFFFFF">DIRECCI&Oacute;N LABORAL Y SEGMENTO</font></h2>
          </div></td>
      </tr>
        <tr class="modo1" align="center">
          <th width="15%"><span class="Estilo5">DIRECCI&Oacute;N SUCURSAL</span></th>
          <th width="17%"><span class="Estilo5">REGI&Oacute;N</span></th>
          <th width="20%"><span class="Estilo5">SEGMENTO</span></th>
    </tr>
        <tr class="modo2" align="center">
          <td><? echo $dirS;?>, <? echo $comS;?></td>
        <td><? echo $regS;?></td>
        <td><? echo $segmento;?></td>
    </tr>
     </table>
	 <br>
</div>
<form action="frm1R8.php" method="post">
  <input name="Tipo" type="hidden"  value="<? echo $tipoF;?>" />
  <input name="genero1"  type="hidden"  value="<? echo $genero1;?>" />
  
      <div align="center">
      <table border="1" cellpadding="00" width="67%" cellspacing="00" class="tabla">
      
        <tr class="modo1x">
          <td colspan="8"><div align="center">
              <h3><font face="BCH Beta Light" color="#FFFFFF">DATOS PERSONALES</font></h3>          </td>
        </tr>
        <tr class="modo1" align="left">
          <th width="24%"><span class="Estilo5">NOMBRES</span></th>
          <th colspan="2"><div align="left"><font face="BCH Beta Light" size="2"><input name="appF" type="hidden"  value="<? echo $appF;?>" /><? echo $appF;?>
              <input name="appM" type="hidden"  value="<? echo $apmF;?>" />
              <? echo $apmF;?>,
            <input name="nomF" type="hidden"  value="<? echo $nomF;?>" />
              <? echo $nomF;?></font></div></th>
        </tr>
        <tr class="modo1" align="left">
          <th><span class="Estilo5">RUT</span></th>
          <th colspan="2"><div align="left"><font face="BCH Beta Light" size="2"><input name="rutF"   type="hidden" id="rut" value="<? echo $rutF;?>" />
          <? echo $rutF;?></font></div></th>
        </tr>
        
        <tr class="modo1" align="left">
          <th><span class="Estilo5">EMAIL</span></th>
          <th colspan="2"><div align="left"><font face="BCH Beta Light" size="2"><input name="mailF" type="hidden"  value="<? echo $mailF;?>" />
              <? echo $mailF;?></font></div></th>
        </tr>
        <tr class="modo1" align="left">
          
        </tr>
       
        <tr class="modo1" align="left">
          <?

if($red == 1)
{
	echo '<th><span class="Estilo5">RED</span></th>';
}
else{
	
}
?>
          
          <?
     if($red == 1)
	{
	echo '<td><div align="left"><font color="#003366">'.$cargoF.'</font></div></td>';
	}
	else{
	
        }

        ?>
        </tr>
  </table>
  </div>
  
      <br>
	  <div align="center">
      <table border="1" cellpadding="00" width="82%" cellspacing="00" class="tabla">
        <tr class="modo1x" align="center">
          <td colspan="4">
            <h3><font face="BCH Beta Light" color="#FFFFFF">INFORMACION DE TALLAS, COMPLETE TODOS LOS CAMPOS <br>
            CLICK EN LA PRENDA PARA VER CONVERSI&Oacute;N</font></h3>          </td>
			
        </tr>
      </table>
       <table border="1" cellpadding="00" width="79%" cellspacing="00" class="tabla">   
        <tr class="modo1" align="center">
          <th width="269"><div align="center"><span class="Estilo5">PRENDA</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="Estilo5">&nbsp;TALLAS</span></div></th>
          <th width="518"><div align="center" class="Estilo5">LARGOS</div></th>
		  <th width="226"><div align="center" class="Estilo5">MEDIDAS</div></th>
        </tr>
        <tr  valign="top">
          <td align = "center" valign="top"  width="269">
          <table border="0" cellpadding="00" width="100%" cellspacing="00" align="center" class="tabla">
              <?

$sql7 = mysql_query("SELECT RutFun FROM tallaje WHERE RutFun = '".$rut."'");
if(!mysql_affected_rows())
{ // si no existe rut en tallaje 
	$sqlPrenda = "select * from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."' and Estado != '0' ORDER BY ID ASC ";
	//echo "linea351 sqlPrenda= ".$sqlPrenda."<br>";
		//echo "linea 362 sqlPrenda= ".$sqlPrenda."<br />";
	
	$res8 = mysql_query($sqlPrenda);
	if(mysql_affected_rows())
	{  
  		while ($fil9 = mysql_fetch_array($res8))
		{			//inserta a tallaje cada prenda segun el idnegocio 
			$srt  =  sprintf("INSERT INTO tallaje ( RutFun, IDProducto,Confeccion ,Cantidad ) VALUES ( '%s', '%s', '%s', '%s')", mysql_real_escape_string($rut), 	mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($fil9['Descripcion']), mysql_real_escape_string($fil9['Cantidad'])	);
			$rest=mysql_db_query($BD,$srt,$Con);
			
	     }
	}
			
}
else //si existe rut en tallaje
{

//echo "existe rut<br />";

	$sqlPrenda = "select * from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."' and Estado != '0'  ORDER BY ID ASC ";
	//echo "linea372 sqlPrenda= ".$sqlPrenda."<br>";
	
	$res8 = mysql_query($sqlPrenda);
	if(mysql_affected_rows())
	{  
  		while ($fil9 = mysql_fetch_array($res8))
		{			
			$rtal = mysql_query("select * from tallaje where  RutFun = '".$rut."' and IDProducto = '".$fil9['ID']."'  ");
	        	if(mysql_affected_rows())
			{ // actualiza campo Confeccion en tallaje
				while ($ftal = mysql_fetch_array($rtal))
				{
								
					if($ftal['Cantidad']!= '0' and !empty($ftal['Cantidad']) )
					{
					//echo "cantidad tallaje mayor a cero<br />";
					$restallaje = mysql_query("update tallaje set Confeccion = '".$fil9['Descripcion']."' , Cantidad = '".$ftal['Cantidad']."' where RutFun = '".$rut."' and IDProducto = '".$fil9['ID']."'");	
					}
				}			
					
		 	}else{
				//inserta prendas a tallaje 
		 		$srt  =  sprintf("INSERT INTO tallaje ( RutFun, IDProducto,Confeccion ,Cantidad ) VALUES ( '%s', '%s', '%s', '%s')", mysql_real_escape_string($rut), mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($fil9['Descripcion']), mysql_real_escape_string($fil9['Cantidad'])	);
				$rest=mysql_db_query($BD,$srt,$Con);	 
		    }			
        }// fin ciclo prendas 
     }//fin si existen prendas para el negocio
} //fin si existe rut en tallaje



// tallaje_temp
$sqlPrenda = "select distinct descripcion from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."' and Estado != '0'  ";	
$res8 = mysql_query($sqlPrenda);
if(mysql_affected_rows())
{  
	while ($fil9 = mysql_fetch_array($res8))
	{
	
		$sql7 = mysql_query("SELECT * FROM tallaje_temp WHERE RutFun = '".$rut."' and Confeccion = '".$fil9['descripcion']."'");
		
		if(!mysql_affected_rows())
		{										
			$srt  =  sprintf("INSERT INTO tallaje_temp ( RutFun, Confeccion ) VALUES ( '%s', '%s')", mysql_real_escape_string($rut), mysql_real_escape_string($fil9['descripcion'])	);
			$rest=mysql_db_query($BD,$srt,$Con);
		}
		
	}
}		


$sql7t = mysql_query("SELECT * FROM tallaje_temp WHERE RutFun = '".$rut."'");
if(mysql_affected_rows())
{  
	while ($filat = mysql_fetch_array($sql7t))
	{
	echo '<tr  class="modo2" >';
	
		$sql7 = mysql_query("SELECT *   FROM tallaje WHERE RutFun = '".$rut."' and Confeccion = '".$filat['Confeccion']."'");		
		if(mysql_affected_rows())
		{  
			if ($fila7 = mysql_fetch_array($sql7))
			{ //ciclo en tallaje filtrado por rut y confeccion 
				$idpre = $fila7['IDProducto'];
				//echo $idpre."<br>";									
			//$sqlPrenda = "select *  from prenda where ID = '".$idpre."'  and Genero= '".$genero1."' and anno = '".$anno."' and Temporada = '".$temporada."'  ";	
			$sqlPrenda = "select *  from prenda where ID = '".$idpre."'  and Genero= '".$genero1."' and Estado != '0' ORDER BY ID ASC ";	
				$resPrenda = mysql_query($sqlPrenda);
				if(mysql_affected_rows())
				{  
					while ($filas9 = mysql_fetch_array($resPrenda))
					{						
						////COLUMNA DESCRIPCION								
?>
						<tr class="modo2">
						<td width='50'>
						<a href="javascript:void(0)"onclick="window.open('http://www.uniformesbancochile.cl/img.php?imagen=<? echo $filas9['Descripcion']; ?>&emp=<? echo $idNego; ?>', 'View','width=470px,height=450px,menubar=no,status=no')">
						<? echo $filas9['Descripcion']; ?></a>
						</td>
					<? 			 	
					}	
				}				
				
////COLUMNA TALLA
				echo "<td width='90'  align='center'>";		
				echo "<select class='combo' name='talla".$fila7['IDProducto']."'>";
				
				if (empty ($fila7['TallaFinal'])) //si esta vacia talla final para el select
				{
					$sqltf = mysql_query("SELECT *   FROM tallaje WHERE RutFun = '".$rut."' and Confeccion = '".$filat['Confeccion']."' and TallaFinal != ''");		
					if(mysql_affected_rows())
					{  
						if ($filatf = mysql_fetch_array($sqltf))
						{ //ciclo en tallaje filtrado por rut y confeccion 
									
							echo "<option>" .$$filatf['TallaFinal']."</option>";
						}
					}
				}
				else 
				{
					echo "<option>".$fila7['TallaFinal']."</option>";
				}
	
				$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."' and Estado != '0' ORDER BY ID ASC");
				$numeroRegistros=mysql_num_rows($sq9);
				while ($fil9 = mysql_fetch_array($sq9))
				{	// ciclo consulta prenda								
					
					
					if($fil9['Tipo'] == "SINTALLA") 
					{			
					echo "<option value='ST' selected='true'>ST</option>";
					}
					
					else if ($fil9['Tipo'] == "INTERMEDIA") // si tipo de talla es:
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>34</option>";
						echo "<option>36</option>";
						echo "<option>38</option>";
						echo "<option>40</option>";
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";
						echo "<option>68</option>";
						
					
					}
					else if ($fil9['Tipo'] == "ALTERNATIVA") // si tipo de talla es:
					{
						echo "<option>-</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
				
					}
					else if($fil9['Tipo'] == "CONTINUA") 
					{
						echo "<option></option>";
						echo "<option>32</option>";
						echo "<option>33</option>";
						echo "<option>34</option>";
						echo "<option>35</option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						echo "<option>49</option>";
						echo "<option>50</option>";
						echo "<option>51</option>";
						echo "<option>52</option>";
						echo "<option>53</option>";
						echo "<option>54</option>";
						echo "<option>55</option>";
						echo "<option>56</option>";
						echo "<option>57</option>";
						echo "<option>58</option>";
						echo "<option>59</option>";
						echo "<option>60</option>";
						echo "<option>61</option>";
						echo "<option>62</option>";
						echo "<option>63</option>";
						echo "<option>64</option>";
						echo "<option>65</option>";
						echo "<option>66</option>";
						echo "<option>67</option>";
						echo "<option>68</option>";
											
					}
					else if($fil9['Tipo'] == "LETRAS") 
					{
						echo "<option></option>";
						echo "<option>XXS</option>";
						echo "<option>XS</option>";
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					else if($fil9['Tipo'] == "LETRASV") 
					{
						echo "<option></option>";
						
						echo "<option>S</option>";
						echo "<option>M</option>";
						echo "<option>L</option>";
						echo "<option>XL</option>";
						echo "<option>XXL</option>";
						echo "<option>XXXL</option>";
						echo "<option>XXXXL</option>";
					
					}
					
					else if($fil9['Tipo'] == "ESTATURA") 
					{
						echo "<option></option>";
						echo "<option>21</option>";
						echo "<option>22</option>";
						echo "<option>23</option>";
						echo "<option>24</option>";
						echo "<option>25</option>";
						echo "<option>26</option>";
						echo "<option>27</option>";
						echo "<option>28</option>";
						echo "<option>29</option>";
						echo "<option>30</option>";
						echo "<option>31</option>";
						echo "<option>32</option>";
						echo "<option>33</option>";						
						echo "<option>42</option>";
						echo "<option>44</option>";
						echo "<option>46</option>";
						echo "<option>48</option>";
						echo "<option>50</option>";
						echo "<option>52</option>";
						echo "<option>54</option>";
						echo "<option>56</option>";
						echo "<option>58</option>";
						echo "<option>60</option>";
						echo "<option>62</option>";
						echo "<option>64</option>";
						echo "<option>66</option>";							
						echo "<option>88</option>";
						echo "<option>92</option>";
						echo "<option>96</option>";
						echo "<option>100</option>";
						echo "<option>104</option>";
						echo "<option>108</option>";
						echo "<option>112</option>";
						echo "<option>116</option>";
						echo "<option>120</option>";
						echo "<option>124</option>";						
					}
					
					else if($fil9['Tipo'] == "CAMISA") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
							
					}
					
					else if($fil9['Tipo'] == "CENTIMETRO") 					
					{
						echo "<option></option>";
						echo "<option value='50'>50 CM</option>";
						echo "<option value='51'>51 CM</option>";
						echo "<option value='52'>52 CM</option>";
						echo "<option value='53'>53 CM</option>";
						echo "<option value='54'>54 CM</option>";
						echo "<option value='55'>55 CM</option>";
						echo "<option value='56'>56 CM</option>";
						echo "<option value='57'>57 CM</option>";
						echo "<option value='58'>58 CM</option>";
						echo "<option value='59'>59 CM</option>";
						echo "<option value='60'>60 CM</option>";
						echo "<option value='61'>61 CM</option>";
						echo "<option value='62'>62 CM</option>";
						echo "<option value='63'>63 CM</option>";
						
					}
					
					else if($fil9['Tipo'] == "CALZADO") 					
					{
						echo "<option></option>";
						echo "<option>36</option>";
						echo "<option>37</option>";
						echo "<option>38</option>";
						echo "<option>39</option>";
						echo "<option>40</option>";
						echo "<option>41</option>";
						echo "<option>42</option>";
						echo "<option>43</option>";
						echo "<option>44</option>";
						echo "<option>45</option>";
						echo "<option>46</option>";
						echo "<option>47</option>";
						echo "<option>48</option>";
						
					}
					
					echo "</td>";
			////COLUMNA LARGO					
				
						
		}//fin while tabla prenda ID = idpre 	
		
	}//Fin while  sql tallaje RutFun= rut (= 7 filas)
	
}// fin if afected rows (si hay) sql tallaje RutFun= rut (= 7 filas)

	echo "</tr> ";	
	}
	
}


?> 
    
          </table>
		</td>
        <td width="518px" valign="top" align="center" >
		
			<?
$sql7t = mysql_query("SELECT * FROM tallaje_temp WHERE RutFun = '".$rut."'");
if(mysql_affected_rows())
{  

	echo '<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">';
	
	while ($filat = mysql_fetch_array($sql7t))
	{
	
		$sql7 = mysql_query("SELECT *   FROM tallaje WHERE RutFun = '".$rut."' and Confeccion = '".$filat['Confeccion']."'");		
		if(mysql_affected_rows())
		{  
			if ($fila7 = mysql_fetch_array($sql7))
			{ 	
				
				//ciclo en tallaje filtrado por rut y confeccion 
				$idpre = $fila7['IDProducto'];
				
				$sqlPrenda = "select *  from prenda where ID = '".$idpre."'  and Genero= '".$genero1."' and Estado != '0' ORDER BY ID ASC ";	
				$resPrenda = mysql_query($sqlPrenda);				
	
				$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idpre."' and Genero= '".$genero1."' and Estado != '0' ORDER BY ID ASC");
				$numeroRegistros=mysql_num_rows($sq9);
				while ($fil9 = mysql_fetch_array($sq9))
				{	// ciclo consulta prenda		

				
					 					 
					 
						echo '<tr class="modo2">';								
						
					if (!empty($fil9['Ubicacion']))
					 {	
						
						echo '<td>';						
						echo $fil9['Ubicacion'];						
						echo "</td><td>";
						
						if ($fil9['Ubicacion'] ==  "MANGA_BLAZER")
						{			
							echo "<select class='combo'  name='LargoManga".$fila7['IDProducto']."'>";			
							if($fila7['LargoManga']== ""){
							echo '<option selected="true"></option>';
							}else{			
								echo "<option>" .$fila7['LargoManga']."</option>";
							}						
							echo "<option value='60'>60</option>";
							echo "<option value='63'>63</option>";
							echo "<option value='66'>66</option>";
							echo "<option value='68'>68</option>";								
							echo '</select>';								
						}
						else if ($fil9['Ubicacion'] ==  "MANGA_BLUSA")
						{			
							echo "<select class='combo'  name='LargoManga".$fila7['IDProducto']."'>";			
							if($fila7['LargoManga']== ""){
								echo '<option selected="true"></option>';
							}else{			
								echo "<option>" .$fila7['LargoManga']."</option>";
							}							
							echo "<option value='60'>60</option>";
							echo "<option value='63'>63</option>";
							echo "<option value='66'>66</option>";
							echo "<option value='68'>68</option>";								
							echo '</select>';								
						}
					
						else if($fil9['Ubicacion'] ==  "PANTALON" )
						{
							echo "<select class='combo' name='LargoManga".$fila7['IDProducto']."'>";							
							if($fila7['LargoManga']== ""){
								echo '<option selected="true"></option>';
							}else{				
								echo "<option>" .$fila7['LargoManga']."</option>";
							}														
							echo '<option >100</option>';
							echo '<option >104</option>';
							echo '<option >108</option>';
							echo '<option >110</option>';
							echo '<option >112</option>';
							echo '<option >115</option>';							
							echo '</select>';							
							
						}
						else if($fil9['Ubicacion'] ==  "FALDA" )
						{
							echo "<select class='combo' name='LargoManga".$fila7['IDProducto']."'>";
							if($fila7['LargoManga']== ""){
								echo '<option selected="true"></option>';
							}else{					
								echo "<option>" .$fila7['LargoManga']."</option>";
							}								
							echo '<option >50</option>';
							echo '<option >55</option>';
							echo '<option >60</option>';
							echo '<option >65</option>';
							echo '<option >70</option>';
							echo '<option >75</option>';
							echo '</select>';			
						}				
						else 				
						{							
							echo "<input type='hidden' name ='LargoManga".$fila7['IDProducto']."'>";									
						}						
				
					  echo "</td>";
					  
					}else
					{
						echo "<td><br /></td>";					
					}  
					  
					  echo "</tr>";	
					
					
				}//fin while tabla prenda ID = idpre 	
				
				//echo "<br />";
		
			}//Fin while  sql tallaje RutFun= rut (= 7 filas)
	
		}// fin if afected rows (si hay) sql tallaje RutFun= rut (= 7 filas)

		//	echo "</tr> ";	
	}
	echo "</table> ";	
}



?>
		<!--	</table>-->
          </td>
		  <td valign="top">
		  
			<table  border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
			<tr class="modo2">
				<td><span class="Estilo5">ESTATURA</span></td>
				<td>
					<select name="altura">
				  <option ><? echo $alturaF;?></option>
				  <option>1.50</option>
				  <option>1.51</option>
				  <option>1.52</option>
				  <option>1.53</option>
				  <option>1.54</option>
				  <option>1.55</option>
				  <option>1.56</option>
				  <option>1.57</option>
				  <option>1.58</option>
				  <option>1.59</option>
				  <option>1.60</option>
				  <option>1.61</option>
				  <option>1.62</option>
				  <option>1.63</option>
				  <option>1.64</option>
				  <option>1.65</option>
				  <option>1.66</option>
				  <option>1.67</option>
				  <option>1.68</option>
				  <option>1.69</option>
				  <option>1.70</option>
				  <option>1.71</option>
				  <option>1.72</option>
				  <option>1.73</option>
				  <option>1.74</option>
				  <option>1.75</option>
				  <option>1.76</option>
				  <option>1.77</option>
				  <option>1.78</option>
				  <option>1.79</option>
				  <option>1.80</option>
				  <option>1.81</option>
				  <option>1.82</option>
				  <option>1.83</option>
				  <option>1.84</option>
				  <option>1.85</option>
				  <option>1.86</option>
				  <option>1.87</option>
				  <option>1.88</option>
				  <option>1.89</option>
				  <option>1.90</option>
				  <option>1.91</option>
				  <option>1.92</option>
				  <option>1.93</option>
				  <option>1.94</option>
				  <option>1.95</option>
				  <option>1.96</option>
				  <option>1.97</option>
				  <option>1.98</option>
				  <option>1.99</option>
				  <option>2.00</option>
				  <option>2.01</option>
				  <option>2.02</option>
				</select>
				</td>
			</tr>
			
			<tr class="modo2">
				<td><span class="Estilo5">BUSTO / PECHO(cm)</span></td>
				<td>
				  <select name="busto">
				  <option ><? echo $bustoF;?></option>
				  <?
					for ($i = 40; $i <= 200; $i++) 
					{
						echo "<option>";
						echo $i;
						echo "</option>";
					}					
				  ?>			  				  
				  </select>
			  </td>
			</tr>	 
			
			
			<tr class="modo2">
				<td><span class="Estilo5">CINTURA(cm)</span></td>
				<td>
				  <select name="cintura">
				  <option ><? echo $cinturaF;?></option>
				  <?
					for ($i = 40; $i <= 200; $i++) 
					{
						echo "<option>";
						echo $i;
						echo "</option>";
					}					
				  ?>			  				  
				  </select>
			  </td>
			</tr>	 
			
			<tr class="modo2">
				<td><span class="Estilo5">CADERA(cm)</span></td>
				<td>
				  <select name="cadera">
				  <option ><? echo $caderaF;?></option>
				  <?
					for ($i = 40; $i <= 200; $i++) 
					{
						echo "<option>".$i."</option>";						
					}					
				  ?>			  				  
				  </select>
			  </td>
			</tr>
			
			</table>
		  </td>
        </tr>
		
      </table>
     
	  </div>
      <?

$sql7 = mysql_query("SELECT RutFun FROM tallaje WHERE RutFun = '".$rut."'");
if(!mysql_affected_rows())
{ // si no existe rut en tallaje 
	$sqlPrenda = "select * from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."' and Estado != '0' ORDER BY ID ASC ";
	$res8 = mysql_query($sqlPrenda);
	if(mysql_affected_rows())
	{  
  		while ($fil9 = mysql_fetch_array($res8))
		{			//inserta a tallaje cada prenda segun el idnegocio 
			$srt  =  sprintf("INSERT INTO tallaje ( RutFun, IDProducto,Confeccion ,Cantidad ) VALUES ( '%s', '%s', '%s', '%s')", mysql_real_escape_string($rut), 	mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($fil9['Descripcion']), mysql_real_escape_string($fil9['Cantidad'])	);
			$rest=mysql_db_query($BD,$srt,$Con);
			
	     }
	}
			
}
else //si existe rut en tallaje
{

//echo "existe rut<br />";

	$sqlPrenda = "select * from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."' and Estado != '0' ORDER BY ID ASC ";
	$res8 = mysql_query($sqlPrenda);
	if(mysql_affected_rows())
	{  
  		while ($fil9 = mysql_fetch_array($res8))
		{			
			$rtal = mysql_query("select * from tallaje where  RutFun = '".$rut."' and IDProducto = '".$fil9['ID']."'  ");
	        	if(mysql_affected_rows())
			{ // actualiza campo Confeccion en tallaje
				while ($ftal = mysql_fetch_array($rtal))
				{
				
				
					if($ftal['Cantidad']!= '0' and !empty($ftal['Cantidad']) )
					{
					//echo "cantidad tallaje mayor a cero<br />";
					$restallaje = mysql_query("update tallaje set Confeccion = '".$fil9['Descripcion']."' , Cantidad = '".$ftal['Cantidad']."' where RutFun = '".$rut."' and IDProducto = '".$fil9['ID']."'");	
					}else{
					
					}	
					
				
				}			
					
		 	}else{
				//inserta prendas a tallaje 
		 		$srt  =  sprintf("INSERT INTO tallaje ( RutFun, IDProducto,Confeccion ,Cantidad ) VALUES ( '%s', '%s', '%s', '%s')", mysql_real_escape_string($rut), mysql_real_escape_string($fil9['ID']), mysql_real_escape_string($fil9['Descripcion']), mysql_real_escape_string($fil9['Cantidad'])	);
				$rest=mysql_db_query($BD,$srt,$Con);	 
		    }			
        }// fin ciclo prendas 
     }//fin si existen prendas para el negocio
} //fin si existe rut en tallaje



// tallaje_temp
$sqlPrenda = "select distinct descripcion from prenda where IDNegocio = '".$idNego."' and Genero = '".$genero1."' and Estado != '0'  ";	
$res8 = mysql_query($sqlPrenda);
if(mysql_affected_rows())
{  
	while ($fil9 = mysql_fetch_array($res8))
	{
	
		$sql7 = mysql_query("SELECT * FROM tallaje_temp WHERE RutFun = '".$rut."' and Confeccion = '".$fil9['descripcion']."'");
		
		if(!mysql_affected_rows())
		{										
			$srt  =  sprintf("INSERT INTO tallaje_temp ( RutFun, Confeccion ) VALUES ( '%s', '%s')", mysql_real_escape_string($rut), mysql_real_escape_string($fil9['descripcion'])	);
			$rest=mysql_db_query($BD,$srt,$Con);
		}
		
	}
}		

?>
      <div align="center">
        <table>
  
  <?

if ($genero1 == "VARON" and $maxAbajoVaron > "0")
				{			

echo '<tr>';
echo "<br> ";
	echo "<td colspan='3'><font face='BCH Beta Light' color='#003366' align='right'><b> INGRESA LA CANTIDAD DE PRENDAS SEGUN TU PREFERENCIA, PERO NO PUEDEN EXCEDER DE ".$maxAbajoVaron.": </b></font></td>";
echo "</tr> ";	
}
if ($genero1 == "DAMA" and $maxAbajo > "0")
				{			

echo '<tr>';
echo "<br> ";
echo "<br> ";
	echo "<td><font face='BCH Beta Light' color='#003366' align='right'><b> INGRESA LA CANTIDAD DE PRENDAS SEGUN TU PREFERENCIA, PERO NO PUEDEN EXCEDER DE ".$maxAbajo.": </b></font></td>";
echo "</tr> ";	
echo "</table> ";	
echo "<table> ";	
}
/*
if ($genero1 == "VARON" and $maxAbajoNuevoV > "0")
				{			

echo '<tr>';
echo "<br> ";
	echo "<td colspan='3'><font face='BCH Beta Light' color='#003366' align='right'><b> INGRESA LA CANTIDAD DE PRENDAS SEGUN TU PREFERENCIA, PERO NO PUEDEN EXCEDER DE ".$maxAbajoNuevoV.": </b></font></td>";
echo "</tr> ";	
}
if ($genero1 == "DAMA" and $maxAbajoNuevo > "0")
{			

echo '<tr>';
echo "<br> ";
echo "<br> ";
	echo "<td><font face='BCH Beta Light' color='#003366' align='right'><b> INGRESA LA CANTIDAD DE PRENDAS SEGUN TU PREFERENCIA, PERO NO PUEDEN EXCEDER DE ".$maxAbajoNuevo.": </b></font></td>";
echo "</tr> ";	
echo "</table> ";	
echo "<table> ";	
}
*/
$sql7 = mysql_query("SELECT * , prenda.Cantidad as preCant , tallaje.Cantidad as tallCant   FROM tallaje join prenda on tallaje.IDProducto = prenda.ID  WHERE RutFun = '".$rut."' and prenda.Cantidad = 0 and prenda.Estado != '0' ");

if(mysql_affected_rows())
{  
	while($fila7 = mysql_fetch_array($sql7))
	{ //ciclo en tallaje filtrado por rut y confeccion 
		$idpre = $fila7['IDProducto'];
		echo '<tr align="left" class="modo2">';
		echo '<p>';
		echo "<td><b><font face='BCH Beta Light' align='left' color='#003366' size='2'>".$fila7['Descripcion']."</font></b></td>";
		echo "<td align='left'>".$fila7['']."</td>";
		
		if ($fila7['preCant'] > 0 )
		{			
			echo "<td align='left'>".$fila7['preCant']."</td>";	
			echo "<input type='hidden'  name='cantO".$fila7['IDProducto']."' size='1' maxlength='1'  value='".$fila7['preCant']."' >";
		}
		else if ($fila7['tallaCant'] > 0 ) 
		{					
							
			echo "<td>&nbsp;&nbsp;<input type='text'  name='cant".$fila7['IDProducto']."' size='1' maxlength='1'  value='".$fila7['tallCant']."'></td>";
		}
		else
		{
			//echo "<td>&nbsp;&nbsp;<input type='text'  name='cant".$fila7['IDProducto']."' size='1' maxlength='1'  value='".$fila7['preCant']."'></td>";		

			//echo 'select name="cant'.$fila7["IDProducto"].'"';
			echo '<td align="center">&nbsp;&nbsp;';
			echo '<select name="cant'.$fila7["IDProducto"].'">';
			echo '<option value="0" >0</option>';
			echo '<option  value="1" >1</option>';
			echo '<option  value="2" >2</option>';
			echo '<option  value="3" >3</option>';
			echo '</select>';
		}		
		
		echo "</tr> ";	
			
	}
}

?>
</table>	  
  </div>
  
  
  
  
  
      <div align="center"></div>
      
  
    <?



if ($genero1 == "DAMA" and $mat == "SI"  )
{

?>
<table width="82%" align="center" border="00">
<tr>
<td width="2%"></td>
<td width="98%" align="center" >
<?
	echo '<table border="00" width="50%" >';
	
	echo "<tr><b><font face='BCH Beta Light' color='#003366' size ='3' >SELECCIONE OPCI&Oacute;N MATERNAL</font></b></tr>";
	echo '<tr align="center">';
	echo '<select name="maternal">';
	echo '<option ></option>';
	echo '<option >MAT</option>';
	echo '</select>';
	echo '</tr></table>';
?></td>
</tr>
</table>
  <p align="left"><?	
	
}
else
{
	
}


if ($genero1 == "DAMA" and ($idNego=="INGRESAR NEGOCIO" ) )
	{
	echo '<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
		  <tr  class="modo1">';
	echo "<td>SELECCIONE OPCI&Oacute;N DE UNIFORME, DEBE ELEGIR AL MENOS UNA ALTERNATIVA</td>";
	echo "<td align='left'>
	<input type='radio' value='2' name='opcionUniforme'>&nbsp;A) 2 Pantalones<br />
	<input type='radio' value='3' name='opcionUniforme'>&nbsp;B) 2 Falda  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br />
	<input type='radio' value='1' name='opcionUniforme'>&nbsp;C) 1 Pantalon  1 Falda  &nbsp;&nbsp;&nbsp;&nbsp;<br />";
	echo "</td></tr></table>";
	

	}
?>
    
    <input name="idnego" type="hidden" value="<? echo $idNego ;?>" />
  </p>
  <div align="center">
    <p>&nbsp;</p>
    <table width="82%" height="43" align="center" class="tabla">
      <tr class="modo1x">
      <td width="33%" height="37"  align="center"><font face="BCH Beta Light" size="+1" color="#FFFFFF"><b>Comentario</b></font>        
	  <td width="67%"><textarea name="observacion" rows="2" cols="60" type="text" value="<? echo "" ;?>" />
	  
	    </textarea></td>
	  </tr>
    </table>
  
  
  <p align="center">&nbsp;</p>
  
    <div align="right">
      <table width="82%" height="45" align="center" class="tabla" >
        <tr class="modo1x">
        <td  align="center" width="80%"><font face="BCH Beta Light" size="+1" color="#FFFFFF"><b>REVISE BIEN SUS DATOS ANTES DE GUARDAR LA SOLICITUD.<br> LOS DATOS INGRESADOS SERAN DE SU RESPONSABILIDAD. </b></font>          </tr>
        
        <br>
      </table>
      <div align="center"><br>
        <input name="submit" type="submit"  class="btnGuardar" value="" />
      
      </div></div>
  </div>
</form>
</body>
<div align="center">
<?
include'pie.php';
?>
</div>
</html>

<?php 
  } // SI TIENE PERMISOS, ESTADO != RECHAZADO
}//if isset usuario


}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>