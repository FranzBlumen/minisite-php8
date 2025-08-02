// JavaScript Document
var HTML = {
	/*
	* rellenarDato: a partir de un id de formulario, id de variable y valor, coloca el valor en
	* el lugar correspondiente
	*/
	rellenarDato : function(formulario,variable,valor){
		var aForms=document.getElementsByTagName('FORM');
		for(var i=0;i<aForms.length;i++){
			if(aForms[i].id==formulario){
				//alert(aForms[i].id);
				var elementos=aForms[i].elements;
				//alert(elementos.length);
				for (var j=0;j<elementos.length;j++){
					//alert(elementos[j].id);
					//alert(elementos[j].name);
					//alert(variable);
					if(elementos[j].name==variable){
						var tipo=elementos[j].type;
						
						if(tipo=="textarea" || tipo=="text" || tipo=="hidden" || tipo=="password"){
							elementos[j].value=unescape(valor);
							//alert(valor);
						}
						if(tipo=="checkbox"){
							//alert(elementos[j].value);
							if(elementos[j].value==unescape(valor)){
								elementos[j].checked=true;
							}
						}
						if(tipo=="select-one"){
							for(k=0;k<elementos[j].length;k++){
								if(elementos[j].options[k].value==unescape(valor)){
									elementos[j].options.selectedIndex=k;
								}
							}
						}
						if(tipo=="radio"){
							if(elementos[j].value==unescape(valor)){
								elementos[j].checked=true;
							}
						}
						if(tipo==undefined){
							//alert (elementos[j].id);
						}
					}
				}
			}
		}
	},
	
	/*
	* checkAll: a partir de un id de checkbox, selecciona o deselecciona toda la familia
	*/
	checkAll: function (elem,inverso){
		var aForms=document.getElementsByTagName('form');
		for(var i=0;i<aForms.length;i++){
			var elementos=aForms[i].elements;
			for (var j=0;j<elementos.length;j++){
				if(elementos[j].id==elem){
					if(inverso=='-1'){
						elementos[j].checked=false;
					}
					else{
						elementos[j].checked=true;
					}
				}
			}
		}
	},
	
	/*
	* openWindow: abre una ventana nueva del tamaño especificado sin controles
	*/
	openWindow: function (url,nombre,ancho,alto){
			window.open(url,nombre,'toolbar=no,location=no,status=yes,menubar=no,scrollbars=no,resizable=yes,width='+ancho+',height='+alto);
	},
	
	/*
	* display: cambia la propiedad display a block de un id
	*/
	display: function (elem){
		document.getElementById(elem).style.display="block";
	},
	
	/*
	* noDisplay: cambia la propiedad display de un id a none
	*/
	noDisplay: function (elem){
		document.getElementById(elem).style.display="none";
	},
	
	/*
	*
	*/
	getSelectedValue: function (combo){
			var s=document.getElementById(combo);
			return s.options[s.selectedIndex].value;
	},
	
	getFilename: function(){
		var sPath = window.location.pathname;
		var sPage = sPath.substring(sPath.lastIndexOf('/') + 1);
		if(sPage==''){
			sPage='index';
		}
		return sPage;
	}
}

/*
* iHelp: Objeto que controla el despliegue o no de ayuda instantánea en pantalla
*
*/
var iHelp = {
	show: function (event,texto){
		var panel=document.getElementById('iHelp_panel');
		var contenido=document.getElementById('iHelp_content');
		contenido.innerHTML=unescape(texto);
		panel.style.display='block';
		if(window.event){
			panel.style.top=window.event.clientY+'px';
			panel.style.left=window.event.clientX+'px';
		}
		else{
			panel.style.top=event.clientY+'px';
			panel.style.left=event.clientX+'px';
		}
	},
	notShow: function (){
		var panel=document.getElementById('iHelp_panel');
		panel.style.display='none';
	}
}