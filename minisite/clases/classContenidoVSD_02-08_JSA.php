<?php

class ContenidoVSD{
       
        var $oDB;
        
        function ContenidoVSD($objConexion){
                $this->oDB=new ODBCmanager($objConexion);
        }
        
        function getMenuPrincipal($idIdioma = false){
                $idIdioma=$this->getIdioma($idIdioma);
                /*$sql="SELECT
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo, vsd_et2_contenido_traduccion.id_contenido
                FROM vsd_et2_contenido inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                where indice=0 and activa=1 and id_grupo=0
                order by ord";*/
                $sql="SELECT *,
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo, 
                vsd_et2_contenido_traduccion.id_contenido
                FROM vsd_et2_contenido inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                WHERE indice=0 and activa=1 and id_grupo=0 and id_ficha=0 and id_idioma=$idIdioma
                order by ord";
                return $this->oDB->queryToArray($sql);
        }
        
        function getSubMenu($idContenido,$idGrupo=0,$idIdioma = false){
                               
                        $idIdioma=$this->getIdioma($idIdioma);
                        
                if($idContenido==0){
                        return array();
                }
                /*$sql="SELECT
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo, vsd_et2_contenido_traduccion.id_contenido
                FROM vsd_et2_contenido inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                where indice=$idContenido and activa=1 and id_grupo=0
                order by ord";*/
                $sql="SELECT
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo, 
                vsd_et2_contenido_traduccion.id_contenido
                FROM vsd_et2_contenido inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                WHERE indice=$idContenido and activa=1 and id_grupo=$idGrupo and id_ficha=0 and id_idioma=$idIdioma
                order by ord";
               // echo $sql;
                $array= $this->oDB->queryToArray($sql);
              //  print_r($array);
                return $array;
        }
        
        function getMenuSecundario($idIdioma = false){
               
                $idIdioma=$this->getIdioma($idIdioma);
                /*$sql="SELECT
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo, vsd_et2_contenido_traduccion.id_contenido
                FROM vsd_et2_contenido inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                where indice=0 and activa=1 and id_grupo=2
                order by ord";*/
                $sql="SELECT
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
                vsd_et2_contenido_traduccion.id_contenido
                FROM vsd_et2_contenido
                inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                WHERE indice=0 and activa=1 and id_grupo=2 and id_ficha=0 and id_idioma=$idIdioma
                order by ord";
                return $this->oDB->queryToArray($sql);
        }
        
        function getContenido($idContenido,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Nombre, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Titulo, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Detalle

                FROM vsd_et2_contenido_traduccion

                WHERE id_contenido =$idContenido and id_idioma=$idIdioma ";

                $array=$this->oDB->queryToArray($sql);

                return $array[0];

        }

        

