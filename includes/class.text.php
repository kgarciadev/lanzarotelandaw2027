<?php

class Text extends Elemento
{
    public $minimo;
    public $mensaje = '';

    function __construct($datos=[])
    {
        $this->minimo = empty($datos['minimo']) ? 0 : $datos['minimo'];
        parent::__construct($datos);
    }

    function validar()
    {
        $valor = Campo::val($this->nombre);

        if(empty($valor))
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
        elseif (mb_strlen($valor) < $this->minimo)
        {
            $this->error   = True;
            $this->mensaje = sprintf(Idioma::lit('error_caracteres'), Idioma::lit($this->nombre), $this->minimo);
            Formulario::$numero_errores++;
        }
    }

    // Igual que el del padre, pero cambia el texto del error si hay uno propio
    protected function previo_pintar()
    {
        parent::previo_pintar();

        if ($this->error && $this->mensaje)
            $this->literal_error = '<span class="errorspan">'. $this->mensaje .'</span>';
    }
}
