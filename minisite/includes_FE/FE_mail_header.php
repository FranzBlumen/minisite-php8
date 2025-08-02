<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="center"><?php
	
	$baseURL = dirname($_SERVER['PHP_SELF']);
	$baseURL = ereg_replace("/system", "/", $baseURL);
	$baseURL = ereg_replace("/control", "/", $baseURL);
	
	if(is_file("../images/mail_top.jpg") || is_file("../images/mail_top.gif")){
	
		if(is_file("../images/mail_top.jpg")){
			$urlImage = "http://".$_SERVER['HTTP_HOST'].$baseURL."images/mail_top.jpg";
		}else{
			$urlImage = "http://".$_SERVER['HTTP_HOST'].$baseURL."images/mail_top.gif";
		}
	
	?><a href="http://<?php echo $_SERVER['HTTP_HOST'].$baseURL; ?>"><img src="<?php echo $urlImage; ?>" alt="" border="0" /></a><?php
	
	}else{
	
	?><font color="#666666" size="6" face="Verdana, Arial, Helvetica, sans-serif"><strong><?php echo tit_pagina; ?></strong></font><?php
	
	}
	
	?></td>
  </tr>
</table>