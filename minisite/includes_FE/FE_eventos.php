<?php
$tipoObj = preDB . "objetos.id_tipo = 4";

$_SESSION["dia_actual"] = date("d");
$_SESSION["mes_actual"] = date("m");
$_SESSION["year_actual"] = date("Y");

?>
<script language="javascript1.2" type="text/javascript">

var IE = document.all?true:false
if (!IE) document.captureEvents(Event.MOUSEMOVE)

function getMouseXY(e) {

  if (IE) { // grab the x-y pos.s if browser is IE
    tempX = event.clientX + document.body.scrollLeft
    tempY = event.clientY + document.body.scrollTop
  } else {  // grab the x-y pos.s if browser is NS
    tempX = e.pageX
    tempY = e.pageY
  }  
  if (tempX < 0){tempX = 0}
  if (tempY < 0){tempY = 0}  
  
  //document.Show.MouseX.value = tempX
  //document.Show.MouseY.value = tempY
  tempY=tempY-100;
  tempX=tempX-240;
  document.getElementById('ventanaEvento').style.top = tempY +'px';
  document.getElementById('ventanaEvento').style.left =tempX +'px';
 
  return true
}

document.onmousemove = getMouseXY;

function abrirEvento(valor){
	//alert(document.getElementById('ventanaEvento').style.top)
	document.getElementById('ventanaEvento').style.display = 'inline';
	document.getElementById('eventoNumeroDia').innerHTML = valor;
	document.getElementById('eventoTexto').innerHTML = document.getElementById(valor).value;
}

function cerrarEvento(){
	document.getElementById('ventanaEvento').style.display = 'none';
}
</script>
<div id="ventanaEvento">
  <table width="90%" border="0" cellspacing="2" cellpadding="0">
    <tr>
      <td width="6%" valign="top"><div id="eventoNumeroDia"></div></td>
      <td width="94%" valign="top"><div id="eventoTexto"></div></td>
    </tr>
  </table>
</div>
<div id="calendario">
        <table width="90%" border="0" align="center" cellpadding="0" cellspacing="0">
          <tr>
            <td>
         <div class="titulo_noticias" style="text-transform:uppercase;text-align:center;padding:7px;" id="calendarioTitulos"><?php echo Date_Calc::dateFormat($_SESSION["dia_actual"],$_SESSION["mes_actual"],$_SESSION["year_actual"],"%B %Y");  ?></div>
			 <div style="clear:both;">
				 <div id="celdaSemana2">do</div>
				 <div id="celdaSemana2">lu</div>
				 <div id="celdaSemana2">ma</div>
				 <div id="celdaSemana2">mi</div>
				 <div id="celdaSemana2">ju</div>
				 <div id="celdaSemana2">vi</div>
				 <div id="celdaSemana2">sa</div>
			</div>
        <?

$arrayEventosActuales = $arrEventos = array();

