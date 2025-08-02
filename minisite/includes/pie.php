<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="40" align="center" class="status"><? echo tex_copyright; ?> <strong><? echo tit_pagina ?></strong> | <? echo fra_derechos_reservados ?>
	<? 
	
	$sys_power = sys_power;
	if(!empty($sys_power)){ 
	
	?><br><? echo fra_powered_by ?> <a href="http://<? echo sys_power_web ?>" target="_blank" class="accion"><? echo sys_power ?></a><? 
	
	} // fin si esta definido sys_power 
	
	?></td>
  </tr>
</table>
<?php
//////////////// si hay mensaje de error, ocultar menuSelects
/////////////////////////////////////////////////////////////
if((isset($_GET["msg"]) && $_GET["msg"] != "") || (isset($_GET["msgx"]) && $_GET["msgx"] != "")){

?>
<script language="javascript1.2">ocultarSelect();</script>
<?php

}

$conn->Close();
?>