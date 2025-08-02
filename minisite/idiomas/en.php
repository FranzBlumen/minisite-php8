<?

define('formatoFecha',                                        'm d Y'); // para validar. Opciones dia: d=15 / mes: m=05, M=May, F=Mayo / año: y=04, Y=2004

define('formatoFechaEj',                                'mm/dd/yyyy');

define('formatoFechaCalendario',                'mm/dd/yyyy'); // año siempre va yyyy, para el calendario desplegable

define('formatoFechaMostrar',                        'F d, Y');

define('formatoFechaMostrarCorta',                'M d, Y');

define('formatoFechaHoraMostrarCorta',        'M d, Y - H:m');

define('formatoNroMiles',                                ','); // separador de miles

define('formatoNroDecimales',                        '.'); // separador de decimales



define('prefijoLen',                                        'en');

//setlocale (LC_ALL,                                                 'en_EN');//english

setlocale (LC_TIME,                                         'en_EN');//english

define('charset',                                                'iso-8859-1');

define('GMT',                                                        'true');





////   MENU    ////////////////////////////////////

define('menuInicio',                        'Home');

define('menuSalir',                                'Logout');

///////////////////////////////////////////////////

///////////////////////////////////////////////////























///////////////////////  TEXTOS/////////////////////////////////////
define('tex_encuestas',						'Surveys');

define('tex_pass_incorrecta',				'User and password do not match');

define('tex_indique_encuestas',						'Please select the surveys you are interested in:');

define('tex_pass_enviada',					'You password has been succesfully sent to your email account');

define('tex_titulo_recupera_pass',			'Password Recovery');

define('tex_volver_sitio',					'Close this window');

define('tex_explicacion_recupera_pass',		'Fill in your username and the password will be sent yo your email account');


define('tex_error_debe_completar',			'You must complete the required fields');

define('tex_error_pass',			'The passwords do not match');

define('tex_error_mail',			'The email does not seem to be valid');

define('tex_error_user',			'The user name or the email have already been registered');