$rs = $conn->Execute("SELECT * FROM " . preDB . "objetos," . preDB . "objetos_traduccion WHERE " . preDB . "objetos.id_contenido = " . preDB . "objetos_traduccion.id_contenido AND " . preDB . "objetos_traduccion.id_ficha = 0 AND " . preDB . "objetos_traduccion.id_idioma = ".$id_traduccion." AND (".$tipoObj.") AND " . preDB . "objetos.activa = 1");
if($rs->RecordCount() > 0){
    while(!$rs->EOF){
        
        $arrDatos = split("\[_VSD_\]",$rs->fields['dato']);
        if(!empty($arrDatos[7])){
        $fechaEvento = split("-", $arrDatos[7]);
        $fechaEventoFin = split("-", $arrDatos[10]);
        
		$contenidoEvento = "<div class=\"copete_obj\">".$arrDatos[0]."</div><div class=\"parrafo\">".substr(strip_tags($arrDatos[1]),0,60)."</div>";
		
		if(($fechaEvento[0] == $_SESSION["year_actual"] && $fechaEvento[1] == $_SESSION["mes_actual"]) || (!empty($fechaEventoFin[0]) && $fechaEventoFin[0] == $_SESSION["year_actual"] && $fechaEventoFin[1] == $_SESSION["mes_actual"])){
            
            
            if(!empty($arrDatos[10])){
                if($arrDatos[10] < $arrDatos[7]){
                    $temp = $arrDatos[10];
                    $arrDatos[10] = $arrDatos[3];
                    $arrDatos[7] = $temp;
                }
                
                $fechaInicio = split("-", $arrDatos[7]);
                $fechaFin = split("-", $arrDatos[10]);
                $cantDias = Date_Calc::dateDiff($fechaInicio[2],$fechaInicio[1],$fechaInicio[0],$fechaFin[2],$fechaFin[1],$fechaFin[0]);
                
                if($fechaInicio[0] == $_SESSION["year_actual"] && $fechaInicio[1] == $_SESSION["mes_actual"]){
                
				if(!isset($arrayEventosActuales[$fechaInicio[2]])){
                    $arrayEventosActuales[$fechaInicio[2]] = 1;
					$arrEventos[$fechaInicio[2]] = $contenidoEvento;
                }else{
                    $arrayEventosActuales[$fechaInicio[2]] += 1;
					$arrEventos[$fechaInicio[2]] .= $contenidoEvento;
                }
                }
                $maniana = Date_Calc::nextDay($fechaInicio[2],$fechaInicio[1],$fechaInicio[0],"%Y-%m-%d");
                $maniana = split("-", $maniana);
                for($dd = 0; $dd < $cantDias; $dd++){

                    if($maniana[0] == $_SESSION["year_actual"] && $maniana[1] == $_SESSION["mes_actual"]){
                    if(!isset($arrayEventosActuales[$maniana[2]])){
                        $arrayEventosActuales[$maniana[2]] = 1;
						$arrEventos[$maniana[2]] = $contenidoEvento;
                    }else{
                        $arrayEventosActuales[$maniana[2]] += 1;
						$arrEventos[$maniana[2]] .= $contenidoEvento;
                    }
                    }
                    
                    $fechaManiana = Date_Calc::nextDay($maniana[2],$maniana[1],$maniana[0],"%Y-%m-%d");
                    $maniana = split("-", $fechaManiana);
                    
                    
                }
                
                
            }else{
                if(!isset($arrayEventosActuales[$fechaEvento[2]])){
                    $arrayEventosActuales[$fechaEvento[2]] = 1;
					$arrEventos[$fechaEvento[2]] = $contenidoEvento;
                }else{
                    $arrayEventosActuales[$fechaEvento[2]] += 1;
					$arrEventos[$fechaEvento[2]] .= $contenidoEvento;
                }
            }
            
            
            
        }
        }
        $rs->MoveNext();
    }
}
//print_r($arrayEventosActuales);

$array_mes = Date_Calc::getCalendarMonth($_SESSION["mes_actual"],$_SESSION["year_actual"],$format="%d-%m-%Y");
$cant_semanas = Date_Calc::weeksInMonth($_SESSION["mes_actual"],$_SESSION["year_actual"]);
$cant_dias = Date_Calc::daysInMonth($_SESSION["mes_actual"],$_SESSION["year_actual"]);
for ($rows = 0;$rows < ($cant_semanas);$rows++){

?><div style="clear:both;"><?php

    
    for ($cols = 0;$cols <= 6;$cols++){
    list( $a_dia, $a_mes, $a_year ) = split( '[/.-]', $array_mes[$rows][$cols]);
   ?> <div><?Php
    $celdaLinkEventosStyleHoy = $celdaLinkEventosStyle = $celdaLinkEventos = "";
    
	if(!empty($arrayEventosActuales[$a_dia])){
        $celdaLinkEventosStyle = " style=\"background-color:#f3f2f1;border:#f3f2f1 solid 1px;cursor:pointer;\"";
		$celdaLinkEventosStyleHoy = " style=\"cursor:pointer;\"";
		$celdaLinkEventos = " onmouseover=\"Javascript: abrirEvento('".$a_dia."');\" onmouseout=\"Javascript: cerrarEvento();\" onclick=\"Javascript: window.location='eventos_detalle.php?v=d&fecha=".Date_Calc::dateToDays($a_dia, $a_mes, $a_year).";'\"";
    }
    
    if($a_mes == $_SESSION["mes_actual"]){
    
	?><input name="<?php echo $a_dia; ?>" id="<?php echo $a_dia; ?>" type="hidden" value="<?php echo htmlentities($arrEventos[$a_dia]); ?>" /><?php
	
	if ($a_dia == date('d') AND $a_mes == date('m') AND $a_year == date('Y')){
    
	
	?><div id="celdaDiaHoy2"<?php echo $celdaLinkEventos ?><?php echo $celdaLinkEventosStyleHoy ?>><? echo $a_dia; ?></div><?php
    
	
    }else{
    
    
	?><div id="celdaDia2"<?php echo $celdaLinkEventos ?><?php echo $celdaLinkEventosStyle ?>><? echo $a_dia; ?></div><?php
    
	
    }
    }else{
        
    
	?><div id="celdaDiaOtroMes2"><img src="../images/spacer.gif" /></div><?php


    }
    
?></div><?   
    
}
 
}

?></td>
  </tr>
</table></div>
