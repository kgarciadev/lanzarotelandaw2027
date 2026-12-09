
<?php

class Formulario
{
    static $elementos = [];
    static $numero_errores = 0;

    static $cabecera = '';
    static $entidad  = 'usuario';

    static function cargar_elemento($elemento)
    {
        self::$elementos[] = $elemento;
    }


    static function validacion()
    {
        if(Campo::val('paso'))
        {
            foreach (self::$elementos as $elemento)
            {
                $elemento->validar();
            }
            
        }

        return Formulario::$numero_errores;
    }


    static function sincro__form_bbdd($registro)
    {
        foreach($registro as $clave => $valor)
        {
            Campo::val($clave,$valor);
        }
    }


    static function disabled($disabled)
    {
        foreach (self::$elementos as $elemento)
        {
            $elemento->disabled = $disabled;
        }
    }
    
    static function cabecera($cabecera)
    {
        self::$cabecera = $cabecera;
    }


    static function pintar($action,$boton_enviar=false,$mensaje_exito=false,$metodo = 'POST')
    {
        $contenido = '';


        foreach (self::$elementos as $elemento)
        {
            $contenido .= $elemento->pintar();
        }

        $html_mensaje_exito = '';
        if ($mensaje_exito)
        {
            $html_mensaje_exito = "                                
                <div class=\"alert theme-success  mb-5 mt-5\" role=\"alert\">
                    <p>". Idioma::lit('operacion_exito') ."</p>
                </div>
            ";
        }

        $html_boton_alta = '';

        if($boton_enviar)
            $html_boton_alta = "<input type=\"submit\" class=\"theme-primary btn-solid btn-styled\" value=\"". OPERACION ." de ". self::$entidad ."\" />";


        return self::$cabecera . "
            {$html_mensaje_exito}
            <form id=\"formGeneral\" action=\"{$action}\" method=\"{$metodo}\">
            {$contenido}
            {$html_boton_alta}
            </form>
        
        ";

    }

}