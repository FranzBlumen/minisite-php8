<?php
$ruta='configLinks/config.Link.txt';
$fp=fopen($ruta,"rb");
$string=fread($fp,filesize($ruta));
fclose($fp);

$aData=explode('|',$string); 
?>
<table width="100%" border="0" cellspacing="4" cellpadding="0">
  <tr>
    <td align="center"><a href="<? echo $aData[0]; ?>" class="idioma"><img src="../images/share_myspace.jpg" width="73" height="37" border="0"></a></td>
    <td align="center"><a href="<? echo $aData[1]; ?>" class="idioma"><img src="../images/share_facebook.jpg" width="73" height="37" border="0"></a></td>
    <td align="center"><a href="<? echo $aData[2]; ?>" class="idioma"><img src="../images/share_youtube.jpg" width="73" height="37" border="0"></a></td>
    <td align="center"><a href="<? echo $aData[3]; ?>" class="idioma"><img src="../images/share_flickr.jpg" width="73" height="37" border="0"></a></td>
    <td align="center"><a href="<? echo $aData[4]; ?>" class="idioma"><img src="../images/share_hi5.jpg" width="73" height="37" border="0"></a></td>
    <td align="center"><a href="invitacion.php" class="idioma"><img src="../images/share_msn.jpg" width="73" height="37" border="0"></a></td>
    <td align="center" nowrap class="idioma"><strong>Env&iacute;a esta pagina a tus amigos</strong></td>
  </tr>
  <tr>
    <td align="center"><a href="<? echo $aData[0]; ?>" class="idioma">MySpace</a></td>
    <td align="center"><a href="<? echo $aData[1]; ?>" class="idioma">Facebook</a></td>
    <td align="center"><a href="<? echo $aData[2]; ?>" class="idioma">YouTube</a></td>
    <td align="center"><a href="<? echo $aData[3]; ?>" class="idioma">Flickr</a></td>
    <td align="center"><a href="<? echo $aData[4]; ?>" class="idioma">hi5</a></td>
    <td align="center">&nbsp;</td>
    <td align="center">&nbsp;</td>
  </tr>
</table>
