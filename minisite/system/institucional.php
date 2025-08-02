<? 
require_once('include_comun.php'); 
$arrayDatos=$oCont->getDatosQuienesSomos();
$arrayDatosDer=$oCont->getDatosTituloDerecha();
$arrayDatosQuienes=$oCont->getEncabezadoQuienesSomos();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>About Us</title>
<link href="site.css" rel="stylesheet" type="text/css" />
<link href="sitelan<? echo $idIdioma; ?>.css" rel="stylesheet" type="text/css" />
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
	
	  <div id="i-box-l-txt">
			<div id="box-l-txt-1">
				<div id="box-l-txt-foto"><img src="../contenido/objetos/<? echo $arrayDatosQuienes['Imagen']; ?>" alt="Sobre nosotros" /></div>
			  <br />
			</div>
			
		  <div class="g11" id="i-box-l-txt-2" style="height:200px;"><img src="images/lan<? echo $idIdioma; ?>/t-sobrenosotros.gif" alt="Sobre Nosotros"  /><br />
          <? if(trim($arrayDatosQuienes['Texto1'])!=''){ ?>
		    <br /><? echo $arrayDatosQuienes['Texto1']; ?><br />
          	<div id="i-box-r-bar-dots"></div>
            	<? if(trim($arrayDatosQuienes['Texto2'])!=''){ ?>
					<? echo $arrayDatosQuienes['Texto2']; ?><br />
                    <div id="i-box-r-bar-dots"></div>
                    <? if(trim($arrayDatosQuienes['Texto3'])!=''){ ?>
						<? echo $arrayDatosQuienes['Texto3']; ?><br />
                        <div id="i-box-r-bar-dots"></div>
                     <? } ?>
                <? } ?>
           <? } ?>
	    </div>
					
	  </div>
		
		 <div id="box-l-txt" style="clear:both;">
<img src="images/lan<? echo $idIdioma; ?>/t-mision.gif" alt="Nuestra Misi&oacute;n" class="mar30" /><br />
				<span class="td-tit2"><? echo $arrayDatos[0]['Subtitulo']; ?></span> <span class="td-list"><br />
				<span class="g11"><? echo $arrayDatos[0]['Texto']; ?></span><br />
				
<img src="images/lan<? echo $idIdioma; ?>/t-vision.gif" alt="Nuestra Misi&oacute;n" class="mar30" /><br />
				<span class="td-tit2"><? echo $arrayDatos[1]['Subtitulo']; ?></span> <span class="td-list"><br />
				<span class="g11"><? echo $arrayDatos[1]['Texto']; ?></span><br />
				
<img src="images/lan<? echo $idIdioma; ?>/t-valores.gif" alt="Nuestra Misi&oacute;n" class="mar30" /><br />
				<span class="td-tit2"><? echo $arrayDatos[2]['Subtitulo']; ?></span> <span class="td-list"><br />
				<span class="g11"><? echo $arrayDatos[2]['Texto']; ?></span><br />
				
	  </div>
			
	  <div style="clear:both; height:5px"></div>
		
	</div>
  </div>
	
	
	<? include('panel_login.php'); ?>
		
	<div id="right2">
		<div id="box-right0"></div>
	  	<div id="box-right">
		<div id="box-r-tit"><img src="images/lan<? echo $idIdioma; ?>/t-titulo.gif" /></div>
		<div id="box-r-bar-dots"></div>
		<div id="box-r-txt">
		<span class="td-tit2"><? echo $arrayDatosDer[0]['Subtitulo']; ?></span> <span class="td-list"><br />
				<span class="g11"><? echo $arrayDatosDer[0]['Texto']; ?></span><br />
		</div>
		
		</div>
	</div>
</div>

<div id="bar-f"></div>
<div class="g11" id="footer">Newlink Research<br />
111 Brickell Ave. Suite 1350 Miami, FL 33131    T 305 532 7950    F 305 532 1845</div>
</body>
</html>
