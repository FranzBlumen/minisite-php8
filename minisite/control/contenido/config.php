<?php

//////// EDITOR CSS /////////////////////////////////

$estiloEditorDefault = "editor_style.css";

$estiloObjetos = "editor_style.css";



//// remplazar html para contenido en flash
$PATRON_BUSCAR = array("<strong>", "</strong>", "<STRONG>", "</STRONG>", "<em>", "</em>", "<EM>", "</EM>");
$PATRON_REEMPLAZAR = array("<b>", "</b>", "<b>", "</b>", "<i>", "</i>", "<i>", "</i>");

$len = getIdioma();

if(file_exists("../control/contenido/idiomas/".$len.".php")){
        require_once("../control/contenido/idiomas/".$len.".php");
}else{
        require_once("../control/contenido/idiomas/es.php");
}




//////////// CONFIGURACION ////////////////////////////
///////////////////////////////////////////////////////
///////////////////////////////////////////////////////
///////////////////////////////////////////////////////
/*
$modulos['CONTENIDO']['nombre'] = modContenido;                                    // etiqueta del modulo
$modulos['CONTENIDO']['descripcion'] = modContenidoDescripcion;                    // descripcion del modulo
$modulos['CONTENIDO']['encuestas'] = 0;                                            // modulo de encuestas

$modulos['CONTENIDO']['grupo'][0]['nombre'] = ContenidoMenuSuperior;           		// etiqueta del grupo
$modulos['CONTENIDO']['grupo'][0]['enMenu'] = 0;                                   // indica que el grupo debe tener un link en el menu
$modulos['CONTENIDO']['grupo'][0]['url'] = "contenido.php";                        // pagina de contenidos en el front end
$modulos['CONTENIDO']['grupo'][0]['crearCategorias'] = 0;                          // 1, 0. Permitir o no uso de categorías, si 0, solo mostrar el listado de items
$modulos['CONTENIDO']['grupo'][0]['nivelEditable'] = 0;                            	// BETA, permite agregar, editar o borrar categorias a partir de nivel dado, cero no aplica
$modulos['CONTENIDO']['grupo'][0]['interModular'] = 0;                             // permitir ser agregado como categoria en otros modulos
$modulos['CONTENIDO']['grupo'][0]['contenidos'] = 0;                               // ID del contenido a implementar
$modulos['CONTENIDO']['grupo'][0]['contenido_relacionado'] = 1;                    // 1,0. Habilita relaciones de categorias.
//$modulos['CONTENIDO']['grupo'][0]['banners'][0] = "702 x 300 px.";               // Etiqueta de los banners a implementar en el modulo
$modulos['CONTENIDO']['grupo'][0]['objetos'][8] = 1;
$modulos['CONTENIDO']['grupo'][0]['objetos'][7] = 1;
$modulos['CONTENIDO']['grupo'][0]['objetos'][0] = 1;
$modulos['CONTENIDO']['grupo'][0]['objetos'][3] = 1;
$modulos['CONTENIDO']['grupo'][0]['objetos'][2] = 1;


//$modulos['CONTENIDO']['grupo'][1]['nombre'] = grupoContacto;
$modulos['CONTENIDO']['grupo'][1]['url'] = "contacto.php";
$modulos['CONTENIDO']['grupo'][1]['enMenu'] = 0;
$modulos['CONTENIDO']['grupo'][1]['crearCategorias'] = 0;
$modulos['CONTENIDO']['grupo'][1]['interModular'] = 0;
$modulos['CONTENIDO']['grupo'][1]['contenidos'] = 0;
$modulos['CONTENIDO']['grupo'][1]['contenido_relacionado'] = 1;
$modulos['CONTENIDO']['grupo'][1]['formularios'][0] = 1;
$modulos['CONTENIDO']['grupo'][1]['banners'][0] = "702 x 300 px.";

$modulos['CONTENIDO']['grupo'][2]['nombre'] = ContenidoMenuInferior;
$modulos['CONTENIDO']['grupo'][2]['enMenu'] = 0;
$modulos['CONTENIDO']['grupo'][2]['url'] = "contenido.php";
$modulos['CONTENIDO']['grupo'][2]['crearCategorias'] = 0;
$modulos['CONTENIDO']['grupo'][2]['nivelEditable'] = 0;
$modulos['CONTENIDO']['grupo'][2]['interModular'] = 0;
$modulos['CONTENIDO']['grupo'][2]['contenidos'] = 0;
$modulos['CONTENIDO']['grupo'][2]['contenido_relacionado'] = 1;
$modulos['CONTENIDO']['grupo'][2]['objetos'][8] = 1;
$modulos['CONTENIDO']['grupo'][2]['objetos'][7] = 1;
$modulos['CONTENIDO']['grupo'][2]['objetos'][0] = 1;
$modulos['CONTENIDO']['grupo'][2]['objetos'][3] = 1;
$modulos['CONTENIDO']['grupo'][2]['objetos'][2] = 1;



*/

