<?php

class UsuarioControlador
{



    static function pintar()
    {
        $contenido = '';
        
        switch(Campo::val('oper'))
        {
            case 'cons':
                
                $contenido = self::cons();
            break;
            case 'modi':
                $contenido = self::modi();
            break;
            case 'baja':
                $contenido = self::baja();
            break;
            case 'alta':
                $contenido = self::alta();
            break;
            default:
                $contenido = self::listado();
            break;


        }



        return $contenido;
    }


    static function inicializar_elementos()
    {
        $paso               = new Hidden(['nombre' => 'paso']);
        $identificador      = new Hidden(['nombre' => 'id']);
        $nombre             = new Text(['nombre'=>'nombre']);
        $apellido1          = new Text(['nombre'=>'apellido1']);
        $apellido2          = new Text(['nombre'=>'apellido2']);
        $email              = new Email(['nombre'=>'email']);
        $fecha_nacimiento   = new Date(['nombre'=>'fecha_nacimiento']);

        $isla               = new Isla();
        $isla_id            = new Select(['nombre' => 'isla_id', 'options' => $isla->opciones()]);

        Formulario::cargar_elemento($paso);
        Formulario::cargar_elemento($identificador);
        Formulario::cargar_elemento($nombre);
        Formulario::cargar_elemento($apellido1);
        Formulario::cargar_elemento($apellido2);
        Formulario::cargar_elemento($email);
        Formulario::cargar_elemento($fecha_nacimiento);
        Formulario::cargar_elemento($isla_id);
    }

    static function cons()
    {
        define("OPERACION", 'Consulta');

        $usuario = new Usuario();
        
        $registro = $usuario->recuperar(Campo::val('id'));

        Formulario::sincro__form_bbdd($registro);

    
        self::inicializar_elementos();

        Formulario::disabled(" disabled=\"disabled\" ");


        Formulario::cabecera(Template::volver('/usuarios/listado/0', OPERACION ." de usuarios"));
        

        return Formulario::pintar('/usuarios/'.Campo::val('oper'));

    }
    static function modi()
    {
        define("OPERACION", 'Modificación');
        $usuario = new Usuario();
        

        self::inicializar_elementos();

        $exito = false;
        $boton_enviar = true;

        if(Campo::val('paso') == '1') 
        {
            if(!Formulario::validacion())
            {
                $datos_modificar = array();
                $datos_modificar['nombre']           = Campo::val('nombre');
                $datos_modificar['apellido1']        = Campo::val('apellido1');
                $datos_modificar['apellido2']        = Campo::val('apellido2');
                $datos_modificar['fecha_nacimiento'] = Campo::val('fecha_nacimiento');
                $datos_modificar['email']            = Campo::val('email');
                $datos_modificar['isla_id']          = Campo::val('isla_id');
                $exito = true;
                $boton_enviar = false;              
                $usuario->modificar($datos_modificar, Campo::val('id'));
                Formulario::disabled(" disabled=\"disabled\" ");
            }
        } else {
            $registro = $usuario->recuperar(Campo::val('id'));
            Formulario::sincro__form_bbdd($registro);
        }

        Campo::val('paso', 1);

        return Formulario::pintar('/usuarios/'.Campo::val('oper').'/'.Campo::val('id'), $boton_enviar, $exito);
    }
    static function baja()
    {
        define("OPERACION", 'Baja');
        $usuario = new Usuario();
        self::inicializar_elementos();
        
        if (Campo::val('paso') == '1')
        {
            $usuario->eliminar(Campo::val('id'));
            ob_clean();
            header('Location: /usuarios/listado/0');
            exit;
        }

        $registro = $usuario->recuperar(Campo::val('id'));
        Formulario::sincro__form_bbdd($registro);
        Formulario::disabled(' disabled="disabled" ');

        Campo::val('paso', 1);
        return Formulario::pintar('/usuarios/baja/'.Campo::val('id'), true);
    }
    
