<? 
require_once('include_comun.php'); 

$copete=$oCont->getCopete();
$encuestas=$oCont->getEncuestasPublicas();
$estudios=$oCont->getEstudios(3);
$noticias=$oCont->getNoticias(2);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Home</title>
<link href="site.css" rel="stylesheet" type="text/css" />

<link href="sitelan<? echo $idIdioma; ?>.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
body {margin:0; padding:0; text-align:center; background: url(images/h-bkg.jpg) repeat-x; background-color:#000}
-->
</style>
<!--[if lt IE 7]>
<link href="IE6.css" rel="stylesheet" type="text/css" />
<script defer type="text/javascript" src="pngfix.js"></script>
<![endif]-->

</head>

<body>

<div id="header" style="height:145px">
  <div id="header-l" style="height:110px">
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
			<!--<div id="menu-i-lang"><a href="index_es.php">SPANISH</a></div>
			<div id="menu-i-lang"><a href="index.php">ENGLISH</a></div>-->					
		</div>
		
		<div id="bar-m-rsrch"></div>
		
		<div id="menu">
        <? foreach($aMenu as $item){ ?>
			<div id="menu-i"><a href="<? echo $item['link']; ?>"><? echo $item['texto']; ?></a> </div>	
        <? } ?>	
       		<!-- <div id="menu-i"><a href="index.php">HOME</a></div>
			<div id="menu-i"><a href="index.php">ABOUT US</a> </div>
			<div id="menu-i"><a href="index.php">DOWNLOADS</a></div>
			<div id="menu-i"><a href="index.php">REGISTER</a></div>
			<div id="menu-i"><a href="contacto.php">CONTACT</a></div>
	  	  	<div id="menu-i"><a href="index.php">SIGN OUT</a></div>	-->
		</div>
  </div>
</div>

<div id="container">
  <object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,0,0" width="965" height="262">
    <param name="flash_component" value="ImageViewer.swc" />
    <param name="movie" value="../contenido/objetos/<? echo $copete['SWF']; ?>" />
    <param name="quality" value="high" />
    <param name="FlashVars" value="flashlet={imageLinkTarget:'_blank',captionFont:'Verdana',titleFont:'Verdana',showControls:true,frameShow:false,slideDelay:5,captionSize:10,captionColor:#333333,titleSize:10,transitionsType:'Random',titleColor:#333333,slideAutoPlay:false,imageURLs:['img1.jpg','img2.jpg','img3.jpg'],slideLoop:false,frameThickness:2,imageLinks:['http://macromedia.com/','http://macromedia.com/','http://macromedia.com/'],frameColor:#333333,bgColor:#FFFFFF,imageCaptions:[]}" />
    <embed src="../contenido/objetos/<? echo $copete['SWF']; ?>" quality="high" flashvars="flashlet={imageLinkTarget:'_blank',captionFont:'Verdana',titleFont:'Verdana',showControls:true,frameShow:false,slideDelay:5,captionSize:10,captionColor:#333333,titleSize:10,transitionsType:'Random',titleColor:#333333,slideAutoPlay:false,imageURLs:['img1.jpg','img2.jpg','img3.jpg'],slideLoop:false,frameThickness:2,imageLinks:['http://macromedia.com/','http://macromedia.com/','http://macromedia.com/'],frameColor:#333333,bgColor:#FFFFFF,imageCaptions:[]}" pluginspage="http://www.macromedia.com/shockwave/download/index.cgi?P1_Prod_Version=ShockwaveFlash" type="application/x-shockwave-flash" width="965" height="262"> </embed>
  </object>
</div>

<div id="container">
  
  <div id="left2">
		<div id="h-box-left0"></div>
	<div id="h-box-left">
	<div id="box-l-tit-l"><img src="images/lan<? echo $idIdioma; ?>/t-encuestas.gif"  /></div>
	
	<div id="box-l-txt">
	    <span class="w11"><? echo $copete['CopeteUltimasEncuestas']; ?></span>
		<div id="box-l-txt-1" style="margin-top:10px">
			<table width="254" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="74" height="22" valign="top">
    <? if(isset($encuestas[0])){ ?>
    <img class="pad10" src="images/f-58x64.jpg" width="58" height="64" />
    <? }else{ echo '&nbsp;'; } ?>
    </td>
    <td width="180" valign="top">
    <? if(isset($encuestas[0])){ ?>
    <span class="w11">+</span><span class="td-tit2"> <? echo $encuestas[0]['encuestas_nombre']; ?></span> 
    <span class="td-list"><br />
<span class="h-g11"><? echo $encuestas[0]['encuestas_descripcion']; ?></span>
    <? }else{ echo '&nbsp;'; } ?>
            </td>
  </tr>
  <tr>
    <td height="22">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="22" valign="top">
    <? if(isset($encuestas[1])){ ?>
    <img class="pad10" src="images/f-58x64.jpg" width="58" height="64" />
    <? }else{ echo '&nbsp;'; } ?>
    </td>
    <td valign="top">
     <? if(isset($encuestas[1])){ ?>
    <span class="w11">+</span><span class="td-tit2"> <? echo $encuestas[1]['encuestas_nombre']; ?></span> <span class="td-list"><br />
        <span class="h-g11"><? echo $encuestas[1]['encuestas_descripcion']; ?> </span>
    <? }else{ echo '&nbsp;'; } ?> 
    </td>
  </tr>
  <tr>
    <td height="22">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
		</div>
		
		<div id="box-l-txt-2" style="margin-top:10px">
			<table width="254" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="74" height="22" valign="top">
    <? if(isset($encuestas[2])){ ?>
    <img class="pad10" src="images/f-58x64.jpg" width="58" height="64" />
    <? }else{ echo '&nbsp;'; } ?>
    </td>
    <td width="180" valign="top">
    <? if(isset($encuestas[2])){ ?>
    <span class="w11">+</span><span class="td-tit2"> <? echo $encuestas[2]['encuestas_nombre']; ?></span> <span class="td-list"><br />
			<span class="h-g11"><? echo $encuestas[2]['encuestas_descripcion']; ?></span>
    <? }else{ echo '&nbsp;'; } ?> 
            </td>
  </tr>
  <tr>
    <td height="22">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td height="22" valign="top">
    <? if(isset($encuestas[3])){ ?>
    <img class="pad10" src="images/f-58x64.jpg" width="58" height="64" />
    <? }else{ echo '&nbsp;'; } ?>
    </td>
    <td valign="top">
    <? if(isset($encuestas[3])){ ?>
    <span class="w11">+</span><span class="td-tit2"> <? echo $encuestas[3]['encuestas_nombre']; ?></span> <span class="td-list"><br />
        <span class="h-g11"><? echo $encuestas[3]['encuestas_descripcion']; ?> </span>
    <? }else{ echo '&nbsp;'; } ?> 
        </td>
  </tr>
  <tr>
    <td height="22">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
		</div>
	</div>
	
	<div id="box-l-tit-l" style="clear:both"><img src="images/lan<? echo $idIdioma; ?>/t-estudios.gif" /></div>
	<div id="box-l-txt" style="clear:both">
		
        <? foreach($estudios as $item){ ?>
        <div id="box-l-txt-a" style="padding-right:10px;">
			<span class="td-tit2"><? echo $item['Titulo']; ?></span> 
            <span class="td-list"><br />
			<span class="h-g11"><? echo $item['Contenido']; ?>
			</span><br />
		</div>
        <? } ?>
		<!--<div id="box-l-txt-b">
			<span class="td-tit2">SUBTITULO</span> <span class="td-list"><br />
			<span class="h-g11">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus.
			Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque.<br />
			Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus.
			Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque.
			</span><br />
		</div>
		<div id="box-l-txt-c">
			<span class="td-tit2">SUBTITULO</span> <span class="td-list"><br />
			<span class="h-g11">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus.
			Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque.<br />
			Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus.
			Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque.
			</span><br />
		</div>-->
		
	</div>
	  
	  
	  <div style="clear:both; height:5px"></div>
		
	</div>
  </div>
	
	
	<? include('panel_login.php'); ?>
	<div id="right2">
		<div id="h-box-right0"></div>
	  	<div id="h-box-right">
		<div id="box-r-tit"><img src="images/lan<? echo $idIdioma; ?>/t-noticias.gif"  /></div>
		<div id="h-box-r-bar-dots"></div>
		
        <? foreach($noticias as $item){ ?>
        <div id="box-r-txt">
		<span class="td-tit2"><? echo $item['Titulo']; ?></span> <span class="td-list"><br />
				<span class="h-g11"><? echo $item['Contenido']; ?></span><br />
		</div>
		<div id="h-box-r-bar-dots"></div>
      <? } ?>   
        
		<!--<div id="box-r-txt">
		<span class="td-tit2">SUBTITULO</span> <span class="td-list"><br />
				<span class="h-g11">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque. liquam vulputate facilisis sem. Nam condimentum, nisl ut mattis elementum.</span><br />
		</div>
		<div id="h-box-r-bar-dots"></div>-->
        
        
        
		</div>
	</div>
	
</div>


<div id="container" style="margin-top:20px; clear:both">
	<div id="h-bar-f"></div>
	<div class="h-g11" id="footer">Newlink Research<br />
111 Brickell Ave. Suite 1350 Miami, FL 33131    T 305 532 7950    F 305 532 1845</div>
</div>


</body>
</html>