//////////////////////////// OBJETOS / FICHAS /////////////////////////
///////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////
/**********************************************************************
*                                                                     *
*        $OBJETOS[0][nombre]                                          *
*                Traduccion del nombre del objeto                     *
*        $OBJETOS[0][solapa]                                          *
*                Identificador unico de la solapa en listados         *
*        $OBJETOS[0][url]                                             *
*                Pagina de detalle en front end p/preview             *
*        $OBJETOS[0][editor][tipoEditor]                              *
*                Conjunto de botones: full, flash, mini               *
*        $OBJETOS[0][editor][estiloEditor]                            *
*                Definicion de estilos para el editor                 *
*        $OBJETOS[0][formularios][ID_FORM]                            *
*                0,1. Habilita el formulario ID_FORM para el objeto   *
*        $OBJETOS[0][noAsignable]                                     *
*                0,1. Deshabilita el objeto para ser asignado a cats  *
*        $OBJETOS[0][enMenu]                                          *
*                0,1. Mostrar el objeto en el menu principal          *
*                                                                     *
*        $OBJETOS[0][fichas][0][nombre]                               *
*                Traduccion del nombre de la ficha                    *
*        $OBJETOS[0][fichas][0][texto]                                *
*                Traduccion de texto a la derecha de campo de form    *
*        $OBJETOS[0][fichas][0][solapa]                               *
*                Identificador unico de la solapa en ver/editar       *
*        $OBJETOS[0][fichas][0][multiple]                             *
*                0: no aplica                                         *
*                1: puede ser asignado a varios objetos               *
*                2: puede tener varios registros para un objeto       *
*                Precaucion: Ficha 0 debe ser Multiple = 0            *
*                                                                     *
*        $OBJETOS[0][fichas][0][campos][0][nombre]                    *
*                Traduccion del nombre del campo                      *
*        $OBJETOS[0][fichas][0][campos][0][tipo]                      *
*                file, image, text, longText,                         *
*                editorLongText, date, currency, int                  *
*                ESPECIALES: menuSelect, radioButton, checkBox        *
*        $OBJETOS[0][fichas][0][campos][0][origen]                    *
*                Array origen de datos                                *
*                debe tener la forma $nombre[ID] = VALOR;             *
*                o Llamada a la funcion origenDatosTiposEspeciales()  *
*                Parametro: "SELECT id, valor FROM ..."               *
*        $OBJETOS[0][fichas][0][campos][0][miniatura][0]              *
*                tamaño en px para miniaturas si tipo = IMAGE         *
*                = "anchoxalto" o "ancho"                             *
*                                                                     *
*        $OBJETOS[0][fichas][0][campos][0] --> validacion             *
*                [esRequerido] = 1; [esEmail] = 1; [esNumero] = 1;    *
*                [esNumeroEntre] = "min:max"; [esFecha] = 1;          *
*                Se permite agregar varios parametros de validacion   *
*                                                                     *
*        $OBJETOS[0][fichas][0][campos][0][etiquetaListado]           *
*                Indica que el campo aparece como etiqueta            *
*                en los listados        de contenido                  *
*                                                                     *
***********************************************************************/


$objetos[0]['nombre'] = "Home";
$objetos[0]['textoNuevo'] = "Nueva Home";
$objetos[0]['url'] = "blog_post.php";
$objetos[0]['editor']['tipoEditor'] = "full";
$objetos[0]['editor']['estiloEditor'] = $estiloObjetos;
$objetos[0]['enMenu'] = 1;
$objetos[0]['noAsignable'] = 1;

$objetos[0]['fichas'][0]['nombre'] = "Home";
$objetos[0]['fichas'][0]['solapa'] = "Home";
$objetos[0]['fichas'][0]['multiple'] = 0;

$objetos[0]['fichas'][0]['campos'][0]['nombre'] = "Nombre";
$objetos[0]['fichas'][0]['campos'][0]['tipo'] = "text";
$objetos[0]['fichas'][0]['campos'][0]['esRequerido'] = 1;
$objetos[0]['fichas'][0]['campos'][0]['etiquetaListado'] = 1;