    static function alta()
    {
        define("OPERACION", 'Alta');
        $usuario = new Usuario();
        

        self::inicializar_elementos();

        $exito = false;
        $boton_enviar = true;

        if(Campo::val('paso') == '1') 
        {
            if(!Formulario::validacion())
            {
                $datos_alta = array();
                $datos_alta['nombre']           = Campo::val('nombre');
                $datos_alta['apellido1']        = Campo::val('apellido1');
                $datos_alta['apellido2']        = Campo::val('apellido2');
                $datos_alta['fecha_nacimiento'] = Campo::val('fecha_nacimiento');
                $datos_alta['email']            = Campo::val('email');
                $datos_alta['isla_id']          = Campo::val('isla_id');
                $exito = true;
                $boton_enviar = false;              
                $usuario->insertar($datos_alta);
                Formulario::disabled(" disabled=\"disabled\" ");
            }
        }

        Campo::val('paso', 1);

        return Formulario::pintar('/usuarios/'.Campo::val('oper'), $boton_enviar, $exito);
    }
    static function listado()
    {
        $contenido = '';

        $usuario = new Usuario();
        $isla    = new Isla();
        $islas   = $isla->opciones();


        $datos_usuarios = $usuario->listado([
            'limit'  => TOTAL_PAGINAS_LISTADO
            ,'offset' => Campo::val('pagina') * TOTAL_PAGINAS_LISTADO

        ]);

        $registros       = $datos_usuarios['registros'];
        $total_registros = $datos_usuarios['total_registros'];

                

        $contenido = "
            <a href=\"/usuarios/alta\" class=\"theme-primary btn-solid btn-styled\">
                ". Idioma::lit('alta_usuario') ." <i class=\"bi bi-plus-lg\"></i>
            </a>
            
            <table style=\"margin-top:15px\" class=\"table\">
                <thead>
                    <tr>
                        <th scope=\"col\">#</th>
                        <th scope=\"col\">ID</th>
                        <th scope=\"col\">". Idioma::lit('nombre') ."</th>
                        <th scope=\"col\">". Idioma::lit('apellido1') ."</th>
                        <th scope=\"col\">". Idioma::lit('apellido2') ."</th>
                        <th scope=\"col\">". Idioma::lit('fecha_nacimiento') ."</th>
                        <th scope=\"col\">". Idioma::lit('email') ."</th>
                        <th scope=\"col\">". Idioma::lit('isla_id') ."</th>
                    </tr>
                </thead>
                <tbody>
        ";




        foreach($registros as $id => $registro)
        {

            $modificacion = "<a class=\"btn-solid theme-primary\" href=\"/usuarios/modi/{$registro['id']}\"><i class=\"bi bi-pencil-square\"></i></a>";
            $baja         = "<a class=\"btn-solid theme-danger\" href=\"/usuarios/baja/{$registro['id']}\"><i class=\"bi bi-trash\"></i></a>";
            $consultar    = "<a class=\"btn-solid theme-primary\" href=\"/usuarios/cons/{$registro['id']}\"><i class=\"bi bi-search\"></i></a>";

            $contenido .= "
                <tr>
                    <td>{$consultar} {$modificacion} {$baja}</td>
                    <td>".$registro['id']."</td>
                    <td>".$registro['nombre']."</td>
                    <td>".$registro['apellido1']."</td>
                    <td>".$registro['apellido2']."</td>
                    <td>".formato_DDMMAAAA($registro['fecha_nacimiento'])."</td>
                    <td>".$registro['email']."</td>
                    <td>". ($islas[$registro['isla_id']] ?? '') ."</td>
                </tr>
            
            
            ";
            
        }

        $url_anterior = '';
        if (Campo::val('pagina') != "0")
        {   $pagina_anterior = Campo::val('pagina') - 1;
            $url_anterior = "<li class=\"page-item\"><a class=\"page-link\" href=\"/usuarios/listado/{$pagina_anterior}\">".Idioma::lit('anterior')."</a></li>";
        }



        $url_siguiente = '';

        if($total_registros > ((Campo::val('pagina') + 1) * TOTAL_PAGINAS_LISTADO))
        {
            $pagina_siguiente = Campo::val('pagina') + 1;
            $url_siguiente = "<li class=\"page-item\"><a class=\"page-link\" href=\"/usuarios/listado/{$pagina_siguiente}\">".Idioma::lit('siguiente')."</a></li>";
        }


        $contenido .= "
            </tbody>
        </table>
        <nav aria-label=\"Page navigation example\">
        <ul class=\"pagination\">
            {$url_anterior}
            {$url_siguiente}
            
        </ul>
        </nav>
        ";

        return $contenido;
        
    }


}