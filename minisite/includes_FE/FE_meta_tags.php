<?php
// metatags, hojas de estilo, javascript, etc.
?>
<meta http-equiv="Content-Type" content="text/html; charset=<?php echo charset ?>" />
<meta name="description" content="<? if(defined('description')){echo description;}else{echo "";} ?>" />
<meta name="keywords" content="<? if(defined('keywords')){echo keywords;}else{echo "";} ?>" />
<meta http-equiv="revisit-after" content="1 days" />
<link rel="stylesheet" type="text/css" href="../style/FE_style.css" media="screen" />
<script language="javascript" src="../componentes/cal.js" type="text/javascript"></script>
<? include("../componentes/funciones_lenguaje.js.php") ?>
<script language="javascript" src="../componentes/funciones_FE.js" type="text/javascript"></script>
<script language="javascript" src="../componentes/embedmedia.js" type="text/javascript"></script>
<script type="text/javascript" language="javascript" src="../componentes/XHConn.js"></script>

<!--[if IE]>
<script type="text/javascript" src="../componentes/png.js"></script>
<![endif]-->