/*
$objetos[0]['fichas'][0]['campos'][1]['nombre'] = "Copete Últimas Encuestas";
$objetos[0]['fichas'][0]['campos'][1]['tipo'] = "longText";
$objetos[0]['fichas'][0]['campos'][1]['esRequerido'] = 1;
$objetos[0]['fichas'][0]['campos'][1]['etiquetaListado'] = 1;
*/

$objetos[0]['fichas'][0]['campos'][1]['nombre'] = "SWF Home";
$objetos[0]['fichas'][0]['campos'][1]['tipo'] = "file";
$objetos[1]['enMenu'] = 1;
$objetos[0]['fichas'][0]['campos'][1]['esRequerido'] = 1;


/*
$objetos[0]['fichas'][1]['nombre'] = "Nuevos Estudios";
$objetos[0]['fichas'][1]['solapa'] = "Nuevos Estudios";
$objetos[0]['fichas'][1]['multiple'] = 2;

$objetos[0]['fichas'][1]['campos'][0]['nombre'] = "Titulo";
$objetos[0]['fichas'][1]['campos'][0]['tipo'] = "text";
$objetos[0]['fichas'][1]['campos'][0]['etiquetaListado'] = 1;

$objetos[0]['fichas'][1]['campos'][1]['nombre'] = "Comentario";
$objetos[0]['fichas'][1]['campos'][1]['tipo'] = "longText";
$objetos[0]['fichas'][1]['campos'][1]['etiquetaListado'] = 1;
*/

$objetos[0]['fichas'][1]['nombre'] = "Noticias";
$objetos[0]['fichas'][1]['solapa'] = "Noticias";
$objetos[0]['fichas'][1]['multiple'] = 2;

$objetos[0]['fichas'][1]['campos'][0]['nombre'] = "Titulo";
$objetos[0]['fichas'][1]['campos'][0]['tipo'] = "text";
$objetos[0]['fichas'][1]['campos'][0]['etiquetaListado'] = 1;

$objetos[0]['fichas'][1]['campos'][1]['nombre'] = "Comentario";
$objetos[0]['fichas'][1]['campos'][1]['tipo'] = "longText";
$objetos[0]['fichas'][1]['campos'][1]['etiquetaListado'] = 1;





$objetos[1]['nombre'] = "Contactos";
$objetos[1]['textoNuevo'] = "Nuevo Pais";
$objetos[1]['editor']['tipoEditor'] = "full";
$objetos[1]['editor']['estiloEditor'] = $estiloObjetos;
$objetos[1]['enMenu'] = 1;
$objetos[1]['noAsignable'] = 1;

$objetos[1]['fichas'][0]['nombre'] = "General";
$objetos[1]['fichas'][0]['solapa'] = "desc";
$objetos[1]['fichas'][0]['multiple'] = 0;

$objetos[1]['fichas'][0]['campos'][0]['nombre'] = "Pais";
$objetos[1]['fichas'][0]['campos'][0]['tipo'] = "text";
$objetos[1]['fichas'][0]['campos'][0]['esRequerido'] = 1;
$objetos[1]['fichas'][0]['campos'][0]['etiquetaListado'] = 1;

$objetos[1]['fichas'][0]['campos'][1]['nombre'] = "Imagen";
$objetos[1]['fichas'][0]['campos'][1]['tipo'] = "image";
$objetos[1]['fichas'][0]['campos'][1]['esRequerido'] = 1;
$objetos[1]['fichas'][0]['campos'][1]['etiquetaListado'] = 1;

$objetos[1]['fichas'][0]['campos'][2]['nombre'] = "Datos Contacto";
$objetos[1]['fichas'][0]['campos'][2]['tipo'] = "longText";
$objetos[1]['fichas'][0]['campos'][2]['esRequerido'] = 1;
$objetos[1]['fichas'][0]['campos'][2]['etiquetaListado'] = 1;


$objetos[2]['nombre'] = "Quienes Somos";
$objetos[2]['textoNuevo'] = "Nuevo";
$objetos[2]['editor']['tipoEditor'] = "full";
$objetos[2]['editor']['estiloEditor'] = $estiloObjetos;
$objetos[2]['enMenu'] = 1;
$objetos[2]['noAsignable'] = 1;

$objetos[2]['fichas'][0]['nombre'] = "Quienes Somos";
$objetos[2]['fichas'][0]['solapa'] = "Quienes Somos";
$objetos[2]['fichas'][0]['multiple'] = 0;

