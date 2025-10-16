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
 if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1 or $_SESSION["k_rol"]==4)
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
<link href="css/tblAm2.css" rel="stylesheet" type="text/css"   />
<style type="text/css">
          
            
            .body
            {
            background: url(/img/nubes.jpg) no-repeat;
            margin-left:10px;
    	overflow-x: hidden;
 	    position:relative;	
            }
                      
</style>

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
    }
  }
xmlhttp.open("GET","arr1a.php?q="+str,true);
xmlhttp.send();
}
</script>


</head>
<body class="body">



<?
//parametroe que se reciben del menu (la opcion de negocio como vigilatesm, mujeres , etc)
$idNegocio = $_GET['emp'];
$emp = $_GET['emp']; 

?>

<!-- tabla que divide la pantalla, para verla poner border="1" -->
<table border="0" width="100%"><tr>
<td valign="top" width="180px">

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
		 <li><a href='ingTEC.php'><span>Datos Recepción Composturas</span></a></li>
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
<td valign="top"><?php 

//$q=$_GET["q"];

$rut = $_POST["q"];

	$sql = mysql_query("SELECT * FROM funcionarios WHERE Rut = '".$rut."'");
	while ($fila = mysql_fetch_array($sql))
	{
	$idsuc = $fila['IDSucursal'];
	$rutF = 	$fila['Rut'];
	$nomF= 	$fila['Nombre'];
	$appF= 	$fila['ApellidoP'];
	$apmF= 	$fila['ApellidoM'];
	$cargoF= 	$fila['Cargo'];
	$mailF = 	$fila['Email'];
	$telF= 	$fila['Telefono'];
	$celF = 	$fila['Celular'];
	$altF= 	$fila['Altura'];
	$bustoF= 	$fila['Busto'];
	$cadF= 	$fila['Cadera'];
	$cintF= 	$fila['Cintura'];
	$mangF= 	$fila['Manga'];
	$tprom =$fila['TallaPromedio'];
	$dird = $fila['DireccionDespacho'];
	$comun = $fila['Comuna'];
	$regi = $fila['Region'];
	$idNego = $fila['IDNegocio'];	

		$sql2 = mysql_query("SELECT * FROM sucursal WHERE Codigo = '$idsuc'");
		while ($fila2 = mysql_fetch_array($sql2))
		{
		$idemp = $fila2['IDEmpresa'];
		$nomb = $fila2 ['IDEmpresa'];
		$dirS=$fila2['Direccion'];
		$comS=$fila2['Comuna'];
		$regS=$fila2['Region'];
		$encS=$fila2['Encargado'];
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
		//	$idNego = $fila3['IDNegocio'];
			$rutE= $fila3['Rut'];
									
			}//Fin while  Tabla Empresa
		}//Fin while  Tabla Sucursal
	}//Fin while  Tabla funcionarios
	
	
	$sqlNegocio = mysql_query("SELECT * FROM negocio WHERE ID = ".$idNego." ");
	if($filaNegocio = mysql_fetch_array($sqlNegocio))
	{
		$segmento = $filaNegocio['Nombre'];
		$maxAbajo = $filaNegocio['CantBajo'];
		$mat = $filaNegocio['Maternal'];
		$maxAbajoVaron = $filaNegocio['CantBajoVaron'];
	}
	
	
?>

  
<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<tr class="modo3">
<td width="60%" colspan="3"></td>


<td width="40%">
</table>
<table width="96%" border="00" cellpadding="00" cellspacing="00" class="tabla">
    <tr class="modo1x">
      <td colspan="4"><div align="center">
        <h3><font color="#FFFFFF">DIRECCI&Oacute;N LABORAL Y SEGMENTO </h3>
      </div></td>
    </tr>
    <tr class="modo1" align="center">
      <th width="15%" font style="background-color:#FFFFFF"><font color="#000000">DIRECCI&Oacute;N SUCURSAL</font></th>
      <th width="17%" font style="background-color:#FFFFFF"><font color="#000000">C&Oacute;DIGO SUCURSAL</font></th>
      <th width="17%" font style="background-color:#FFFFFF"><font color="#000000">NOMBRE SUCURSAL</font></th>
      <th width="20%" font style="background-color:#FFFFFF"><font color="#000000">SEGMENTO</font></th>
    </tr>
    <tr class="modo2" align="center">
      <td><? echo $dirS;?></td>
      <td><? echo $nomb;?></td>
      <td><? echo $encS;?></td>
      <td><? echo $segmento;?></td>
    </tr>
  </table>

