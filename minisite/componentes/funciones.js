<!--
/////////////////////////////////////////////////////////////////////////////	
setFormat(document.formatoFechaCalendario);
setMonthNames(document.enero, document.febrero, document.marzo, document.abril, document.mayo, document.junio, document.julio, document.agosto, document.septiembre, document.octubre, document.noviembre, document.diciembre);
setDayNames(document.domingo, document.lunes, document.martes, document.miercoles, document.jueves, document.viernes, document.sabado);
setLinkNames("[ " + document.tex_cerrar + " ]", "[ " + document.tex_borrar + " ]");
/////////////////////////////////////////////////////////////////////////////	
/////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////	


function is_safari(){
	if(navigator.userAgent.indexOf("Safari") != -1) return 1;
	return 0;
}
function is_moz_one(){	
	if (navigator.userAgent.indexOf("Mozilla/5.0") != -1 && navigator.userAgent.indexOf("rv:1.0") != -1) return 1;
	return 0;
}

/////////////////////////////////////////////////////////////////////////////
// devuelve el nombre de la solapa seleccionada actualmente
function solapaSeleccionada(){
	solapas = document.getElementsByTagName('div');
	for(i=0;i<(solapas.length);i++){
			if(solapas[i].className == 'solapaVisible'){
				return solapas[i].id;
				break;
			}
	}
	return "general";
}


function mostrarSpan(src)
{

	if(document.solapaSel){
		solapaActual = document.solapaSel;
	}else{
		solapaActual = solapaSeleccionada();
	}
	//alert(solapaActual);
	document.getElementById('boti_' + solapaActual).className = 'botiOculto';
	document.getElementById('bot_' + solapaActual).className = 'botOculto';
	document.getElementById('botd_' + solapaActual).className = 'botdOculto';
	document.getElementById(solapaActual).className = 'solapaOculta';

	document.getElementById('boti_' + src).className = 'botiVisible';
	document.getElementById('bot_' + src).className = 'botVisible';
	document.getElementById('botd_' + src).className = 'botdVisible';
	document.getElementById(src).className = 'solapaVisible';

	document.solapaSel = document.getElementById(src).id;

}


function mostrarBuscador(src)
{

	divBuscador = document.getElementById(src);
	divBuscador.className = 'msgVisibleBuscador';
	
}
function ocultarBuscador(src)
{
	divBuscador = document.getElementById(src);
	divBuscador.className = 'msgOcultoBuscador';
	
}

function ocultarSelect(){
	sel = document.getElementsByTagName('select');
	for(i=0;i<sel.length;i++){
		sel[i].className = 'msgOculto';
	}
}
function mostrarSelect(){
	sel = document.getElementsByTagName('select');
	for(i=0;i<sel.length;i++){
		sel[i].className = 'box';
	}
}
//////////////////////////////////////////////////////
//// Funciones de checkbox de listado ////////////

function buscarTagEntreHijos(src, tag)
{
	if(src.hasChildNodes()){
		for(i=0;i<src.childNodes.length;i++){
			//alert(src.childNodes[i].nodeName + ' -> ' + tag);
			if(src.childNodes[i].nodeName == tag){
				return src.childNodes[i];
				break;
			}else{
				nodoHijo = buscarTagEntreHijos(src.childNodes[i], tag);
				if(nodoHijo){
					return nodoHijo;
				}
			}
		}
	}else{
		return false;
	}
}
function buscarTagEntrePadres(src, tag)
{
	if(src.parentNode){
		if(src.parentNode.nodeName == tag){
			return src.parentNode;
		}else{
			nodoPadre = buscarTagEntrePadres(src.parentNode, tag);
			if(nodoPadre){
				return nodoPadre;
			}
		}
	}else{
		return false;
	}
}

function buscarCampoTodos(formName)
{
	losInputs = document.forms[formName].getElementsByTagName('INPUT');
	for(i=0;i<losInputs.length;i++){
		if(losInputs[i].id.substr(0,5) == 'todos'){
			return losInputs[i];
		}
	}
	return false;
}

function trOver(src, styleOver, styleSelected)
{
	if(src.className != styleSelected){
		src.className = styleOver;
	}
}

function trOut(src, styleNormal, styleSelected)
{
	if(src.className != styleSelected){
		src.className = styleNormal;
	}
}

function trClickMenu(src)
{
	tagA = buscarTagEntreHijos(src, 'A');
	if(tagA){
		window.location=tagA.href;
		//window.top.location=tagA.href; /// para ir al frame superior
	}
}