$objetos[2]['fichas'][0]['campos'][0]['nombre'] = "Imagen";
$objetos[2]['fichas'][0]['campos'][0]['tipo'] = "image";
$objetos[2]['fichas'][0]['campos'][0]['esRequerido'] = 1;

$objetos[2]['fichas'][0]['campos'][1]['nombre'] = "Texto1";
$objetos[2]['fichas'][0]['campos'][1]['tipo'] = "longText";

$objetos[2]['fichas'][0]['campos'][2]['nombre'] = "Texto2";
$objetos[2]['fichas'][0]['campos'][2]['tipo'] = "longText";

$objetos[2]['fichas'][0]['campos'][3]['nombre'] = "Texto2";
$objetos[2]['fichas'][0]['campos'][3]['tipo'] = "longText";

$objetos[2]['fichas'][1]['nombre'] = "Comentarios Derecha Imagen";
$objetos[2]['fichas'][1]['solapa'] = "Comentarios Derecha Imagen";
$objetos[2]['fichas'][1]['multiple'] = 2;

$objetos[2]['fichas'][1]['campos'][1]['nombre'] = "Comentario";
$objetos[2]['fichas'][1]['campos'][1]['tipo'] = "longText";
$objetos[2]['fichas'][1]['campos'][1]['esRequerido'] = 1;
$objetos[2]['fichas'][1]['campos'][1]['etiquetaListado'] = 1;

$objetos[2]['fichas'][1]['nombre'] = "Objetivos";
$objetos[2]['fichas'][1]['solapa'] = "Objetivos";
$objetos[2]['fichas'][1]['multiple'] = 2;

$objetos[2]['fichas'][1]['campos'][0]['nombre'] = "Título";
$objetos[2]['fichas'][1]['campos'][0]['tipo'] = "text";
$objetos[2]['fichas'][1]['campos'][0]['esRequerido'] = 1;
$objetos[2]['fichas'][1]['campos'][0]['etiquetaListado'] = 1;

$objetos[2]['fichas'][1]['campos'][1]['nombre'] = "Subtítulo";
$objetos[2]['fichas'][1]['campos'][1]['tipo'] = "text";
$objetos[2]['fichas'][1]['campos'][1]['esRequerido'] = 1;
$objetos[2]['fichas'][1]['campos'][1]['etiquetaListado'] = 1;

$objetos[2]['fichas'][1]['campos'][2]['nombre'] = "Contenido";
$objetos[2]['fichas'][1]['campos'][2]['tipo'] = "longText";
$objetos[2]['fichas'][1]['campos'][2]['esRequerido'] = 1;
$objetos[2]['fichas'][1]['campos'][2]['etiquetaListado'] = 1;


$objetos[2]['fichas'][2]['nombre'] = "Contenido Derecha";
$objetos[2]['fichas'][2]['solapa'] = "Contenido Derecha";
$objetos[2]['fichas'][2]['multiple'] = 2;

$objetos[2]['fichas'][2]['campos'][0]['nombre'] = "Título";
$objetos[2]['fichas'][2]['campos'][0]['tipo'] = "text";
$objetos[2]['fichas'][2]['campos'][0]['esRequerido'] = 1;
$objetos[2]['fichas'][2]['campos'][0]['etiquetaListado'] = 1;

$objetos[2]['fichas'][2]['campos'][1]['nombre'] = "Subtítulo";
$objetos[2]['fichas'][2]['campos'][1]['tipo'] = "text";
$objetos[2]['fichas'][2]['campos'][1]['esRequerido'] = 1;
$objetos[2]['fichas'][2]['campos'][1]['etiquetaListado'] = 1;

$objetos[2]['fichas'][2]['campos'][2]['nombre'] = "Contenido";
$objetos[2]['fichas'][2]['campos'][2]['tipo'] = "longText";
$objetos[2]['fichas'][2]['campos'][2]['esRequerido'] = 1;
$objetos[2]['fichas'][2]['campos'][2]['etiquetaListado'] = 1;


