<?php

class Number extends Elemento
{
    public $minimo;
    public $maximo;

    function __construct($datos=[])
    {
        $datos['type'] = 'number';
        $this->minimo  = isset($datos['minimo']) ? $datos['minimo'] : 0;
        $this->maximo  = isset($datos['maximo']) ? $datos['maximo'] : PHP_INT_MAX;
        parent::__construct($datos);
    }

    function validar()
    {
        $valor = Campo::val($this->nombre);

        if (!is_numeric($valor) || $valor < $this->minimo || $valor > $this->maximo)
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
    }
}
