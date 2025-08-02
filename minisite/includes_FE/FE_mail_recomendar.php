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
				    <td><blockquote><font size="2" face="Arial, Helvetica, sans-serif">
					<? echo $_POST['nombreamigo']; ?>, <? echo $_POST['sunombre']; ?> te recomienda un art&iacute;culo del site de Leonel Fernandez!<br>
					<br>
					Comentario<br>
					<br> 
					<br />
					<a href="<?php echo $link; ?>"><strong><?php echo $link; ?></strong></a><br />
<br />
				          <strong>-------------------------------------------------------------------------------------------------------------</strong><br />
			          
					  </font>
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