        function getNoticias($from=null,$qty=null,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT dato,vsd_et2_objetos_traduccion.id_contenido,

                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Título,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Copete,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Imagen,
                
                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Video,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',5),'[_VSD_]',-(1)) Texto,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',6),'[_VSD_]',-(1)) Fecha,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',7),'[_VSD_]',-(1)) Destacado

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=0 and activa=1 and id_grupo=0 and id_idioma=$idIdioma

                order by vsd_et2_objetos_traduccion.id_contenido desc

                ";

                if(!is_null($from)){

                        $sql.=" LIMIT $from, $qty " ;

                }
                
                

                return $this->oDB->queryToArray($sql);

        }

        

        function getNoticia($idNoticia,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT dato,vsd_et2_objetos_traduccion.id_contenido,

                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Copete,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Imagen,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Video,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',5),'[_VSD_]',-(1)) Texto,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',6),'[_VSD_]',-(1)) Fecha,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',7),'[_VSD_]',-(1)) Destacado

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=0 and activa=1  and id_grupo=0 and id_idioma=$idIdioma and vsd_et2_objetos_traduccion.id_contenido=$idNoticia";

                $array= $this->oDB->queryToArray($sql);

                return $array[0];

        }

        

        function getUltimasNoticias($idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT dato,vsd_et2_objetos_traduccion.id_contenido,

                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Copete,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Imagen,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Video,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',5),'[_VSD_]',-(1)) Texto,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',6),'[_VSD_]',-(1)) Fecha,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',7),'[_VSD_]',-(1)) Destacado

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=0 and activa=1 and id_grupo=0 and id_idioma=$idIdioma and SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',7),'[_VSD_]',-(1))!=1

                order by SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',6),'[_VSD_]',-(1)) desc LIMIT 0,3";

                return $this->oDB->queryToArray($sql);

        }

        

        function getNoticiasDestacadas($cant,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT dato,vsd_et2_objetos_traduccion.id_contenido,

                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Copete,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Imagen,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Video,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',5),'[_VSD_]',-(1)) Texto,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',6),'[_VSD_]',-(1)) Fecha,

                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',7),'[_VSD_]',-(1)) Destacado
                
                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=0 and activa=1 and id_grupo=0 and id_idioma=$idIdioma and SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',7),'[_VSD_]',-(1))=1

                order by SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',6),'[_VSD_]',-(1)) desc LIMIT 0,$cant";

                return $this->oDB->queryToArray($sql);

        }

        

        function getCantNoticias($idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT

                COUNT(*) as cantidad

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=0 and activa=1 and id_grupo=0 and id_idioma=$idIdioma";

                $array=$this->oDB->queryToArray($sql);

                return $array[0]['cantidad'];

        }

        

        function getVideos($from=null,$qty=null,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT 

                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo, SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Video, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) )  Descripcion, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 4 ) , '[_VSD_]' , - ( 1 ) )  Fecha, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 5 ) , '[_VSD_]' , - ( 1 ) )  Destacado,

                vsd_et2_objetos_traduccion.id_contenido, 

                dato

                FROM vsd_et2_objetos

                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido

                WHERE id_tipo =3

                AND activa =1

                AND id_grupo =0
                
                and id_idioma=$idIdioma

                ORDER BY vsd_et2_objetos_traduccion.id_contenido DESC";

                if(!is_null($from)){

                        $sql.=" LIMIT $from, $qty " ;

                }

                return $this->oDB->queryToArray($sql);

        }

        

        function getVideosDestacados($from=null,$qty=null,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT

                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo, SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Video, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) )  Descripcion, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 4 ) , '[_VSD_]' , - ( 1 ) )  Fecha, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 5 ) , '[_VSD_]' , - ( 1 ) )  Destacado,

                vsd_et2_objetos_traduccion.id_contenido, 

                dato

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=3 and activa=1 and id_grupo=0 and id_idioma=$idIdioma and SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',5),'[_VSD_]',-(1))=1

                order by vsd_et2_objetos_traduccion.id_contenido desc";

                if(!is_null($from)){

                        $sql.=" LIMIT $from, $qty " ;

                }

                return $this->oDB->queryToArray($sql);

        }

        

        function getCantVideos($idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT

                COUNT(*) as cantidad

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=3 and activa=1 and id_grupo=0 and id_idioma=$idIdioma ";

                $array=$this->oDB->queryToArray($sql);

                return $array[0]['cantidad'];

        }

        

        function getVideo($idVideo,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT 

                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo, SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Video, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) )  Descripcion, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 4 ) , '[_VSD_]' , - ( 1 ) )  Fecha, 

                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 5 ) , '[_VSD_]' , - ( 1 ) )  Destacado,

                vsd_et2_objetos_traduccion.id_contenido, 

                dato

                FROM vsd_et2_objetos

                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido

                WHERE id_tipo =3

                AND activa =1

                AND id_grupo =0

                AND vsd_et2_objetos_traduccion.id_contenido=$idVideo

                and id_idioma=$idIdioma";

                $array=$this->oDB->queryToArray($sql);

                return $array[0];

        }

        

        

        function getLinks($idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

               /* $sql="SELECT
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Fecha,
                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Titulo,
                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Link
                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
                where id_tipo=6 and activa=1 and id_idioma=$idIdioma
                order by vsd_et2_objetos_traduccion.id_contenido desc";*/
                
                $sql="SELECT
                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Fecha,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Titulo,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Link,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 4 ) , '[_VSD_]' , - ( 1 ) ) Descripcion
                FROM vsd_et2_objetos
                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
                WHERE id_tipo =6
                and id_idioma=$idIdioma
                AND activa =1
                ORDER BY vsd_et2_objetos_traduccion.id_contenido DESC";
				//echo $sql;
                return $this->oDB->queryToArray($sql);

        }

        

        function getBanner($idContenido,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                /*$sql="SELECT
                vsd_et2_objetos_traduccion.id_contenido,
                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Imagen,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Fecha
                FROM vsd_et2_objetos
                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido INNER JOIN vsd_et2_asignacion ON vsd_et2_asignacion.id_obj=vsd_et2_objetos_traduccion.id_contenido
                WHERE id_tipo =7
                AND activa =1
                AND id_grupo =0
                AND id_cat=$idContenido
                and id_idioma=$idIdioma
                ORDER BY vsd_et2_objetos_traduccion.id_contenido DESC LIMIT 0,1";*/

                /*El union es porque trae el banner de la categoría y después el de la home y pone el primero que encuentra*/
                $sql="SELECT
                vsd_et2_objetos_traduccion.id_contenido,
                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Imagen,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Fecha
                FROM vsd_et2_objetos
                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido INNER JOIN vsd_et2_asignacion ON vsd_et2_asignacion.id_obj=vsd_et2_objetos_traduccion.id_contenido
                WHERE id_tipo =7
                AND activa =1
                AND id_grupo =0
                AND id_cat=$idContenido
                and id_idioma=$idIdioma
                
                UNION
                
                SELECT
                vsd_et2_objetos_traduccion.id_contenido,
                'Default Banner' Titulo,
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Imagen,
                Null Fecha
                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion
                on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
                where id_tipo=10 and activa=1 and id_idioma=$idIdioma

                LIMIT 0,1";

                $array=$this->oDB->queryToArray($sql);

                return $array[0];

        }

        

        function getTituloPagina($idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

            return tit_pagina;

        }

        

        function getFotos($from=null,$qty=null,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT

                  vsd_et2_objetos_traduccion.id_contenido,

                  SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Descripcion,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Archivo,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Fecha

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion

                on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=2 and id_idioma=$idIdioma

                order by vsd_et2_objetos_traduccion.id_contenido desc";

                if(!is_null($from)){

                        $sql.=" LIMIT $from, $qty " ;

                }

                return $this->oDB->queryToArray($sql);

        }

        

        function getFotosDestacados($from=null,$qty=null,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT

                  vsd_et2_objetos_traduccion.id_contenido,

                  SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Descripcion,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Archivo,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Fecha

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion

                on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=2 and id_idioma=$idIdioma

                order by vsd_et2_objetos_traduccion.id_contenido desc";

                if(!is_null($from)){

                        $sql.=" LIMIT $from, $qty " ;

                }

                return $this->oDB->queryToArray($sql);

        }

        

        function getCantFotos($idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT

                COUNT(*) as cantidad

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion

                on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=2 and id_idioma=$idIdioma ";

                $array=$this->oDB->queryToArray($sql);

                return $array[0]['cantidad'];

        }

        

        function getFoto($idFoto,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT

                  vsd_et2_objetos_traduccion.id_contenido,

                  SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Descripcion,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Archivo,

                  SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Fecha

                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion

                on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido

                where id_tipo=2 and id_idioma=$idIdioma AND vsd_et2_objetos_traduccion.id_contenido=$idFoto ";

                $array=$this->oDB->queryToArray($sql);

                return $array[0];

        }

        

        function getEncabezado($idContenido,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                /*$sql="SELECT
                vsd_et2_objetos_traduccion.id_contenido,
                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Imagen,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Fecha
                FROM vsd_et2_objetos
                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido INNER JOIN vsd_et2_asignacion ON vsd_et2_asignacion.id_obj=vsd_et2_objetos_traduccion.id_contenido
                WHERE id_tipo =5
                AND activa =1
                AND id_grupo =0
                AND id_cat=$idContenido
                and id_idioma=$idIdioma
                ORDER BY vsd_et2_objetos_traduccion.id_contenido DESC LIMIT 0,1"; */

                /*El union es porque trae el Encabezado de la categoría y después el de la home y pone el primero que encuentra*/
                $sql="SELECT
                vsd_et2_objetos_traduccion.id_contenido,
                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) ) Imagen,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Fecha
                FROM vsd_et2_objetos
                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido INNER JOIN vsd_et2_asignacion ON vsd_et2_asignacion.id_obj=vsd_et2_objetos_traduccion.id_contenido
                WHERE id_tipo =8
                AND activa =1
                AND id_grupo =0
                AND id_cat=$idContenido
                and id_idioma=$idIdioma

                UNION

                SELECT
                vsd_et2_objetos_traduccion.id_contenido,
                'Dafault Encabezado' Titulo,
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Imagen,
                null Fecha
                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion
                on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
                where id_tipo=11 and activa=1 and id_idioma=$idIdioma

                LIMIT 0,1";

                $array=$this->oDB->queryToArray($sql);

                return $array[0];

        }

        function getDownloadsRelacionados($idContenido,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Descripcion,
                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Documento,
                vsd_et2_contenido_traduccion.id_traduccion as id_contenido
                FROM vsd_et2_contenido_traduccion
                inner join vsd_et2_contenido on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                where vsd_et2_contenido_traduccion.id_contenido=$idContenido
                and id_ficha=1
                and activa=1
                and id_idioma=$idIdioma
                ";

                return $this->oDB->queryToArray($sql);

        }
        

        function getCategoriasRelacionadas($idContenido){

                $sql="SELECT
                id2, 
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo
                FROM
                vsd_et2_contenido_relaciones INNER JOIN vsd_et2_contenido_traduccion ON vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido_relaciones.id2
                where id1=$idContenido
                and id_ficha=0
                union
                select id1, SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo
                from vsd_et2_contenido_relaciones inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido_relaciones.id1
                where
                id2=$idContenido
                and bidireccional=1
                and id_ficha=0
                ";
                return $this->oDB->queryToArray($sql);

        }

        function getVideosRelacionados($idContenido,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT
             SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo, 
             SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Video,
             SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) )  Descripcion,
             SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 4 ) , '[_VSD_]' , - ( 1 ) )  Fecha,
             SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 5 ) , '[_VSD_]' , - ( 1 ) )  Destacado,
             vsd_et2_objetos_traduccion.id_contenido
             FROM vsd_et2_objetos
             INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido inner join vsd_et2_asignacion on vsd_et2_asignacion.id_obj=vsd_et2_objetos_traduccion.id_contenido
             WHERE id_tipo =3
             AND activa =1
             AND id_grupo =0
             and id_idioma=$idIdioma
             and id_cat=$idContenido
             ";
            return $this->oDB->queryToArray($sql);

        }
        
        function getFotosRelacionadas($idContenido,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT
                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo, 
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Foto,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) )  Descripcion,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 4 ) , '[_VSD_]' , - ( 1 ) )  Fecha,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 5 ) , '[_VSD_]' , - ( 1 ) )  Destacado,
                vsd_et2_objetos_traduccion.id_contenido
                FROM vsd_et2_objetos
                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido inner join vsd_et2_asignacion on vsd_et2_asignacion.id_obj=vsd_et2_objetos_traduccion.id_contenido
                WHERE id_tipo =2
                AND activa =1
                AND id_grupo =0
                and id_idioma=$idIdioma
                and id_cat=$idContenido
                ";

                return $this->oDB->queryToArray($sql);

        }


        function getNoticiasRelacionadas($idContenido,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);

                $sql="SELECT
                SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) Titulo, 
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) Video,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) )  Descripcion,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 4 ) , '[_VSD_]' , - ( 1 ) )  Fecha,
                SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 5 ) , '[_VSD_]' , - ( 1 ) )  Destacado,
                vsd_et2_objetos_traduccion.id_contenido
                FROM vsd_et2_objetos
                INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido inner join vsd_et2_asignacion on vsd_et2_asignacion.id_obj=vsd_et2_objetos_traduccion.id_contenido
                WHERE id_tipo =0
                AND activa =1
                AND id_grupo =0
                and id_idioma=$idIdioma
                and id_cat=$idContenido
                ";

                return $this->oDB->queryToArray($sql);

       

        }
        
        function getDownload($idTraduccion,$idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);
                
                $sql="SELECT
                SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo,
                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Descripcion,
                SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Documento,
                vsd_et2_contenido_traduccion.id_traduccion as id_contenido
                FROM vsd_et2_contenido_traduccion
                inner join vsd_et2_contenido on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                where id_ficha=1 and activa=1 and id_idioma=$idIdioma
                        and vsd_et2_contenido_traduccion.id_traduccion=$idTraduccion";

                $array=$this->oDB->queryToArray($sql);

                return $array[0];
        }
        
        
        function getRutaBanner($idContenido){
                $aBanner=$this->getBanner($idContenido);
                
                if(is_file('../contenido/objetos/'.$aBanner['Imagen'])){
                        $rutaBanner='../contenido/objetos/'.$aBanner['Imagen'];
                }
                else{
                        $rutaBanner='img/header2.jpg';
                }
                
                return $rutaBanner;
        }
        
        function getRutaEncabezado($idContenido){
                $aEncabezado=$this->getEncabezado($idContenido);
                
                if(is_file('../contenido/objetos/'.$aEncabezado['Imagen'])){
                        $rutaEncabezado='../contenido/objetos/'.$aEncabezado['Imagen'];
                }
                else{
                        $rutaEncabezado='img/canias.jpg';
                }
                //echo $rutaEncabezado;
                return $rutaEncabezado;
        }


        function getBuscado($from,$qty,$textoBuscado){
                /*$sql="SELECT
                   dato,
                   vsd_et2_objetos_traduccion.id_contenido,
                   SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Título,
                   SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',2),'[_VSD_]',-(1)) Copete,
                   SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',3),'[_VSD_]',-(1)) Imagen,
                   SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) Texto,
                   SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',5),'[_VSD_]',-(1)) Fecha,
                   SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',6),'[_VSD_]',-(1)) Destacado
                   FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
                   where id_tipo=0 and activa=1 
                   and(SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$textoBuscado%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$textoBuscado%')
                    order by vsd_et2_objetos_traduccion.id_contenido desc";
                return $this->oDB->queryToArray($sql);*/
                $sql="
                SELECT
                tipo,
                id_contenido,
                Titulo
                FROM (
                        SELECT
                                        'contenido' as tipo,
                                        vsd_et2_contenido_traduccion.id_contenido,
                                        SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo
                                        FROM vsd_et2_contenido 
                                        inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                                        where 
                                        activa=1 
                                        and id_idioma=1
                                        and ( SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$textoBuscado%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$textoBuscado%')
                                UNION
                                SELECT
                           'noticia' as tipo,
                           vsd_et2_objetos_traduccion.id_contenido,
                           SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo
                           FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
                           where id_tipo=0 and activa=1 
                           and(SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$textoBuscado%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$textoBuscado%')
                            
                        ) as tabla LIMIT $from, $qty";
                
                
                return $this->oDB->queryToArray($sql);
                
                
        }
                
        function getCantBuscado($textoBuscado){
                /*$sql="SELECT
                 COUNT(*) as cantidad
                 FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
                 where id_tipo=0 and activa=1 
                 and(SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$textoBuscado%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$textoBuscado%')
                 order by vsd_et2_objetos_traduccion.id_contenido desc";

                $array=$this->oDB->queryToArray($sql);

                return $array[0]['cantidad'];*/
                
                $sql="
                SELECT
                        COUNT(*) as cantidad
                                FROM vsd_et2_contenido 
                                inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
                                where 
                                activa=1 
                                and id_idioma=1
                                and ( SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$textoBuscado%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$textoBuscado%')
                        UNION
                        SELECT 
                                COUNT(*) as cantidad
                                FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
                where id_tipo=0 and activa=1 
                and(SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$textoBuscado%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$textoBuscado%')
                        ";
                
                $array=$this->oDB->queryToArray($sql);
                
                return $array[0]['cantidad']+$array[1]['cantidad'];
                
                
        }
                
        function getDatosFormContacto($idIdioma=false){
                
                $idIdioma=$this->getIdioma($idIdioma);
                
                $sql="SELECT
                        SUBSTRING_INDEX( dato, '[_VSD_]', 1 ) EncabezadoFormulario, 
                        SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 3 ) , '[_VSD_]' , - ( 1 ) ) EmailDestino, 
                        SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 2 ) , '[_VSD_]' , - ( 1 ) )  AsuntoEmail, 
                        SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 4 ) , '[_VSD_]' , - ( 1 ) )  EmailCC, 
                        SUBSTRING_INDEX( substring_index( dato, '[_VSD_]', 5 ) , '[_VSD_]' , - ( 1 ) )  RespuestaFormulario,
                        vsd_et2_objetos_traduccion.id_contenido
                        FROM vsd_et2_objetos
                        INNER JOIN vsd_et2_objetos_traduccion ON vsd_et2_objetos_traduccion.id_contenido = vsd_et2_objetos.id_contenido
                        where id_tipo=9
                        and activa=1
                        and id_idioma=$idIdioma LIMIT 0,1";
                $array=$this->oDB->queryToArray($sql);

                return $array[0];
        }
                
        function getBannerHome($idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);
                
                $sql="SELECT
             vsd_et2_objetos_traduccion.id_contenido,
             SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Banner
             FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion
             on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
             where id_tipo=10 and activa=1 and id_idioma=$idIdioma
             limit 0,1";

                $array=$this->oDB->queryToArray($sql);

                $arrayData=$array[0];


                if(is_file('../contenido/objetos/'.$arrayData['Banner'])){
                        $ruta='../contenido/objetos/'.$arrayData['Banner'];
                }
                else{
                        $ruta='img/header2.jpg';
                }

                return $ruta;
        }
        


        function getEncabezadoHome($idIdioma = false){
                
                $idIdioma=$this->getIdioma($idIdioma);
                
                $sql="SELECT
              vsd_et2_objetos_traduccion.id_contenido,
              SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Encabezado
              FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion
              on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
              where id_tipo=11 and activa=1 and id_idioma=$idIdioma
              limit 0,1";

                $array=$this->oDB->queryToArray($sql);

                $arrayData=$array[0];


                if(is_file('../contenido/objetos/'.$arrayData['Encabezado'])){
                        $ruta='../contenido/objetos/'.$arrayData['Encabezado'];
                }
                else{
                        $ruta='img/canias.jpg';
                }
                return $ruta;
        }
        
        function getIdioma($idIdioma){
                if($idIdioma===false){
                        return $_SESSION['CONTROL']['IDIOMA'];
                }
                else{
                        return $idIdioma;
                }
        }
        
        function getBusquedaAvanzada($arrayData,$qty,$idIdioma=false){
        	$idIdioma=$this->getIdioma($idIdioma);
        	$busqueda=$arrayData['texto'];
        	$from=$arrayData['inicio'];
        	$video=(isset($arrayData['video']) && $arrayData['video']=='1')? true:false;
        	$noticia=(isset($arrayData['noticia']) && $arrayData['noticia']=='1')? true:false;
        	$contenido=(isset($arrayData['contenido']) && $arrayData['contenido']=='1')? true:false;
        	$foto=(isset($arrayData['foto']) && $arrayData['foto']=='1')? true:false;
        	$aSelects=array();
        	$sql=" SELECT
        	tipo,
        	id_contenido,
        	Titulo
        	FROM ( ";
        	if($video || $noticia || $foto){
        		if($video){
        			$aTipos['video']=3;
        		}
        		if($foto){
        			$aTipos['foto']=2;
        		}
        		if($noticia){
        			$aTipos['noticia']=0;
        		}
        		foreach($aTipos as $ind=> $val){
	        		$aSelects[]=" 
	        		SELECT 
					'$ind' as tipo,
					vsd_et2_objetos_traduccion.id_contenido,
					SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo
					FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
					WHERE activa=1 and id_idioma=$idIdioma and id_tipo = $val
					and(SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$busqueda%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$busqueda%') ";
        		}
        	}
        	if($contenido){
        		$aSelects[]=" 
        		SELECT 
        		'contenido' as tipo,
        		vsd_et2_contenido_traduccion.id_contenido,
        		SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) Titulo
        		FROM vsd_et2_contenido inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
        		where activa=1 and id_idioma=$idIdioma 
        		and(SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$busqueda%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$busqueda%') ";
        	}
        	$sql.=implode(' UNION ',$aSelects);
        	$sql.=" ) as tabla LIMIT $from, $qty";
        	
        	if(count($aSelects)==0){
        		return array();
        	}
        	else{
        		//echo $sql;
        		return  $this->oDB->queryToArray($sql);
        	}
        }
        
        function getCantBusquedaAvanzada($arrayData,$idIdioma=false){
        	$idIdioma=$this->getIdioma($idIdioma);
        	
        	$busqueda=$arrayData['texto'];
        	$video=(isset($arrayData['video']) && $arrayData['video']=='1')? true:false;
        	$noticia=(isset($arrayData['noticia']) && $arrayData['noticia']=='1')? true:false;
        	$contenido=(isset($arrayData['contenido']) && $arrayData['contenido']=='1')? true:false;
        	$foto=(isset($arrayData['foto']) && $arrayData['foto']=='1')? true:false;
        	$aSelects=array();
        	$sql=" SELECT
        	cantidad
        	FROM ( ";
        	if($video || $noticia || $foto){
        		if($video){
        			$aTipos['video']=3;
        		}
        		if($foto){
        			$aTipos['foto']=2;
        		}
        		if($noticia){
        			$aTipos['noticia']=0;
        		}
        		foreach($aTipos as $ind=> $val){
	        		$aSelects[]=" 
	        		SELECT 
					COUNT(*) as cantidad
					FROM vsd_et2_objetos inner join vsd_et2_objetos_traduccion on vsd_et2_objetos_traduccion.id_contenido=vsd_et2_objetos.id_contenido
					WHERE activa=1 and id_idioma=$idIdioma and id_tipo = $val
					and(SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$busqueda%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$busqueda%') ";
        		}
        	}
        	if($contenido){
        		$aSelects[]=" 
        		SELECT 
        		COUNT(*) as cantidad
        		FROM vsd_et2_contenido inner join vsd_et2_contenido_traduccion on vsd_et2_contenido_traduccion.id_contenido=vsd_et2_contenido.id_contenido
        		where activa=1 and id_idioma=$idIdioma 
        		and(SUBSTRING_INDEX( dato , '[_VSD_]', 1 ) like '%$busqueda%' or SUBSTRING_INDEX(substring_index(dato,'[_VSD_]',4),'[_VSD_]',-(1)) like '%$busqueda%') ";
        	}
        	$sql.=implode(' UNION ',$aSelects);
        	$sql.=" ) as tabla ";
        	
        	if(count($aSelects)==0){
        		return 0;
        	}
        	else{
        		$array=$this->oDB->queryToArray($sql);
        		$cant=0;
        		foreach($array as $item){
        			$cant+=$item['cantidad'];
        		}
        		return $cant;
        	}
        }
        
        function getRutaMenu($idContenido,$idGrupo=0,$idIdioma = false){
        	$array=array();
        	if($idContenido==0){
        		return array();
        	}
        	$data=$this->getIdContenidoPadre($idContenido,$idGrupo,$idIdioma);
        	while($data['indice']!=0){
        		$array[$data['indice']]=$data['Titulo'];
        		$data=$this->getIdContenidoPadre($data['indice'],$idGrupo,$idIdioma);
        	}
        	return array_reverse($array,true);
        }
        
        function getIdContenidoPadre($idContenido,$idGrupo=0,$idIdioma = false){
                               
                $idIdioma=$this->getIdioma($idIdioma);
                 $array=array();       
                
                $sql="SELECT
                C.indice,
                SUBSTRING_INDEX( vsd_et2_contenido_traduccion.dato , '[_VSD_]', 1 ) Titulo
                FROM vsd_et2_contenido C
                INNER JOIN  vsd_et2_contenido_traduccion ON vsd_et2_contenido_traduccion.id_contenido=C.indice
                WHERE C.id_contenido=$idContenido 
                AND C.activa=1 
                
                AND vsd_et2_contenido_traduccion.id_ficha=0 
                AND vsd_et2_contenido_traduccion.id_idioma=$idIdioma";
               // echo $sql;
                $array= $this->oDB->queryToArray($sql);
               return $array[0];
        }
}

?>