define('tex_registrado',			'You have succesfully registered.
      Our staff will shortly get in touch with you to inform the next steps you should follow');
	  
define('tex_invitacion_registracion',		'If you would like to access these surveys, you can apply by filling this');

define('tex_formulario',					'form');

define('tex_datosPersonales',				'Personal Data');

define('tex_direccion',						'Address');

define('tex_subtitulo_reg',					'Access Data');

define('tex_nombre',                        'Contact - Name');

define('tex_apellido',                      'Contact - Surname');

define('tex_ciudad',						'City');
define('tex_cp',							'Post Code');
define('tex_pais',							'Country');
define('tex_cargo',							'Contact - Charge');
define('tex_telefono',						'Contact - Telephone');
define('tex_provincia',						'Region');
define('tex_camposObligatorios',			'Obligatory');
define('tex_usuario',                      'User');

define('tex_email',                         'E-mail');

define('tex_pass',                          'Password');

define('tex_retipee_pass',                  'Retype Password');

define('tex_verEncPublicas',				'View Public Surveys');

define('tex_verEnc',						'View Surveys');

define('tex_registrarse',					'Sign In');

define('tex_olvido_pass',					'Have you forgotten your user or password ?');

define('tex_sobre_nosotros1',				'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus');

define('tex_sobre_nosotros2',				'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus');

define('tex_sobre_nosotros3',				'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus');

define('tex_titulo',                          'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Curabitur dapibus felis et nisi. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Curabitur ut urna eget nibh mollis aliquet. Praesent enim mauris, aliquet accumsan, condimentum ut, consequat a, ipsum. Aenean velit ante, gravida in, condimentum a, ullamcorper a, nunc. Integer tortor nisi, laoreet ut, ornare sit amet, egestas et, nisi. Curabitur leo elit, varius et, malesuada a, varius ut, leo. Aliquam vulputate facilisis sem. Nam condimentum, nisl ut mattis elementum.');

define('tex_vision',                          'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Curabitur dapibus felis et nisi. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Curabitur ut urna eget nibh mollis aliquet. Praesent enim mauris, aliquet accumsan, condimentum ut, consequat a, ipsum. Aenean velit ante, gravida in, condimentum a, ullamcorper a, nunc. Integer tortor nisi, laoreet ut, ornare sit amet, egestas et, nisi. Curabitur leo elit, varius et, malesuada a, varius ut, leo. Aliquam vulputate facilisis sem. Nam condimentum, nisl ut mattis elementum.');

define('tex_mision',                          'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Curabitur dapibus felis et nisi. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Curabitur ut urna eget nibh mollis aliquet. Praesent enim mauris, aliquet accumsan, condimentum ut, consequat a, ipsum. Aenean velit ante, gravida in, condimentum a, ullamcorper a, nunc. Integer tortor nisi, laoreet ut, ornare sit amet, egestas et, nisi. Curabitur leo elit, varius et, malesuada a, varius ut, leo. Aliquam vulputate facilisis sem. Nam condimentum, nisl ut mattis elementum.');

define('tex_valores',                          'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Pellentesque sed tellus. Pellentesque gravida, tortor ac congue dapibus, turpis massa consequat neque, feugiat dapibus est ante at neque. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Curabitur dapibus felis et nisi. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Curabitur ut urna eget nibh mollis aliquet. Praesent enim mauris, aliquet accumsan, condimentum ut, consequat a, ipsum. Aenean velit ante, gravida in, condimentum a, ullamcorper a, nunc. Integer tortor nisi, laoreet ut, ornare sit amet, egestas et, nisi. Curabitur leo elit, varius et, malesuada a, varius ut, leo. Aliquam vulputate facilisis sem. Nam condimentum, nisl ut mattis elementum.');

define('tex_subtitulo_titulo',                          'Subtitulo titulo');

define('tex_subtitulo_vision',                          'Subtitulo vision');

define('tex_subtitulo_mision',                          'Subtitulo mision');

define('tex_subtitulo_valores',                          'Subtitulo valores');

define('tex_ingles',									'english');

define('tex_espanol',									'spanish');

define('tex_register',									'Enter');

define('tex_quienes',									'about us');

define('tex_buscar',                                                                        'Search');

define('tex_destacado',                                 'Featured');

define('tex_home',                                      'Home');

define('tex_videos',                                    'Videos');

define('tex_fotos',                                     'Photos');

define('tex_contactenos',                               'Contact');

define('tex_enlaces',                                   'Links');

define('tex_saladeprensa',                              'PRESS ROOM');

define('tex_ultimasnoticias',                           'LAST NEWS');

define('tex_saladeprensafotos',                         'PRESS ROOM - PHOTOS');

define('tex_saladeprensavideos',                        'PRESS ROOM - VIDEOS');

define('tex_leermas',                                   'Read More');

define('tex_titulo',                                    'Title');

define('tex_contenido',                                 'Content');

define('tex_fecha',                                     'Date');

define('tex_contenidoenviado',                          'The content has been sent!');

define('tex_drsugarenviocontenido',                     'Dr Sugar: Sent Content');

define('tex_drsugarenvionoticia',                       'Dr Sugar: Sent News');

define('tex_enlacesrecomendados',                       'Recommended Links');

define('tex_contenidonoubicado',                        'Content Found');

define('tex_contenidorelacionado',                      'Related Content');

define('tex_categoriasrelacionadas',                    'Related Categories');

define('tex_categorias',                                'Related Categories');


define('tex_noticias',                                  'News');

define('tex_downloads',                                 'Downloads');

define('tex_contacto',                                  'Contact');

define('tex_debecompletarlosdatosparaenviaremail',      'You must complete all items to sent email');



define('tex_nombre',                                     'Name');

define('tex_apellido',                                   'Surname');

define('tex_email',                                      'E-mail');

define('tex_paisresidencia',                             'Country');

define('tex_comentarios',                                'Comments');

define('tex_elcontenidonopudoserubicado',                'The content could not be located to proceed the download');

define('tex_resultados',                                                                 'Search Results');

define('tex_buscador_avanzado',                                                                 'Advanced Search');



///////////////////////  FIN  TEXTOS DR SUGAR /////////////////////////////////////





























/////   A   ///////////////////////////////////////

define('tex_a',                                        'to');

define('tex_aceptar',                        'Accept');

define('tex_anterior',                        'Previous');

define('tex_apellido',                        'Surname');

define('tex_archivo',                        'File');

define('tex_asunto',                        'Subject');

define('tex_archivo_exportado',        'Last exported file');



/////   B   ///////////////////////////////////////

define('tex_banners',                        'Banners');

define('tex_bidireccional',                'Bidirectional');

define('tex_borrador',                        'Draft');

define('tex_borrar',                        'Clear');

define('tex_buscar',                        'Search');



/////   C   ///////////////////////////////////////

define('tex_calle',                                'Street');

define('tex_cambiar',                        'Change');

define('tex_cancelar',                        'Cancel');

define('tex_categorias',                      'Categories');

define('tex_cc',                                'CC');

define('tex_cerrar',                        'Close');

define('tex_ciudad',                        'City');

define('tex_claves',                        'Keys');

define('tex_codpostal',                        'ZIP');

define('tex_contenido',                        'Content');

define('tex_contrasenia',                'Password');

define('tex_comentarios',                'Comments');

define('tex_copyright',                        'CopyRight');

define('tex_creado',                        'Created');



/////   D   ///////////////////////////////////////

define('tex_de',                                'from');

define('tex_depto',                                'Flat');

define('tex_descripcion',                'Description');

define('tex_downloads',                        'Downloads');

define('tex_duracion',                        'Duration');



/////   E   ///////////////////////////////////////

define('tex_editar',                        'Edit');

define('tex_eliminada',                        'Deleted');

define('tex_eliminar',                        'Delete');

define('tex_email',                                'e-Mail');

define('tex_empresa',                        'Company');

define('tex_enviar',                        'Send');

define('tex_exportar_csv',                'Export CSV');

define('tex_exportar_lista',        'Full list');

define('tex_exportar_vista',        'Current view');



/////   F   ///////////////////////////////////////

define('tex_fecha',                                'Date');

define('tex_formulario',                'Form');



/////   G   ///////////////////////////////////////

define('tex_general',                        'General');

define('tex_guardar',                        'Save');



/////   H   ///////////////////////////////////////

define('tex_hora',                                'hour');

define('tex_hoy',                                'Today');

define('tex_hs',                                'Hs.');



/////   I   ///////////////////////////////////////

define('tex_idioma',                        'Language');

define('tex_imagen',                        'Image');

define('tex_invertir',                        'Invert');

define('tex_ips',                                'IPs');

define('tex_items',                                'Items');



/////   M   ///////////////////////////////////////

define('tex_mensaje',                        'Message');

define('tex_min',                                'min');

define('tex_minutos',                        'minutes');

define('tex_modificado',                'Modified');

define('tex_modificar',                        'Modify');

define('tex_mostrar',                        'Show');



/////   N   ///////////////////////////////////////

define('tex_navegadores',                'Browsers');

define('tex_ninguno',                        'None');

define('tex_nombre',                        'Name');

define('tex_noticia',                        'News');

define('tex_nro',                                'No.');

define('tex_nuevo',                                'New');



/////   O   ///////////////////////////////////////

define('tex_orden',                                'Order');

define('tex_otros',                                'Others');



/////   P   ///////////////////////////////////////

define('tex_pag',                                'Pag.');

define('tex_pais',                                'Country');

define('tex_paises',                        'Countries');

define('tex_para',                                'TO');

define('tex_permisos',                        'Permissions');

define('tex_piso',                                'Flat');

define('tex_por',                                'By');

define('tex_provincia',                        'State');

define('tex_publicado',                        'Published');

define('tex_publicar',                        'Publish');



/////   R   ///////////////////////////////////////

define('tex_raiz',                                'HOME');

define('tex_registros',                        'Records');

define('tex_relacionar',                'Relate to');



/////   S   ///////////////////////////////////////

define('tex_seg',                                'sec');

define('tex_siguiente',                        'Next');



/////   T   ///////////////////////////////////////

define('tex_tamano',                        'Size');

define('tex_telefono',                        'Phone');

define('tex_telefono2',                        'Fax');

define('tex_tipo',                                'Kind');

define('tex_titulo',                        'Title');

define('tex_todo',                                'View All');

define('tex_traduccion',                'Translation');

define('tex_traduciendo',                'Translating');



/////   U   ///////////////////////////////////////

define('tex_ubicacion',                        'Location');

define('tex_url',                                'URL');

define('tex_usuario',                        'User');

define('tex_usuarios',                        'Users');



/////   V   ///////////////////////////////////////

define('tex_ver',                                'View');

define('tex_vincular',                        'Attach');

define('tex_visitas',                        'visites');

define('tex_volver',                        'Back');



/////   Y   ///////////////////////////////////////

define('tex_y',                                        'and');





///////  FRASES     ///////////////////////////////

define('fra_backups_realizados',        'Previous Backups');

define('fra_bajar_copia',                        'Download to file');

define('fra_banners_disponibles',        'Available Banners');

define('tex_busquedas_anteriores',        'Previous search words');

define('fra_con_selec',                                'With selected...');

define('fra_cont_relacionado',                'Related');

define('fra_datos_email',                        'e-Mail data');

define('fra_dia_mas_visitas',                'More visited day');

define('fra_duracion_promedio',                'Average Duration');

define('fra_editar',                                'Click to Put/Edit content');

define('fra_editar_banner',                        'Edit Banner');

define('fra_editar_download',                'Edit Download');

define('fra_editar_elemento',                'Edit Element');

define('fra_editar_usuario',                'Edit User');

define('fra_elementos_disponibles',        'Available Elements');

define('fra_eliminar',                                'Delete from this translation');

define('fra_fecha_alta',                        'Creation date');

define('fra_guardando_datos',                'Saving data...');

define('fra_guardar_activado',                'Save and activate');

define('fra_guardar_cambios',                'Save changes');

define('fra_guardar_desactivado',        'Save and deactivate');

define('fra_guardar_en_borrador',        'Save as draft');

define('fra_guardar_server',                'Save to web server');

define('fra_hoja_confirmacion',                'Confirmation page');

define('fra_hoja_contenido',                'Content page');

define('fra_hora_mas_visitas',                'More visited hour');

define('fra_idioma_admin',                        'Administration language');

define('fra_idiomas_disponibles',        'Available languages');

define('fra_img_extra',                                'Extra images');

define('fra_ir_nuevo',                                'Go to New');

define('fra_meta_tags',                                'META Tags');

define('fra_mi_perfil',                                'My profile');

define('fra_mod_solo_esta_trad',        'Only in this translation');

define('fra_mod_todas_trad',                'In All of translations');

define('tex_nueva_busqueda',                'New search');

define('fra_nuevo_backup',                        'New Backup');

define('fra_nuevo_banner',                        'New Banner');

define('fra_nuevo_download',                'New Download');

define('fra_nuevo_elemento',                'New Element');

define('fra_nuevo_usuario',                        'New User');

define('fra_pasar_a_borrador',                'Save as draft');



define('fra_powered_by',                        'Powered by');

define('fra_promedio_mensual',                'Monthly average');

define('fra_resultados_busqueda',        'Search Results');

define('fra_sistemas_operativos',        'Operative Systems');

define('fra_subir_imagen',                        'Upload image');

define('fra_tipo_contenido',                'Content kind');

define('fra_derechos_reservados',        'All rights reserved');

define('fra_retipearContrasenia',        'Retype Password');

define('fra_titulo_pagina',                        'Page title');

define('fra_total_mes',                                'Total of Month');

define('fra_total_general',                        'General Total');

define('fra_ubicar_en',                                'Place on ...');

define('fra_relacionar_con',                'Relate with ...');

define('fra_visitas_diarias',                'Daily visites');

define('fra_visitas_hora',                        'Hour visites');

define('fra_visitas_dia',                        'Day visites');



//////        MENSAJES   ////////////////////////////////

define('msg_archivoEliminado',                'File was successfully deleted.');

define('msg_archivoBorrador',                'File was successfully saved as draft.');

define('msg_archivoPublicado',                'File was successfully published.');

define('msg_archivoGuardado',                'File was successfully saved.');

define('msg_bannerEliminado',                'Banner was successfully deleted.');

define('msg_bannerBorrador',                'Banner was successfully saved as draft.');

define('msg_bannerPublicado',                'Banner was successfully published.');

define('msg_cont_no_Borrar',                'Content of this page could be deleted since it contains another content pages in it. Move them to another location or delete them first.');

define('msg_cont_no_Borrar_especial','Special Content. It mustn\'t be deleted.');

define('msg_cont_eliminado',                'Content was successfully deleted.');

define('msg_cont_borrador',                        'Content was successfully saved as draft.');

define('msg_cont_publicado',                'Content was successfully published.');

define('msg_cont_desrelacionado',        'Content was successfully unrelated.');

define('msg_cont_relacionado',                'Content was successfully related.');

define('msg_cont_desubicado',                'Location was successfully deleted.');

define('msg_cont_ubicado',                        'Element was successfully located.');

define('msg_elemento_eliminado',        'Element was successfully deleted.');

define('msg_elemento_quitado',                'Element was successfully unattached from this page.');

define('msg_elemento_desvinculado',        'Element was successfully unattached.');

define('msg_idioma_cambiado',                'Language was successfully changed.');

define('msg_idiomaBorrador',                'Language was successfully saved as draft.');

define('msg_idiomaPublicado',                'Language was successfully published.');

define('msg_eliminar_hoja',                        'Delete this content page and all of its translations');



define('msg_usuarioEliminado',                'User was successfully deleted.');

define('msg_usuarioBorrador',                'User was successfully unactivated.');

define('msg_usuarioPublicado',                'User was successfully activated.');



define('msg_rusure_cont_cat',                '<strong>Atention:</strong> if you delete this content page all of its translations, if exists, will be deleted.<br><br>Are you sure to delete:');

define('msg_rusure_archivo',                'Are you sure to delete the file:');

define('msg_rusure_cont',                        'Are you sure to delete content of:');

define('msg_rusure_elemento',                'Are you sure to delete this Element');

define('msg_rusure_elementos_sel',        'Are you sure to delete the selected Elements');

define('msg_error_alta',                        'An error was occurred. Please, try again.');

define('msg_img_alta',                                'Image was successfully saved.');

define('msg_img_eliminada',                        'Image was successfully deleted.');

define('msg_traduccion_eliminada',        'Translation was successfully deleted.');

define('msg_elementos_eliminados',        'Selected Elements were successfully deleted.');

define('msg_elementos_borrador',        'Selected Elements were successfully saved as draft.');

define('msg_elementos_publicados',        'Selected Elements were successfully published.');

define('msg_datos_guardados',                'Data were successfully saved.');

define('msg_datos_vinculados',                'Data were successfully attached.');

define('msg_no_elementos',                        'No elements to show');

define('msg_no_registros',                        'No records');



define('msg_valid_debeSerNumero',        'must be a number.');

define('msg_valid_debeSerNumeroEnt','must be a number between');

define('msg_valid_debeSerEmail',        'must be an e-mail address.');

define('msg_valid_debeSerFecha',        'must be a valid date.');

define('msg_valid_obligatorio',                'is Required.');

define('msg_valid_ocurrieronErrores','The following errors occurred:');

define('msg_valid_passDebeSerIguales','Entered passwords are not coincident.');



/////   ERROR      ////////////////////////////////

define('err_file_archivoGrande',        'File is too heavy. Try with smaller one.');

define('err_file_archivoNoExiste',        'File doesn\'t exist or is empty.');

define('err_file_dirNoExiste',                'Folder doesn\'t exist or isn\'t a Folder.');

define('err_file_dirNoEspacio',                'Folder have not enough space.');

define('err_file_dirNoPerm',                'Folder have not Write permissions.');

define('err_file_archivoNoPerm',        'This file kind are not allowed.');

define('err_file_moverDestino',                'An error was occurred. It can\'t to move the file to target folder.');

define('err_file_posibleError',                'An error was occurred. It can\'t to upload the file. Try again.');

define('err_file_confNoPerm',                'Sending of files are not allowed in server configuration.');

define('err_file_archivoNoEncontrado','File was not found. Try again.');

define('err_file_archivoYaExiste',        'A file with a same name already exists in the target folder.');

define('err_down_noArchivo',                'File field is empty. Select "Browse".');

define('err_th_file_dirNoExiste',        'Thumbnails folder doesn\'t exist or isn\'t a Folder.');

define('err_th_file_dirNoPerm',                'Thumbnails Folder have not Write permissions.');

define('err_noGD',                                        'Thumbnails couldn\'t be created. Server has no GD support.');





define('enero',                        'January');

define('febrero',                'February');

define('marzo',                        'March');

define('abril',                        'April');

define('mayo',                        'May');

define('junio',                        'June');

define('julio',                        'July');

define('agosto',                'August');

define('septiembre',        'September');

define('octubre',                'October');

define('noviembre',                'November');

define('diciembre',                'December');



define('lunes',                        'Monday');

define('martes',                'Tuesday');

define('miercoles',                'Wednesday');

define('jueves',                'Thursday');

define('viernes',                'Friday');

define('sabado',                'Saturday');

define('domingo',                'Sunday');

?>