/*
$objetos[3]['nombre'] = "Downloads";
$objetos[3]['textoNuevo'] = "Nuevo Documento";
$objetos[3]['editor']['tipoEditor'] = "full";
$objetos[3]['editor']['estiloEditor'] = $estiloObjetos;
$objetos[3]['enMenu'] = 1;
$objetos[3]['noAsignable'] = 1;

$objetos[3]['fichas'][0]['nombre'] = "General";
$objetos[3]['fichas'][0]['solapa'] = "desc";
$objetos[3]['fichas'][0]['multiple'] = 0;

$objetos[3]['fichas'][0]['campos'][0]['nombre'] = "Nombre";
$objetos[3]['fichas'][0]['campos'][0]['tipo'] = "text";
$objetos[3]['fichas'][0]['campos'][0]['esRequerido'] = 1;
$objetos[3]['fichas'][0]['campos'][0]['etiquetaListado'] = 1;

$objetos[3]['fichas'][0]['campos'][1]['nombre'] = "Descripción";
$objetos[3]['fichas'][0]['campos'][1]['tipo'] = "longText";
$objetos[3]['fichas'][0]['campos'][1]['esRequerido'] = 1;
$objetos[3]['fichas'][0]['campos'][1]['etiquetaListado'] = 1;

$objetos[3]['fichas'][0]['campos'][2]['nombre'] = "PDF";
$objetos[3]['fichas'][0]['campos'][2]['tipo'] = "file";
$objetos[3]['fichas'][0]['campos'][2]['esRequerido'] = 1;
$objetos[3]['fichas'][0]['campos'][2]['etiquetaListado'] = 1;
*/

///////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////
//////////////////// FORMULARIOS ////////////////////////////
/////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////
/************************************************************
*                                                                                                                        *
*        $FORMULARIOS[0]                                                                                        *
*                                                                                                                        *
*        $FORMULARIOS[0][solapa]                                                                        *
*                Identificador unico de la solapa                                        *
*        $FORMULARIOS[0][guardarDatos]                                                        *
*                Nombre (sin '()') de la funcion encargada de                 *
*                guardar los datos enviados por el form                                *
*        $FORMULARIOS[0][boton]                                                                        *
*                Nombre del boton Submit                                                                *
*        $FORMULARIOS[0][editor][tipoEditor]                                                *
*                FE. Conjunto de botones: full, flash, mini                        *
*        $FORMULARIOS[0][editor][estiloEditor]                                        *
*                FE. Definicion de estilos para el editor                        *
*                                                                                                                        *
*        $FORMULARIOS[0][email][asunto]                                                        *
*                Si enviará un e-mail, habilitar Asunto del mismo        *
*        $FORMULARIOS[0][email][PARA]                                                        *
*                Habilitar el campo PARA, para direcciones de                *
*                destinatarios separadas por ';'                                                *
*        $FORMULARIOS[0][email][CC]                                                                *
*                Habilitar el campo CC, para enviar copia a                        *
*                direcciones de destinatarios separadas por ';'                *
*        $FORMULARIOS[0][email][mensaje]                                                        *
*                Habilitar campo con editor para escribir                         *
*                un mensaje arriba de los datos enviados                                *
*        $FORMULARIOS[0][email][copiaParaUsuario]                                *
*                Enviar una copia del e-mail al usuario/navegante        *
*                                                                                                                        *
*        $FORMULARIOS[0][campos][0][nombre]                                                *
*        $FORMULARIOS[0][campos][0][texto]                                                *
*        $FORMULARIOS[0][campos][0][tipo]                                                *
*        $FORMULARIOS[0][campos][0][origen]                                                *
*        $FORMULARIOS[0][campos][0]  --> validacion                                *
*        $FORMULARIOS[0][campos][0][etiquetaListado]                                *
*                ------- IDEM OBJETOS -------                                                *
*                                                                                                                        *
*        $FORMULARIOS[0][campos][0][tipo] = "separador"                        *
*                Inserta un espacio entre bloques de campos                        *
*                No es necesario 'nombre'                                                        *
*        $FORMULARIOS[0][campos][0][tipo] = "hidden"                                *
*                                                                                                                        *
************************************************************/



$formularios[0]['nombre'] = formulario_0; //Form

$formularios[0]['solapa'] = 'formContacto';

$formularios[0]['guardarDatos'] = "formContactoGuardaDatos";

$formularios[0]['boton'] = formulario_enviar;



$formularios[0]['email']['asunto'] = 1;

$formularios[0]['email']['PARA'] = 1;

$formularios[0]['email']['CC'] = 1;

//$formularios[0]['email']['mensaje'] = 1;

//$formularios[0]['email']['copiaParaUsuario'] = 1;



$formularios[0]['campos'][0]['nombre'] = formulario_0_0; //First Name

$formularios[0]['campos'][0]['tipo'] = "text";

$formularios[0]['campos'][0]['esRequerido'] = 1;

$formularios[0]['campos'][0]['etiquetaListado'] = 1;



$formularios[0]['campos'][1]['nombre'] = formulario_0_1; //Last Name

$formularios[0]['campos'][1]['tipo'] = "text";