<form action="arr2.php" method="post">

<table border="00" cellpadding="00" width="96%" cellspacing="00" class="tabla">
      <tr class="modo1x"><td colspan="8"><font color="#FFFFFF">
      <div align="center"><h3>DATOS PERSONALES</h3></div></td></tr>
      <tr class="modo1" align="center">
        <th font style="background-color:#FFFFFF"><font color="#000000">RUT (06830147-K)</font></th>
    <th font style="background-color:#FFFFFF"><font color="#000000">NOMBRES</font></th>
    <th font style="background-color:#FFFFFF"><font color="#000000">APELLIDO PATERNO</font></th>
    <th font style="background-color:#FFFFFF"><font color="#000000">APELLIDO MATERNO</font></th>
    </tr>
      <tr class="modo1" align="center">
        <td><input name="rutF"  readonly="" type="text" id="rut" value="<? echo $rutF;?>"></td>
    <input name="rutFo" type="hidden" id="rut" value="<? echo $rutF;?>">
        <input name="genero1" type="hidden" id="genero1" value="<? echo $genero1;?>">
        <td><input name="nomF" type="text"  value="<? echo $nomF;?>"></td>
    <td><input name="appF" type="text"  value="<? echo $appF;?>"></td>
    <td><input name="appM" type="text"  value="<? echo $apmF;?>"></td>
    </tr>
      <tr class="modo1" align="center">
<?

if($idNego == 1)
{
	echo '<th>RED</th>';
}
else{
	//echo '<th></th>';
}
?>




        <th font style="background-color:#FFFFFF"><font color="#000000">EMAIL</font></th>
    <th font style="background-color:#FFFFFF"><font color="#000000">TEL&Eacute;FONO</font></th>
    <th font style="background-color:#FFFFFF"><font color="#000000">ESTATURA</font></th>
    </tr>
      <tr class="modo1" align="center">
	       <?
     if($idNego == 1)
	{
	echo '<td><input name="cargoF"  readonly="" type="text" id="rut" value="'.$cargoF.'"></td>';
	}
	else{
	//echo '<td></td>';	
        }

        ?>
            

    <td><input name="mailF" type="text"  value="<? echo $mailF;?>"></td>
    <td><input name="fonoF" type="text"  value="<? echo $telF;?>"></td>
	


    <div align="center">
      <table width="96%" border="00" cellpadding="00" cellspacing="00" class="tabla">
    <tr class="modo1x">
      <td colspan="4"><div align="center">
        <h3><font color="#FFFFFF">PRENDAS </h3>
      </div></td>
    </tr>
  </table>
    </div>
    <!--/////////////////Cambiar empresa y asignar nuevos productos//////////////-->

<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">
<tr class="modo2" align="center">
<td  width="55" >Talla Enviada </td>
<td  width="55">Talla solicitada </td>
<td width="55">Modelo</td>
<td width="55">Cantidad</td>
<td width='90'>Tipo arreglo </td>
<td width='200'>Detalle compostura </td>
<td width='80'>Recepcion</td>

</tr>
</table >

<?
$sql7q = "SELECT * FROM arreglo WHERE RutFun = '".$rut."'";

$sql7 = mysql_query($sql7q);

echo "consulta a tallaje= ".$sql7q."<br>";  //despues tienes q eliminar o omentar esta linea

