<?
include("../../componentes/funciones.php");

if(!empty($_GET['titulo'])){
	$titVentana = urldecode($_GET['titulo']);
}else{
	$titVentana = "Control";
}
?>
<html>
<head>
<script language="javascript" src="../../componentes/embedmedia.js" type="text/javascript"></script>
<title><?php echo $titVentana; ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="middle"><a href="javascript:window.close(this);"><?
	
	
	$paramTagImg = array();
	$paramTagImg['src'] = "../" . $_GET['imagen'];
	$size_img = @getimagesize($paramTagImg['src']);
	if(empty($size_img[0])){
		$size_img[0] = 320;
		$size_img[1] = 240;
	}
	$paramTagImg['width'] = $size_img[0];
	$paramTagImg['height'] = $size_img[1];
	
	echo tagIMG($paramTagImg);
	
	
	?></a></td>
  </tr>
</table>
</body>
</html>
