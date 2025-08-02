<!--
/////////////////////////////////////////////////////////////////////////////
setFormat(document.formatoFechaCalendario);
setMonthNames(document.enero, document.febrero, document.marzo, document.abril, document.mayo, document.junio, document.julio, document.agosto, document.septiembre, document.octubre, document.noviembre, document.diciembre);
setDayNames(document.domingo, document.lunes, document.martes, document.miercoles, document.jueves, document.viernes, document.sabado);
setLinkNames("[ " + document.tex_cerrar + " ]", "[ " + document.tex_borrar + " ]");
/////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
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



//// fin funciones de checkbox de listado ////////////
//////////////////////////////////////////////////////
function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}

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

function FE_rusure(msg, object, href){
	question = confirm(msg + '\t\t\n\n' + object)
	if (question !="0"){
		location.href = href;
	}
}

function FE_validateForm() { //v4.0

   var i,p,q,nm,test,num,min,max,errors='',args=FE_validateForm.arguments;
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
				errors+='* ' + nm + ' ' + document.msg_valid_debeSerFecha + '\n';
			}

		}else{
			errors+='* ' + nm + ' ' + document.msg_valid_debeSerFecha + '\n';
		}

	  } else if (test.indexOf('isEmail')!=-1) { p=val.indexOf('@');
        if (p<1 || p==(val.length-1)) errors+='* '+nm+' ' + document.msg_valid_debeSerEmail + '\n';
      } else if (test.indexOf('isEqual')!=-1) { p=test.indexOf('isEqual');
	  	valorIgualar = test.substring(p+8);
		valorIgualar = MM_findObj(valorIgualar);
		valorIgualar = valorIgualar.value;
		//alert(valorIgualar);
		if(val != valorIgualar){
			errors += '* ' + document.msg_valid_passDebeSerIguales + '\n';
		}
	  } else if (test!='R') {
        if (isNaN(val)) errors+='* '+nm+' ' + document.msg_valid_debeSerNumero + '\n';
        if (test.indexOf('inRange') != -1) { p=test.indexOf(':');
          min=test.substring(8,p); max=test.substring(p+1);
          if ((val*1)<(min*1) || (max*1)<(val*1)) errors+='* '+nm+' ' + document.msg_valid_debeSerNumeroEnt + ' '+min+' ' + document.tex_y + ' '+max+'.\n';
    } } } else if (test.charAt(0) == 'R') errors += '* '+nm+' ' + document.msg_valid_obligatorio + '\n'; }
   } if (errors) alert(document.msg_valid_ocurrieronErrores + '\t\t\t\t\n\n'+errors);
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