if(mysql_affected_rows())
{  
while ($fila7 = mysql_fetch_array($sql7))
{


$idprod=$_POST['mas'.$fila7['IDProducto']];
if(!empty($idprod))
{
	$idpre = $fila7['IDProducto'];
	//echo $idpre."<br>";
	// en este ciclo va el update a tallaje
	echo '<table border="00" cellpadding="00" width="100%" cellspacing="00" class="tabla">';

	echo ' <tr  class="modo2">';
	echo "<td  align='center' width='60'>";
	echo "<select  name='talla".$idprod."'>";
	//echo "<option>" .$fila7['Talla']."</option>";

$sqlarrr = mysql_query("select * from arreglo where RutFun = '".$rut."' and ID= '".$idprod."'");

echo "consulta a arreglo= ".$sqlarrr."<br>";  //despues tienes q eliminar o omentar esta linea

	if(mysql_affected_rows())
	{
		if($rsarr=mysql_fetch_array($sqlarrr))
		{
	echo "<option>" .$rsarr['TallaDespacho']."</option>";
		}
	}
	else 
	{
	echo "<option>" .$fila7['TallaFinal']."</option>";
	}
	//echo "talla final".$fila7['Talla']."<br>";
	$sq9 = mysql_query("SELECT * FROM prenda WHERE ID= '".$idprod."' ORDER BY Modelo");
	$numeroRegistros=mysql_num_rows($sq9);
	while ($fil9 = mysql_fetch_array($sq9))
	{	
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
		echo "</td>"; 

//	echo "<td width='150' align='center'><input type='text' name='tallaR'  size='10' value='".$fila7['TallaFinal']."' /></td>";


	echo "<td  align='center' width='60'>"; 
	
	echo "<select  name='tallaR".$idprod."'>";
////**************//////
$sqlarr = mysql_query("select * from arreglo where RutFun = '".$rut."' and IDProducto = '".$idprod."'");
	if(mysql_affected_rows())
	{
		if($rsar=mysql_fetch_array($sqlarr))
		{
	echo "<option>" .$rsar['TallaArreglo']."</option>";
$sqpp = mysql_query("SELECT * FROM prenda WHERE ID= '".$idprod."' ORDER BY Modelo");
	while ($fil9p = mysql_fetch_array($sqpp))
	
	{	
	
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
	}	
	echo "</td>";

echo "<td width='60'>".$fil9['Modelo']."</td>";////ancho clumna modelo width='60'
	/*****////
echo "<td width='60'>".$fila7['Cantidad']."</td>";

echo "<td width='90'>";////ancho clumna 
echo "<select  name='tipo".$idprod."'>";
		echo "<option selected>".$rsar['Tipo']."</option>";
		//echo "<option>CAMBIO</option>";
		//echo "<option>COMPOSTURA</option>";
echo"</td>";

echo "<input type='hidden' name='idprod".$idprod."' value='".$idprod."'  />";

echo "<td  width='250'>";////ancho clumna 
?>
<textarea name="obs<? echo $idprod;?>" rows="1" cols="25"><? echo $rsar['Observacion'] ;?></textarea>
<?
echo"</td>";

echo "<td width='80'>";////ancho clumna 
?>
<select name="det<? echo $idprod;?>" >
<?	echo "<option selected>".$rsar['RecepcionP']."</option>"; ?>
<option>SI</option>
<option>NO</option>
</select>

<?




		}
	}
	else 
	{///si no existe arreglo
	echo "<option>" .$fila7['TallaFinal']."</option>";
$sqpp = mysql_query("SELECT * FROM prenda WHERE ID= '".$idprod."' ORDER BY Modelo");
	while ($fil9p = mysql_fetch_array($sqpp))
	{	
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
	}	
	echo "</td>";

echo "<td width='70'>".$fil9['Modelo']."</td>";

echo "<td width='60'>".$fila7['Cantidad']."</td>";
	/*****////

echo "<td width='90'><select  name='tipo".$idprod."'>";
	echo "<option selected>CAMBIO</option>";
		//echo "<option>CAMBIO</option>";
		//echo "<option>COMPOSTURA</option>";
echo"</td>";

echo "<input type='hidden' name='idprod".$idprod."' value='".$idprod."'  />";

echo "<td  width='250'>";
?>
<textarea name="obs<? echo $idprod;?>" rows="1" cols="25"></textarea>

<?
echo"</td>";

echo "<td width='80'>";
?>
<select name="entrega<? echo $idprod;?>" >
<option>NO</option>
<option>SI</option>
</select>
<?




}

		/////////////*****//////////
	
?>


<?
	/*****////
}		
	}//fin while tabla prenda ID = idpre 
	echo "</tr></table>";	
}//Fin while  sql tallaje RutFun= rut (= 7 filas)
}// fin if afected rows (si hay) sql tallaje RutFun= rut (= 7 filas)

//////////****************************************************************////////////////

?>



<input name="idnego" type="hidden" value="<? echo $idNego ;?>" />

<table width="100%" bgcolor="#CCCCCC">
<tr>
<td  align="center" width="85%"><br><input name="submit2" type="submit" value="CONFIRMAR DATOS Y ENVIAR SOLICITUD" /></td>
</tr>
</table>

</form>			

		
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