$formularios[0]['campos'][2]['nombre'] = formulario_0_2; //e-Mail

$formularios[0]['campos'][2]['tipo'] = "text";

$formularios[0]['campos'][2]['esRequerido'] = 1;

$formularios[0]['campos'][2]['esEmail'] = 1;

$formularios[0]['campos'][2]['etiquetaListado'] = 1;



$formularios[0]['campos'][3]['nombre'] = formulario_0_3; //Phone

$formularios[0]['campos'][3]['tipo'] = "text";



$formularios[0]['campos'][4]['nombre'] = formulario_0_4; //Country of residence

$formularios[0]['campos'][4]['tipo'] = "text";



$formularios[0]['campos'][5]['nombre'] = formulario_0_5; //Comments

$formularios[0]['campos'][5]['tipo'] = "longText";

///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////











////////////////// HOJAS DE CONTENIDO ///////////////////////

/////////////////////////////////////////////////////////////

/////////////////////////////////////////////////////////////

/************************************************************

*                                                                                                                        *

*        $CONTENIDOS[0]                                                                                        *

*                                                                                                                        *

*        $CONTENIDOS[0][fichas][0][campos][0][nombre]                        *

*        $CONTENIDOS[0][fichas][0][campos][0][texto]                                *

*        $CONTENIDOS[0][campos][0][campos][0][tipo]                                *

*        $CONTENIDOS[0][campos][0][campos][0][miniatura][0]                *

*                tamaño en px para miniaturas si tipo = IMAGE                *

*                = "anchoxalto"        o "ancho"                                                        *

*        $CONTENIDOS[0][campos][0][campos][0][origen]                        *

*        $CONTENIDOS[0][campos][0][campos][0]  --> validacion        *

*                ------- IDEM OBJETOS -------                                                *

*                                                                                                                        *

*                                                                                                                        *

************************************************************/


/*
$contenidos[0]['editor']['tipoEditor'] = "full";
$contenidos[0]['editor']['estiloEditor'] = $estiloEditorDefault;

$contenidos[0]['fichas'][0]['nombre'] = General;
$contenidos[0]['fichas'][0]['solapa'] = General;
$contenidos[0]['fichas'][0]['multiple'] = 0;

$contenidos[0]['fichas'][0]['campos'][0]['nombre'] = Nombre;
$contenidos[0]['fichas'][0]['campos'][0]['tipo'] = "text";
$contenidos[0]['fichas'][0]['campos'][0]['esRequerido'] = 1;
$contenidos[0]['fichas'][0]['campos'][1]['nombre'] = Titulo;
$contenidos[0]['fichas'][0]['campos'][1]['tipo'] = "text";
$contenidos[0]['fichas'][0]['campos'][2]['nombre'] = Descripcion;
$contenidos[0]['fichas'][0]['campos'][2]['tipo'] = "editorLongText";
$contenidos[0]['fichas'][0]['campos'][3]['nombre'] = TagsDescripcion;
$contenidos[0]['fichas'][0]['campos'][3]['tipo'] = "text";
$contenidos[0]['fichas'][0]['campos'][4]['nombre'] = TagsClaves;
$contenidos[0]['fichas'][0]['campos'][4]['tipo'] = "text";








$contenidos[0]['fichas'][1]['nombre'] = Downloads;
$contenidos[0]['fichas'][1]['solapa'] = Downloads;
$contenidos[0]['fichas'][1]['multiple'] = 2;

$contenidos[0]['fichas'][1]['campos'][0]['nombre'] = Nombre;
$contenidos[0]['fichas'][1]['campos'][0]['tipo'] = "text";
$contenidos[0]['fichas'][1]['campos'][0]['etiquetaListado'] = 1;
$contenidos[0]['fichas'][1]['campos'][1]['nombre'] = Titulo;
$contenidos[0]['fichas'][1]['campos'][1]['tipo'] = "longText";
$contenidos[0]['fichas'][1]['campos'][2]['nombre'] = Archivo;
$contenidos[0]['fichas'][1]['campos'][2]['tipo'] = "file";
$contenidos[0]['fichas'][1]['campos'][2]['esRequerido'] = 1;
$contenidos[0]['fichas'][1]['campos'][2]['etiquetaListado'] = 1;
*/
//-------------------------------------------------------------------
/*
$contenidos[1]['editor']['tipoEditor'] = "full";
$contenidos[1]['editor']['estiloEditor'] = $estiloEditorDefault;

$contenidos[1]['fichas'][0]['nombre'] = General;

$contenidos[1]['fichas'][0]['solapa'] = General;

$contenidos[1]['fichas'][0]['multiple'] = 0;





$contenidos[1]['fichas'][0]['campos'][0]['nombre'] = Nombre;

$contenidos[1]['fichas'][0]['campos'][0]['tipo'] = "text";

$contenidos[1]['fichas'][0]['campos'][0]['esRequerido'] = 1;

$contenidos[1]['fichas'][0]['campos'][1]['nombre'] = Titulo;

$contenidos[1]['fichas'][0]['campos'][1]['tipo'] = "text";
*/
///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////



















