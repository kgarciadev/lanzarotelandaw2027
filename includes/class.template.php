<?php


class Template{


    public function __construct($templateDir='tpl')
    {
        $this->templateDir = rtrim($templateDir,'/');
    }    


    public function render($file,$vars=[])
    {
        $path = "{$this->templateDir}/{$file}.tpl";

        if (!file_exists($path))
            throw new Exception("La plantilla {$file} no existe en {$this->templateDir}");

        $contenido = file_get_contents($path);

        foreach($vars as $key => $valor)
        {
            $contenido = preg_replace('{{\s*'.preg_quote($key,'/').'\s*}}',htmlspecialchars($valor),$contenido);          
        }

        return $contenido;


    }

    static function seccion()
    {   
        $contenido = '';
        
        switch(Campo::val('seccion'))
        {
            case 'usuarios':
                               
                $contenido = UsuarioControlador::pintar();

            break;

            case 'productos':

                $contenido = ProductoControlador::pintar();

            break;

            default:


                $contenido = PortadaControlador::pintar();
                
            break;
        }

        return $contenido;

    }


    static function volver($url_volver,$h1)
    {
        return "
            <a href=\"{$url_volver}\" class=\"btn-solid theme-info mb-5\">Volver <i class=\"bi bi-arrow-return-left\"></i></a>
            <h1>{$h1}</h1>
        ";
    }



    static function header($titulo,$descripcion='')
    {
        $template = new Template();

        return $template->render('header',[
                    'titulo'      => $titulo
                    ,'descripcion' => '$descripcion'
            ]).
                $template->render('nav',[
                    'usuarios'      => Idioma::lit('usuarios')
                    ,'productos'    => Idioma::lit('productos')
            ])
        
        ;
    }



    static function footer()
    {
        $template = new Template();

        return $template->render('footer');
    }



}




