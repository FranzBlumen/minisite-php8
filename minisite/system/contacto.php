<? 
require_once('include_comun.php');

$arrayContacto=$oCont->getContactos(); 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Contact</title>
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
	  <div id="box-l-tit-l"><img src="images/lan<? echo $idIdioma; ?>/t-contacto.gif" width="84" height="17" /></div>
		<div id="box-l-bar-dots"></div>
		
		<div id="box-l-txt">
			<div id="box-l-txt-1">
				
                <div id="box-l-txt-foto"><img src="../contenido/objetos/<? echo $arrayContacto[0]['Imagen']; ?>" alt="<? echo $arrayContacto[0]['Pais']; ?>" /></div>
				<span class="o11b"><? echo $arrayContacto[0]['Pais']; ?></span>
				<span class="td-list"><br />
				<? echo nl2br($arrayContacto[0]['Contacto']); ?><br />

				<div id="box-l-txt-foto"><img src="../contenido/objetos/<? echo $arrayContacto[1]['Imagen']; ?>" alt="<? echo $arrayContacto[1]['Pais']; ?>" /></div>
				<span class="o11b"><? echo $arrayContacto[1]['Pais']; ?></span>
				<span class="td-list"><br />
				<? echo nl2br($arrayContacto[1]['Contacto']); ?><br />
			</div>
			
			<div id="box-l-txt-2">
						<div id="box-l-txt-foto"><img src="../contenido/objetos/<? echo $arrayContacto[2]['Imagen']; ?>" alt="<? echo $arrayContacto[2]['Pais']; ?>" /></div>
				<span class="o11b"><? echo $arrayContacto[2]['Pais']; ?></span>
				<span class="td-list"><br />
				<? echo nl2br($arrayContacto[2]['Contacto']); ?><br />

				<div id="box-l-txt-foto"><img src="../contenido/objetos/<? echo $arrayContacto[3]['Imagen']; ?>" alt="<? echo $arrayContacto[3]['Pais']; ?>" /></div>
				<span class="o11b"><? echo $arrayContacto[3]['Pais']; ?></span>
				<span class="td-list"><br />
				<? echo nl2br($arrayContacto[3]['Contacto']); ?><br />
			</div>

		</div>
		
		<div style="clear:both; height:5px"></div>
		
	</div>
  </div>
	
	
	<? include('panel_login.php'); ?>
	
    
</div>

<div id="bar-f"></div>
<div class="g11" id="footer">Newlink Research<br />
111 Brickell Ave. Suite 1350 Miami, FL 33131    T 305 532 7950    F 305 532 1845</div>
</body>
</html>
