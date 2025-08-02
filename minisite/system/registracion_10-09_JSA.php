<? 
require_once('include_comun.php'); 

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Registraci&oacute;n</title>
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
		<div id="box-l-tit-l"><img src="images/lan<? echo $idIdioma; ?>/t-registracion.gif" /></div>
		<div id="box-l-bar-dots"></div>
		<div class="orang12b" id="box-l-tit-la"><? echo tex_subtitulo_reg; ?></div>
		<div id="box-l-bar-dots"></div>
		<table width="556" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" class="td-izq"><? echo tex_email; ?>:</td>
    <td width="356" align="left"><input name="email" class="box" id="e-Mail" value="" size="25" tabindex="3" type="text"> 
      <span class="orang18">*</span> </td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_usuario; ?>:</td>
    <td align="left"><input name="user" class="box" id="Usuario" value="" size="25" tabindex="4" type="text" />
        <span class="orang18">*</span> </td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_pass; ?>:</td>
    <td align="left"><input name="pass" class="box" id="Contraseña" value="" size="25" tabindex="5" type="password" />
        <span class="orang18">*</span> </td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_retipee_pass; ?>: </td>
    <td align="left"><input name="rpass" class="box" id="rContrase&ntilde;a" value="" size="25" tabindex="5" type="password" />
        <span class="orang18">*</span> </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>

		<div class="orang12b" id="box-l-tit-la"><? echo tex_datosPersonales; ?> </div>
		<div id="box-l-bar-dots"></div>
		<table width="556" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="right" class="td-izq"><? echo tex_empresa; ?>:</td>
    <td width="356" align="left"><input name="campo_0_0" class="box" id="Empresa" value="" size="30" maxlength="250" tabindex="6" type="text"> 
      <span class="orang18">*</span> </td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_direccion; ?> 1:</td>
    <td align="left"><input name="campo_0_1" class="box" id="Dirección_1" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_direccion; ?> 2:</td>
    <td align="left"><input name="campo_0_2" class="box" id="Dirección_2" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_ciudad; ?>:</td>
    <td align="left"><input name="campo_0_3" class="box" id="Ciudad" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_cp; ?>:</td>
    <td align="left"><input name="campo_0_4" class="box" id="Cod.Postal" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_provincia; ?>:</td>
    <td align="left"><input name="campo_0_5" class="box" id="Provincia" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_pais; ?>:</td>
    <td align="left"><input name="campo_0_6" class="box" id="País" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_nombre; ?>:</td>
    <td align="left"><input name="campo_0_7" class="box" id="Contacto_-_Nombre" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_apellido; ?>:</td>
    <td align="left"><input name="campo_0_8" class="box" id="Contacto_-_Apellido" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_cargo; ?>:</td>
    <td align="left"><input name="campo_0_9" class="box" id="Contacto_-_Cargo" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><? echo tex_telefono; ?>:</td>
    <td align="left"><input name="campo_0_10" class="box" id="Contacto_-_Teléfono" value="" size="30" maxlength="250" tabindex="6" type="text"></td>
  </tr>
  <tr>
    <td align="right">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
  <tr>
    <td align="right" class="td-izq"><span class="orang18">*</span><? echo tex_camposObligatorios; ?> </td>
    <td align="left"><table width="240" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="214" height="22" align="right"><span class="g12b"><? echo tex_aceptar; ?></span></td>
    <td width="22" align="right"><img src="images/a-g.gif" width="13" height="12" /></td>
  </tr>
  
</table></td>
  </tr>
  
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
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