///////////////////////////////////////////////////////////

///// MENU         ///////////////////////////////////////////////

///////////////////////////////////////////////////////////

if (eregi("control/",$_SERVER['PHP_SELF'])) {





if(tienePermisos("CONTENIDO")){



$paramMenu = array();

$paramMenu['indice'] = 0;

$paramMenu['nombre'] = menuContenido;

//$paramMenu['url'] = "contenido.php?id_grupo=0&modAccion=CTDO_HOJAS"; //"modulos_inicio.php";

$paramMenu['icono'] = "../control/contenido/images/menu_contenido.gif";

$indice_subMenu = insertarItemMenu($paramMenu);





if(isset($modulos['CONTENIDO']['grupo'])){

        while(list($a, $v) = each($modulos['CONTENIDO']['grupo'])){

                if(!empty($modulos['CONTENIDO']['grupo'][$a]['enMenu']) && tienePermisos("CONTENIDO", "grupos", $a, "V")){





                        $paramMenu = array();

                        $paramMenu['indice'] = $indice_subMenu;

                        $paramMenu['nombre'] = $modulos['CONTENIDO']['grupo'][$a]['nombre'];

                        $paramMenu['url'] = "contenido.php?id_grupo=" . $a . "&modAccion=CTDO_HOJAS";

                        $paramMenu['icono'] = "../control/contenido/images/menu_contenido.gif";

                        $indice_subSubMenu = insertarItemMenu($paramMenu);



                                if(!empty($modulos['CONTENIDO']['grupo'][$a]['crearCategorias']) && tienePermisos("CONTENIDO", "grupos", $a, "C") && isset($modulos['CONTENIDO']['grupo'][$a]['contenidos']) && isset($contenidos[$modulos['CONTENIDO']['grupo'][$a]['contenidos']]['fichas'])){



                                        $paramMenu = array();

                                        $paramMenu['indice'] = $indice_subSubMenu;

                                        $paramMenu['nombre'] = menuNuevoContenido;

                                        $paramMenu['url'] = "contenido.php?id_grupo=" . $a . "&modAccion=CTDO_HOJAS_ALTA";

                                        insertarItemMenu($paramMenu);



                                }





                } // fin si enMenu

        } // fin for

} // fin si hay grupos





if(isset($objetos)){

        while(list($a, $v) = each($objetos)){

                if(!empty($objetos[$a]['enMenu']) && tienePermisos("CONTENIDO", "objetos", $a, "V")){



                        $paramMenu = array();

                        $paramMenu['indice'] = $indice_subMenu;

                        $paramMenu['nombre'] = $objetos[$a]['nombre'];

                        $paramMenu['url'] = "contenido.php?tipoObj=" . $a . "&modAccion=CTDO_OBJETOS_LISTA";

                        $paramMenu['icono'] = "../control/contenido/images/menu_productos.gif";

                        $indice_subSubMenu = insertarItemMenu($paramMenu);



                        if(tienePermisos("CONTENIDO", "objetos", $a, "C") && isset($objetos[$a]['fichas'])){

                                $paramMenu = array();

                                $paramMenu['indice'] = $indice_subSubMenu;

                                $paramMenu['nombre'] = $objetos[$a]['textoNuevo'];

                                $paramMenu['url'] = "contenido.php?modAccion=CTDO_OBJETOS_LISTA_ALTA&tipoObj=" . $a;

                                insertarItemMenu($paramMenu);

                        }



                } // fin si enMenu

        } // fin for

} // fin si hay grupos







} // si tengo permisos para solapa







} /// si estoy en control

///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////













///////////////////////////////////////////////////////////

///// ICONOS DE TIPOS DE ARCHIVO //////////////////////////

///////////////////////////////////////////////////////////

$ICO_EXT['.dft'][16] = "../control_images/iconos/icono16_dft.gif";

$ICO_EXT['.dft'][32] = "../control_images/iconos/icono32_dft.gif";



