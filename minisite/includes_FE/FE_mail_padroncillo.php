<?php

ob_start ();

?><table width="550" border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td width="100%" align="center" valign="top"><?php include("../includes_FE/FE_mail_header.php"); ?></td>
  </tr>
  <tr> 
    <td align="center" valign="top"><table width="95%" border="0" cellpadding="0" cellspacing="0">
				  <tr>
				  	<td>&nbsp;</td>
				  </tr>
				  <tr>
				    <td><blockquote><font size="2" face="Arial, Helvetica, sans-serif"><?php 
						  
						  echo $mensaje;
				        
 						?></font>
						</blockquote>
				    </td>
		</tr>
					<tr>
				  		<td>&nbsp;</td>
				    </tr>
				</table></td>
  </tr>
  <tr>
    <td align="center" valign="top"><?php include("../includes_FE/FE_mail_pie.php"); ?></td>
  </tr>
</table><?php

$buffer = ob_get_contents();
ob_end_clean ();


//echo $buffer;

?>