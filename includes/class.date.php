<?php

class Date extends Elemento
{
    public $edad_minima;

    function __construct($datos=[])
    {
        $datos['type']     = 'date';
        $this->edad_minima = empty($datos['edad_minima']) ? 0 : $datos['edad_minima'];
        parent::__construct($datos);
    }

    function validar()
    {
        $fecha = Campo::val($this->nombre);
        $valida = fecha_valida($fecha);

        if ($valida && $this->edad_minima)
        {
            $edad   = (new DateTime($fecha))->diff(new DateTime())->y;
            $valida = ($edad >= $this->edad_minima);
        }

        if (!$valida)
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
    }
}
