<?php

class ProductoControlador
{
    static function pintar()
    {
        Formulario::$entidad = 'producto';            // texto del botón: "Alta de producto"

        switch(Campo::val('oper'))
        {
            case 'cons':  $contenido = self::cons();    break;
            case 'modi':  $contenido = self::modi();    break;
            case 'baja':  $contenido = self::baja();    break;
            case 'alta':  $contenido = self::alta();    break;
            default:      $contenido = self::listado(); break;
        }

        return $contenido;
    }

    static function inicializar_elementos()
    {
        Formulario::cargar_elemento(new Hidden(['nombre' => 'paso']));
        Formulario::cargar_elemento(new Hidden(['nombre' => 'id']));
        Formulario::cargar_elemento(new Text(['nombre' => 'nombre']));
        Formulario::cargar_elemento(new Number(['nombre' => 'precio', 'minimo' => 0]));
        Formulario::cargar_elemento(new Number(['nombre' => 'stock',  'minimo' => 0]));
    }

    static function datos_formulario()             // evita repetir el array en alta y modi
    {
        return [
            'nombre' => Campo::val('nombre'),
            'precio' => Campo::val('precio'),
            'stock'  => Campo::val('stock'),
        ];
    }

    static function alta()
    {
        define("OPERACION", 'Alta');
        $producto = new Producto();
        self::inicializar_elementos();

        $exito = false;
        $boton_enviar = true;

        if (Campo::val('paso') == '1' && !Formulario::validacion())
        {
            $producto->insertar(self::datos_formulario());
            $exito = true;
            $boton_enviar = false;
            Formulario::disabled(' disabled="disabled" ');
        }

        Campo::val('paso', 1);
        return Formulario::pintar('/productos/alta', $boton_enviar, $exito);
    }

    static function modi()
    {
        define("OPERACION", 'Modificación');
        $producto = new Producto();
        self::inicializar_elementos();

        $exito = false;
        $boton_enviar = true;

        if (Campo::val('paso') == '1')
        {
            if (!Formulario::validacion())
            {
                $producto->modificar(self::datos_formulario(), Campo::val('id'));
                $exito = true;
                $boton_enviar = false;
                Formulario::disabled(' disabled="disabled" ');
            }
        }
        else
            Formulario::sincro__form_bbdd($producto->recuperar(Campo::val('id')));

        Campo::val('paso', 1);
        return Formulario::pintar('/productos/modi/'.Campo::val('id'), $boton_enviar, $exito);
    }

    static function baja()
    {
        define("OPERACION", 'Baja');
        $producto = new Producto();
        self::inicializar_elementos();

        if (Campo::val('paso') == '1')
        {
            $producto->eliminar(Campo::val('id'));
            ob_clean();
            header('Location: /productos/listado/0');
            exit;
        }

        Formulario::sincro__form_bbdd($producto->recuperar(Campo::val('id')));
        Formulario::disabled(' disabled="disabled" ');
        Campo::val('paso', 1);
        return Formulario::pintar('/productos/baja/'.Campo::val('id'), true);
    }

    static function cons()
    {
        define("OPERACION", 'Consulta');
        $producto = new Producto();
        Formulario::sincro__form_bbdd($producto->recuperar(Campo::val('id')));
        self::inicializar_elementos();
        Formulario::disabled(' disabled="disabled" ');
        Formulario::cabecera(Template::volver('/productos/listado/0', OPERACION .' de productos'));
        return Formulario::pintar('/productos/cons');
    }

    static function listado()
    {
        $producto = new Producto();

        $datos = $producto->listado([
            'limit'   => TOTAL_PAGINAS_LISTADO
            ,'offset' => Campo::val('pagina') * TOTAL_PAGINAS_LISTADO
        ]);

        $contenido = "
            <a href=\"/productos/alta\" class=\"theme-primary btn-solid btn-styled\">". Idioma::lit('alta_producto') ."</a>
            <table style=\"margin-top:15px\" class=\"table\">
                <thead><tr>
                    <th>#</th><th>ID</th>
                    <th>". Idioma::lit('nombre') ."</th>
                    <th>". Idioma::lit('precio') ."</th>
                    <th>". Idioma::lit('stock') ."</th>
                </tr></thead>
                <tbody>
        ";

        foreach ($datos['registros'] as $id => $registro)
        {
            $contenido .= "
                <tr>
                    <td>
                        <a class=\"btn-solid theme-primary\" href=\"/productos/cons/{$id}\"><i class=\"bi bi-search\"></i></a>
                        <a class=\"btn-solid theme-primary\" href=\"/productos/modi/{$id}\"><i class=\"bi bi-pencil-square\"></i></a>
                        <a class=\"btn-solid theme-danger\"  href=\"/productos/baja/{$id}\"><i class=\"bi bi-trash\"></i></a>
                    </td>
                    <td>{$id}</td>
                    <td>{$registro['nombre']}</td>
                    <td>". number_format($registro['precio'], 2, ',', '.') ." €</td>
                    <td>{$registro['stock']}</td>
                </tr>
            ";
        }

        $contenido .= "</tbody></table>";

        // Paginación: igual que en UsuarioControlador cambiando /usuarios/ por /productos/

        return $contenido;
    }
}
