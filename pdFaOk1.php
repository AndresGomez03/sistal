<?php 
session_start();
if(!$_SESSION) {
  session_destroy();
  header("Location: intranet.php"); }
else {
  if($_SESSION["k_rol"]==2 or $_SESSION["k_rol"]==1)
  {

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>SISTAL</title>
</head>
<body>

<?
include'conexion.php';
include'cabecerapd.php';
//include'm2.php';

$sql4="Select * From prenda ";
$result4=mysql_query($sql4);
?>
<a href="oc_excel.php" ><strong>Enviar Tabla a Excel <img src="export_to_excel.gif" class="botonExcel" /></strong></a>
<table border="1" width="79%">
<tr bgcolor="#FFFFCC">
<td colspan="2"></td>

<td colspan="45" align="center">TALLAS</td>
</tr>
<tr bgcolor="#efefef">
<td>CODIGO</td>
<td>DESCRIPCION</td>
<td>LARGO</td>
<td>32</td>
<td>33</td>
<td>34</td>
<td>35</td>
<td>36</td>
<td>37</td>
<td>38</td>
<td>39</td>
<td>40</td>
<td>41</td>
<td>42</td>
<td>43</td>
<td>44</td>
<td>45</td>
<td>46</td>
<td>47</td>
<td>48</td>
<td>49</td>
<td>50</td>
<td>51</td>
<td>52</td>
<td>53</td>
<td>54</td>
<td>55</td>
<td>56</td>
<td>57</td>
<td>58</td>
<td>59</td>
<td>60</td>
<td>61</td>
<td>62</td>
<td>63</td>
<td>64</td>
<td>65</td>
<td>66</td>
<td>67</td>
<td>68</td>

</tr>

<?

while ($row4=mysql_fetch_array($result4))
{ 
	$idep=$row4["ID"];
	//echo "  -- ".$idep." -- ";
  	echo '<tr><td> '.$row4["CodigoCliente"]."</td>"; 
  	echo '<td> '.$row4["Descripcion"]	."</td>"; 
	echo '<td> '.$row4["Largo"]	."</td>"; 

	$sq9="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '32' ";
	$rs9=mysql_query($sq9);
	$num9=mysql_num_rows($rs9);
	echo "  <td> ".$num9."</td>";
	
	$sq9a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '33' ";
	$rs9a=mysql_query($sq9a);
	$num9a=mysql_num_rows($rs9a);
	echo "  <td> ".$num9a."</td>";

	$sw="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '34' ";
	$rw=mysql_query($sw);
	$nw=mysql_num_rows($rw);
	echo "  <td> ".$nw."</td>";
	
	$swa="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '35' ";
	$rwa=mysql_query($swa);
	$nwa=mysql_num_rows($rwa);
	echo "  <td> ".$nwa."</td>";

	$sx="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '36' ";
	$rs=mysql_query($sx);
	$ns=mysql_num_rows($rs);
	echo "  <td> ".$ns."</td>";
	
	$sxa="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '37' ";
	$rsa=mysql_query($sxa);
	$nsa=mysql_num_rows($rsa);
	echo "  <td> ".$nsa."</td>";


	$sql3="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '38' ";
	$result3=mysql_query($sql3);
	$num=mysql_num_rows($result3);
	echo "  <td> ".$num."</td>";
	
	$sql3a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '39' ";
	$result3a=mysql_query($sql3a);
	$numa=mysql_num_rows($result3a);
	echo "  <td> ".$numa."</td>";
	
	
	$sl3="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '40' ";
	$rt3=mysql_query($sl3);
	$num3=mysql_num_rows($rt3);
	echo "  <td> ".$num3."</td>";
	
	$sl3a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '41' ";
	$rt3a=mysql_query($sl3a);
	$num3a=mysql_num_rows($rt3a);
	echo "  <td> ".$num3a."</td>";
	

	$s3="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '42' ";
	$r3=mysql_query($s3);
	$nm3=mysql_num_rows($r3);
	echo "  <td> ".$nm3."</td>";

	$s2a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '43' ";
	$r2a=mysql_query($s2a);
	$n2a=mysql_num_rows($r2a);
	echo "  <td> ".$n2a."</td>";

	$s2="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '44' ";
	$r2=mysql_query($s2);
	$n2=mysql_num_rows($r2);
	echo "  <td> ".$n2."</td>";

	$s4a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '45' ";
	$r4a=mysql_query($s4a);
	$n4a=mysql_num_rows($r4a);
	echo "  <td> ".$n4a."</td>";

	$s4="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '46' ";
	$r4=mysql_query($s4);
	$n4=mysql_num_rows($r4);
	echo "  <td> ".$n4."</td>";	
	
	$s5a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '47' ";
	$r5a=mysql_query($s5a);
	$n5a=mysql_num_rows($r5a);
	echo "  <td> ".$n5a."</td>";
	
	
	$s5="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '48' ";
	$r5=mysql_query($s5);
	$n5=mysql_num_rows($r5);
	echo "  <td> ".$n5."</td>";	
	
	$s53="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '49' ";
	$r53=mysql_query($s53);
	$n53=mysql_num_rows($r53);
	echo "  <td> ".$n53."</td>";
	
	$s6="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '50' ";
	$r6=mysql_query($s6);
	$n6=mysql_num_rows($r6);
	echo "  <td> ".$n6."</td>";	
	
	$s6a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '51' ";
	$r6a=mysql_query($s6a);
	$n6a=mysql_num_rows($r6a);
	echo "  <td> ".$n6a."</td>";
	
	
	$s7="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '52' ";
	$r7=mysql_query($s7);
	$n7=mysql_num_rows($r7);
	echo "  <td> ".$n7."</td>";	
	
	$s7a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '53' ";
	$r7a=mysql_query($s7a);
	$n7a=mysql_num_rows($r7a);
	echo "  <td> ".$n7a."</td>";
	
	$s8="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '54' ";
	$r8=mysql_query($s8);
	$n8=mysql_num_rows($r8);
	echo "  <td> ".$n8."</td>";
	
	
	$s8a="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '55' ";
	$r8a=mysql_query($s8a);
	$n8a=mysql_num_rows($r8a);
	echo "  <td> ".$n8a."</td>";
		
	
	$sm="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '56' ";
	$rm=mysql_query($sm);
	$nm=mysql_num_rows($rm);
	echo "  <td> ".$nm."</td>";	
	
	$sma="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '57' ";
	$rma=mysql_query($sma);
	$nma=mysql_num_rows($rma);
	echo "  <td> ".$nma."</td>";
	
	$xc="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '58' ";
	$xf=mysql_query($xc);
	$bv=mysql_num_rows($xf);
	echo "  <td> ".$bv."</td>";
	
	$xca="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '59' ";
	$xfa=mysql_query($xca);
	$bva=mysql_num_rows($xfa);
	echo "  <td> ".$bva."</td>";
		
	
	$fg="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '60' ";
	$gr=mysql_query($fg);
	$tr=mysql_num_rows($gr);
	echo "  <td> ".$tr."</td>";	
	
	$fga="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '61' ";
	$gra=mysql_query($fga);
	$tra=mysql_num_rows($gra);
	echo "  <td> ".$tra."</td>";	
	
	
	$ju="Select ID From tallaje where IDProducto ='".$idep."' and TallaFinal = '62' ";
	$ui=mysql_query($ju);
	$li=mysql_num_rows($ui);
	echo "  <td> ".$li."</td>";	
	
	
	$sqql3="Select * From tallaje where IDProducto ='".$idep."' and TallaFinal = '63' ";
	$rqqt3=mysql_query($sqql3);
	$numqq3=mysql_num_rows($rqqt3);
	echo "  <td> ".$numqq3."</td>";
	
	$q1="Select * From tallaje where IDProducto ='".$idep."' and TallaFinal = '64' ";
	$r1=mysql_query($q1);
	$w1=mysql_num_rows($r1);
	echo "  <td> ".$w1."</td>";
	
	$q2="Select * From tallaje where IDProducto ='".$idep."' and TallaFinal = '65' ";
	$r2=mysql_query($q2);
	$w2=mysql_num_rows($r2);
	echo "  <td> ".$w2."</td>";
	
	$q3="Select * From tallaje where IDProducto ='".$idep."' and TallaFinal = '66' ";
	$r3=mysql_query($q3);
	$w3=mysql_num_rows($r3);
	echo "  <td> ".$w3."</td>";
	
	$q4="Select * From tallaje where IDProducto ='".$idep."' and TallaFinal = '67' ";
	$r4=mysql_query($q4);
	$w4=mysql_num_rows($r4);
	echo "  <td> ".$w4."</td>";
	
	$kj="Select * From tallaje where IDProducto ='".$idep."' and TallaFinal = '68' ";
	$ku=mysql_query($kj);
	$ki=mysql_num_rows($ku);
	echo "  <td> ".$ki."</td>";
	
	
	
	echo "</tr>";

}
?>

</table>





</body>
</html>
<?php 
 include'pie.php';
}
else
{session_destroy();
 header("Location: intranet.php");}
}


?>