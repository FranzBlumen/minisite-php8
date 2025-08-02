<? 
require_once('include_comun.php'); 
$downloads=$oCont->getDownLoads();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Downloads</title>
<link href="site.css" rel="stylesheet" type="text/css" />
<!--[if lt IE 7]>
<link href="IE6.css" rel="stylesheet" type="text/css" />
<script defer type="text/javascript" src="pngfix.js"></script>
<![endif]-->
</head>

<body>

<div id="header">
  <div id="header-l">
    <object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,0,0" width="117" height="109">
      <param name="flash_component" value="ImageViewer.swc" />
      <param name="movie" value="images/logo.swf" />
      <param name="quality" value="high" />
      <param name="FlashVars" value="flashlet={imageLinkTarget:'_blank',captionFont:'Verdana',titleFont:'Verdana',showControls:true,frameShow:false,slideDelay:5,captionSize:10,captionColor:#333333,titleSize:10,transitionsType:'Random',titleColor:#333333,slideAutoPlay:false,imageURLs:['img1.jpg','img2.jpg','img3.jpg'],slideLoop:false,frameThickness:2,imageLinks:['http://macromedia.com/','http://macromedia.com/','http://macromedia.com/'],frameColor:#333333,bgColor:#FFFFFF,imageCaptions:[]}" />
      <embed src="images/logo.swf" quality="high" flashvars="flashlet={imageLinkTarget:'_blank',captionFont:'Verdana',titleFont:'Verdana',showControls:true,frameShow:false,slideDelay:5,captionSize:10,captionColor:#333333,titleSize:10,transitionsType:'Random',titleColor:#333333,slideAutoPlay:false,imageURLs:['img1.jpg','img2.jpg','img3.jpg'],slideLoop:false,frameThickness:2,imageLinks:['http://macromedia.com/','http://macromedia.com/','http://macromedia.com/'],frameColor:#333333,bgColor:#FFFFFF,imageCaptions:[]}" pluginspage="http://www.macromedia.com/shockwave/download/index.cgi?P1_Prod_Version=ShockwaveFlash" type="application/x-shockwave-flash" width="117" height="109"> </embed>
    </object>
  </div>
  <div id="header-r">
  		
		<div id="menu" style="width:300px">
			<? foreach($aMenuIdioma as $item){ ?>
        <div id="menu-i-lang"><a href="<? echo $item['link']; ?>"><? echo $item['texto']; ?></a> </div>	
        <? } ?>					
		</div>
		
		<div id="bar-m-rsrch"></div>
		
		<div id="menu">
			<? foreach($aMenu as $item){ ?>
			<div id="menu-i"><a href="<? echo $item['link']; ?>"><? echo $item['texto']; ?></a> </div>	
        <? } ?>				
		</div>
  </div>
</div>
<div id="bar-rsrch"></div>

<div id="container">
  
  <div id="left2">
		<div id="box-left0"></div>
		<div id="box-left">
		<div id="box-l-tit-l"><img src="images/eng-t-downloads.gif" width="110" height="17" /></div>
		<div id="box-l-bar-dots"></div>
		<table width="556" border="0" cellspacing="0" cellpadding="0" style="margin-left:32px; *margin-left:0px;">
  
  
  <? foreach($downloads as $item){ ?>
  <tr>
    <td  width="18" height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td width="436" align="left" valign="top" class="td-list"><span class="td-tit2"><? echo $item['Nombre']; ?></span><br />
      <? echo $item['Descripcion']; ?></td>
    <td width="102" align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" />
    <? if(file_exists('../contenido/objetos/'.$item['PDF'])){ ?>
    <a href="../contenido/objetos/<? echo $item['PDF']; ?>" target="_blank"><img src="images/ico_pdf-t.gif" width="40" height="22" border="0" /></a>
    <? } ?>
    </td>
    </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
    </tr>
  <tr>
  
  <? } ?>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td height="14" align="right" valign="top"><img class="pad10" src="images/a-g.gif" width="13" height="12" /></td>
    <td align="left" valign="top" class="td-list"><span class="td-tit2">NOMBRE ENCUESTA</span><br />
      Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. Descripci&oacute;n encuesta. 
      Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa.</td>
    <td align="right" valign="top" class="td-list"><img class="pad10" src="images/ico-sep-t.gif" width="12" height="22" /><img src="images/ico_pdf-t.gif" width="40" height="22" /><img src="images/ico_print-t.gif" width="40" height="22" /></td>
  </tr>
  <tr>
    <td class="dots" height="14" colspan="3" align="right" valign="top">&nbsp;</td>
  </tr>
</table>
		</div>
  </div>
	
	
	<? include('panel_login.php'); ?>
	
    
</div>

<div id="bar-f"></div>
<div class="g11" id="footer">Newlink Research<br />
111 Brickell Ave. Suite 1350 Miami, FL 33131    T 305 532 7950    F 305 532 1845</div>
</body>
</html>