$ICO_EXT['.asf'][16] = "../control_images/iconos/icono16_avi.gif";

$ICO_EXT['.asf'][32] = "../control_images/iconos/icono32_avi.gif";



$ICO_EXT['.avi'][16] = "../control_images/iconos/icono16_avi.gif";

$ICO_EXT['.avi'][32] = "../control_images/iconos/icono32_avi.gif";



$ICO_EXT['.doc'][16] = "../control_images/iconos/icono16_doc.gif";

$ICO_EXT['.doc'][32] = "../control_images/iconos/icono32_doc.gif";



$ICO_EXT['.docx'][16] = "../control_images/iconos/icono16_doc.gif";

$ICO_EXT['.docx'][32] = "../control_images/iconos/icono32_doc.gif";



$ICO_EXT['.exe'][16] = "../control_images/iconos/icono16_exe.gif";

$ICO_EXT['.exe'][32] = "../control_images/iconos/icono32_exe.gif";



$ICO_EXT['.gif'][16] = "../control_images/iconos/icono16_gif.gif";

$ICO_EXT['.gif'][32] = "../control_images/iconos/icono32_gif.gif";



$ICO_EXT['.htm'][16] = "../control_images/iconos/icono16_htm.gif";

$ICO_EXT['.htm'][32] = "../control_images/iconos/icono32_htm.gif";



$ICO_EXT['.html'][16] = "../control_images/iconos/icono16_htm.gif";

$ICO_EXT['.html'][32] = "../control_images/iconos/icono32_htm.gif";



$ICO_EXT['.jpg'][16] = "../control_images/iconos/icono16_jpg.gif";

$ICO_EXT['.jpg'][32] = "../control_images/iconos/icono32_jpg.gif";



$ICO_EXT['.mov'][16] = "../control_images/iconos/icono16_mov.gif";

$ICO_EXT['.mov'][32] = "../control_images/iconos/icono32_mov.gif";



$ICO_EXT['.mp3'][16] = "../control_images/iconos/icono16_mp3.gif";

$ICO_EXT['.mp3'][32] = "../control_images/iconos/icono32_mp3.gif";



$ICO_EXT['.pdf'][16] = "../control_images/iconos/icono16_pdf.gif";

$ICO_EXT['.pdf'][32] = "../control_images/iconos/icono32_pdf.gif";



$ICO_EXT['.pps'][16] = "../control_images/iconos/icono16_ppt.gif";

$ICO_EXT['.pps'][32] = "../control_images/iconos/icono32_ppt.gif";



$ICO_EXT['.ppt'][16] = "../control_images/iconos/icono16_ppt.gif";

$ICO_EXT['.ppt'][32] = "../control_images/iconos/icono32_ppt.gif";



$ICO_EXT['.ppsx'][16] = "../control_images/iconos/icono16_ppt.gif";

$ICO_EXT['.ppsx'][32] = "../control_images/iconos/icono32_ppt.gif";



$ICO_EXT['.pptx'][16] = "../control_images/iconos/icono16_ppt.gif";

$ICO_EXT['.pptx'][32] = "../control_images/iconos/icono32_ppt.gif";



$ICO_EXT['.swf'][16] = "../control_images/iconos/icono16_swf.gif";

$ICO_EXT['.swf'][32] = "../control_images/iconos/icono32_swf.gif";



$ICO_EXT['.wav'][16] = "../control_images/iconos/icono16_avi.gif";

$ICO_EXT['.wav'][32] = "../control_images/iconos/icono32_avi.gif";



$ICO_EXT['.wma'][16] = "../control_images/iconos/icono16_avi.gif";

$ICO_EXT['.wma'][32] = "../control_images/iconos/icono32_avi.gif";



$ICO_EXT['.wmv'][16] = "../control_images/iconos/icono16_avi.gif";

$ICO_EXT['.wmv'][32] = "../control_images/iconos/icono32_avi.gif";



$ICO_EXT['.xls'][16] = "../control_images/iconos/icono16_xls.gif";

$ICO_EXT['.xls'][32] = "../control_images/iconos/icono32_xls.gif";



$ICO_EXT['.xlsx'][16] = "../control_images/iconos/icono16_xls.gif";

$ICO_EXT['.xlsx'][32] = "../control_images/iconos/icono32_xls.gif";



$ICO_EXT['.zip'][16] = "../control_images/iconos/icono16_zip.gif";

$ICO_EXT['.zip'][32] = "../control_images/iconos/icono32_zip.gif";

///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////

///////////////////////////////////////////////////////////

?>
