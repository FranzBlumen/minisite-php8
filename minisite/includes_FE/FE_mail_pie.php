<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td style="padding:10px 5px 20px 5px"><font color="#666666" size="1" face="Verdana, Arial, Helvetica, sans-serif">
	<?php echo tex_copyright; ?> <strong><?php echo tit_pagina ?></strong> | <?php echo fra_derechos_reservados ?>
	<?php
	if(sys_telefono != "" || sys_telefono2 != ""){
	
	echo "<br />" . sys_telefono . " &nbsp; " . sys_telefono2; 
	
	}
	?>
	<br />
	<a href="mailto:<?php echo emailSistema; ?>" style="text-decoration:none;color:#666666 "><strong><?php echo emailSistema; ?></strong></a>
	</font></td>
  </tr>
</table>