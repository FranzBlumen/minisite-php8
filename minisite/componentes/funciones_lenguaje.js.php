<script language="javascript" type="text/javascript">
<!--

document.formatoFechaCalendario = '<? echo formatoFechaCalendario ?>';
document.formatoFecha = '<? echo formatoFecha ?>';

document.enero = '<?php echo enero ?>';
document.febrero = '<?php echo febrero ?>';
document.marzo = '<?php echo marzo ?>';
document.abril = '<?php echo abril ?>';
document.mayo = '<?php echo mayo ?>';
document.junio = '<?php echo junio ?>';
document.julio = '<?php echo julio ?>';
document.agosto = '<?php echo agosto ?>';
document.septiembre = '<?php echo septiembre ?>';
document.octubre = '<?php echo octubre ?>';
document.noviembre = '<?php echo noviembre ?>';
document.diciembre = '<?php echo diciembre ?>';

document.domingo = '<?php echo domingo ?>';
document.lunes = '<?php echo lunes ?>';
document.martes = '<?php echo martes ?>';
document.miercoles = '<?php echo miercoles ?>';
document.jueves = '<?php echo jueves ?>';
document.viernes = '<?php echo viernes ?>';
document.sabado = '<?php echo sabado ?>';

document.tex_cerrar = '<?php echo tex_cerrar ?>';
document.tex_borrar = '<?php echo tex_borrar ?>';

document.msg_valid_debeSerFecha = '<?php echo msg_valid_debeSerFecha ?>';
document.msg_valid_debeSerEmail = '<?php echo msg_valid_debeSerEmail ?>';
document.msg_valid_passDebeSerIguales = '<?php echo msg_valid_passDebeSerIguales ?>';
document.msg_valid_debeSerNumero = '<?php echo msg_valid_debeSerNumero ?>';
document.msg_valid_debeSerNumeroEnt = '<?php echo msg_valid_debeSerNumeroEnt ?>';
document.tex_y = '<?php echo tex_y ?>';
document.msg_valid_obligatorio = '<?php echo msg_valid_obligatorio ?>';
document.msg_valid_ocurrieronErrores = '<?php echo msg_valid_ocurrieronErrores ?>';

function agregarFAV(){ 
   if ((navigator.appName=="Microsoft Internet Explorer") && (parseInt(navigator.appVersion)>=4)) { 
      var url="<?php echo BASEURLEDITOR; ?>"; 
      var titulo="<?php echo tit_pagina ?>"; 
      window.external.AddFavorite(url,titulo); 
   } 
   else { 
      if(navigator.appName == "Netscape") 
         alert ("Press Crtl+D to add this site to Bookmarks"); 
   } 
} 

//-->
</script>