function trClick(src, styleNormal, styleSelected)
{
	formulario = buscarTagEntrePadres(src, 'FORM');
	if(formulario.name){
	campoTodos = buscarCampoTodos(formulario.name);
	if(campoTodos && campoTodos.checked){
		campoTodos.checked = 0;
	}
	}
	
	nodoHijo = buscarTagEntreHijos(src, 'INPUT');
	
	if(nodoHijo){
		if(nodoHijo.checked){
			nodoHijo.checked = 0;
		}else{
			nodoHijo.checked = 1;
		}
		if(src.className == styleSelected){
			src.className = styleNormal;
			nodoHijo.checked = 0;
		}else{
			src.className = styleSelected;
			nodoHijo.checked = 1;
		}
	}
}


function seleccionar_todos(src, prefijo, styleNormal1, styleNormal2, styleSelected)
{
	formulario = buscarTagEntrePadres(src, 'FORM');
	losInputs = document.forms[formulario.name].getElementsByTagName('INPUT');
	
	paridadColor = 0;
	for(i=0;i<losInputs.length;i++){
		if(!(losInputs[i].id.indexOf(prefijo,0) == -1)){
			tagTr = buscarTagEntrePadres(losInputs[i], 'TR');
			if(src.checked){
				losInputs[i].checked = 1;
				tagTr.className = styleSelected;
			}else{
				losInputs[i].checked = 0;
				if((paridadColor % 2) != 0){
					tagTr.className = styleNormal2;
				}else{
					tagTr.className = styleNormal1;
				}
			}
			paridadColor++;
		}
	}
}

function seleccionar_invertir(src, prefijo, styleNormal1, styleNormal2, styleSelected)
{
	formulario = buscarTagEntrePadres(src, 'FORM');
	campoTodos = buscarCampoTodos(formulario.name);
	if(campoTodos && campoTodos.checked){
		campoTodos.checked = 0;
	}
	losInputs = document.forms[formulario.name].getElementsByTagName('INPUT');
	
	paridadColor = 0;
	for(i=0;i<losInputs.length;i++){
		if(!(losInputs[i].id.indexOf(prefijo,0) == -1)){
			tagTr = buscarTagEntrePadres(losInputs[i], 'TR');
			if(!losInputs[i].checked){
				losInputs[i].checked = 1;
				tagTr.className = styleSelected;
			}else{
				losInputs[i].checked = 0;
				if((paridadColor % 2) != 0){
					tagTr.className = styleNormal2;
				}else{
					tagTr.className = styleNormal1;
				}
			}
			paridadColor++;
		}
	}
}

//// fin funciones de checkbox de listado ////////////
//////////////////////////////////////////////////////

function MM_findObj(n, d) { //v4.0

       var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
         d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
       if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
       for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
       if(!x && document.getElementById) x=document.getElementById(n); return x;
}
function openBrWindow(theURL,winName,features) { //v2.0
   self.name = "versadoMain";
   window.open(theURL,winName,features);
}
function rusure_ajax(msg, object, href, var_listado){
	
	document.varAccionTipo = '';
	document.varAccion = '';
	ocultarSelect();
	adv = document.getElementById('msga');
	adv.className = 'msgVisible';
	self.scrollTo(0, 0);
	document.getElementById('aceptarAdv').focus();
	texto_aviso = document.getElementById('textoAviso');
	varTexto = msg;
	if(object != ""){
		varTexto = varTexto + '        <br><br><strong>&#8220; ' + object + ' &#8221;</strong>';
	}
	texto_aviso.innerHTML = varTexto;
	document.varAccionTipo = 'func';
	document.varAccion = var_listado+"('"+href+"')";
	/*question = confirm(msg + '\t\t\n\n' + object)
	if (question !="0"){
		location.href = href;
	}*/
}
function rusure(msg, object, href){
	
	document.varAccionTipo = '';
	document.varAccion = '';
	ocultarSelect();
	adv = document.getElementById('msga');
	adv.className = 'msgVisible';
	self.scrollTo(0, 0);
	document.getElementById('aceptarAdv').focus();
	texto_aviso = document.getElementById('textoAviso');
	varTexto = msg;
	if(object != ""){
		varTexto = varTexto + '        <br><br><strong>&#8220; ' + object + ' &#8221;</strong>';
	}
	texto_aviso.innerHTML = varTexto;
	document.varAccionTipo = 'url';
	document.varAccion = href;
	/*question = confirm(msg + '\t\t\n\n' + object)
	if (question !="0"){
		location.href = href;
	}*/
}
function rusure_items_ajax(msg, href, var_listado){

	document.varAccionTipo = '';
	document.varAccion = '';
	ocultarSelect();
	adv = document.getElementById('msga');
	adv.className = 'msgVisible';
	self.scrollTo(0, 0);
	document.getElementById('aceptarAdv').focus();
	texto_aviso = document.getElementById('textoAviso');
	texto_aviso.innerHTML = msg;
	document.varAccionTipo = 'func';
	document.varAccion = var_listado+"('"+href+"')";
}

