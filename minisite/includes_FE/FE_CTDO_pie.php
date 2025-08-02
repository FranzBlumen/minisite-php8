<?php
function FE_pie(){
	
	global $conn;




$mailantispam = split("@", emailSistema);

?><div class="pie">Portal <strong><?php echo tit_pagina ?></strong><br /><?php echo fra_derechos_reservados ?><?php
/*
$calle = sys_calle;
if(!empty($calle)){

	echo sys_calle . " " . sys_nro . " - " . sys_piso . " " . sys_depto;
	?><br /><?php

}
$sys_ciudad = sys_ciudad;
$sys_provincia = sys_provincia;
$sys_pais = sys_pais;
if(!empty($sys_ciudad) || !empty($sys_provincia) || !empty($sys_pais)){

	echo sys_ciudad . " (" . sys_codpostal . ") - " . sys_provincia . " " . sys_pais;
	?><br /><?php

}
$sys_telefono = sys_telefono;
if(!empty($sys_telefono)){

	echo sys_telefono . " - " . sys_telefono2 . "&nbsp;"; 

}

	?><script language="javascript" type="text/javascript">mailAntiSpam('<?php echo $mailantispam[0]; ?>','<?php echo $mailantispam[1]; ?>')</script><?php 
	?><br /><?php

$power = sys_power;
if(!empty($power)){ 

	echo fra_powered_by ?> <a href="http://<?php echo sys_power_web ?>" target="_blank"><?php echo sys_power ?></a><?php 

} // fin si esta definido sys_power 
*/
?></div><?php



} /// fin funcion


?>