function rusure_items(msg, formulario){

	document.varAccionTipo = '';
	document.varAccion = '';
	ocultarSelect();
	adv = document.getElementById('msga');
	adv.className = 'msgVisible';
	self.scrollTo(0, 0);
	document.getElementById('aceptarAdv').focus();
	texto_aviso = document.getElementById('textoAviso');
	texto_aviso.innerHTML = msg;
	document.varAccionTipo = 'submit';
	document.varAccion = formulario;
	/*question = confirm(msg + '\t\t\t\n\n')
	if (question !="0"){
		formulario.submit();
	}*/
}

function validateForm() { //v4.0

   var i,p,q,nm,test,num,min,max,errors='',args=validateForm.arguments;
   for (i=0; i<(args.length-2); i+=3) { test=args[i+2]; val=MM_findObj(args[i]);
    if (val) { nm=val.id; if ((val=val.value)!="") {
      if (test.indexOf('isDate')!=-1) { // fecha
		
		var fmt = document.formatoFecha;
		
		var parte = fmt.split(fmt.charAt(1));
		var patron = '^';
		if(val.indexOf('/') != -1){
			var fecha = val.split('/');	var sep = '/';
		}else if(val.indexOf('-') != -1){
			var fecha = val.split('-');	var sep = '-';
		}else{
			var fecha = val.split('.'); var sep = '\.';
		}
		for(j=0;j<parte.length;j++){
			if(parte[j] == 'd' || parte[j] == 'm' || parte[j] == 'M' || parte[j] == 'F'){
				patron += '\(\\d{1,2}\)';
				if(parte[j] == 'd'){
					dia = fecha[j];
				}else{
					mes = fecha[j] - 1;
				}
			}else if(parte[j] == 'Y'){
				patron += '\(\\d{4}\)';
				anio = fecha[j];
			}else if(parte[j] == 'y'){
				patron += '\(\\d{2}\)';
				anio = fecha[j];
			}
			if(j < (parte.length-1)){
				patron += sep;
			}
		}
		patron += '$';
		
		var arrFecha=val.match(patron);
		if(arrFecha){
			
			var myDate=new Date(anio,mes,dia);
			if(myDate.getFullYear()!=anio||myDate.getDate()!=dia||myDate.getMonth()!=mes){
				errors+='* <strong>' + nm + '</strong> ' + document.msg_valid_debeSerFecha + '<br>';
			}
			
		}else{
			errors+='* <strong>' + nm + '</strong> ' + document.msg_valid_debeSerFecha + '<br>';
		}
		
	  } else if (test.indexOf('isEmail')!=-1) { p=val.indexOf('@');
        if (p<1 || p==(val.length-1)) errors+='* <strong>'+nm+'</strong> ' + document.msg_valid_debeSerEmail + '<br>';
      } else if (test.indexOf('isEqual')!=-1) { p=test.indexOf('isEqual');
	  	valorIgualar = test.substring(p+8);
		valorIgualar = MM_findObj(valorIgualar);
		valorIgualar = valorIgualar.value;
		//alert(valorIgualar);
		if(val != valorIgualar){
			errors += '* <strong>' + document.msg_valid_passDebeSerIguales + '</strong><br>';
		}
	  } else if (test!='R') {
        if (isNaN(val)) errors+='* <strong>'+nm+'</strong> ' + document.msg_valid_debeSerNumero + '<br>';
        if (test.indexOf('inRange') != -1) { p=test.indexOf(':');
          min=test.substring(8,p); max=test.substring(p+1);
          if ((val*1)<(min*1) || (max*1)<(val*1)) errors+='* <strong>'+nm+'</strong> ' + document.msg_valid_debeSerNumeroEnt + ' '+min+' ' + document.tex_y + ' '+max+'.<br>';
    } } } else if (test.charAt(0) == 'R') errors += '* <strong>'+nm+'</strong> ' + document.msg_valid_obligatorio + '<br>'; }
   } //if (errors) alert(document.msg_valid_ocurrieronErrores + '\t\t\t\t\n\n'+errors);

	if (errors){
   		
		document.varAccionTipo = '';
		document.varAccion = '';
		ocultarSelect();
		adv = document.getElementById('msga');
		botAdv = document.getElementById('cancelarAdv');
		botAdv.className = 'msgOculto';
		adv.className = 'msgVisible';
		self.scrollTo(0, 0);
		document.getElementById('aceptarAdv').focus();
		texto_aviso = document.getElementById('textoAviso');
		texto_aviso.innerHTML = document.msg_valid_ocurrieronErrores + '                <br><br>'+errors;
		
	}

    document.returnValue = (errors == '');

}

function clearText(thefield){
	if (thefield.defaultValue==thefield.value)
	thefield.value = ""
}

function mailAntiSpam(usuario, dominio)
{
	//var usuario = "nombre_de_usuario"
	//var dominio = "dominio.com"
	document.write("<a href=\"mailto:" + usuario + "@" + dominio + "\" style=\"text-decoration:none\">" + usuario + "@" + dominio + "</a>")
}

//-->