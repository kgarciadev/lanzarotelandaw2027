<?php

class Dni extends Elemento
{
    function __construct($datos=[])
    {
        parent::__construct($datos);          // type 'text': reutiliza el pintar() de Elemento
    }

    function validar()
    {
        $dni = strtoupper(Campo::val($this->nombre));

        if (!preg_match('/^[0-9]{8}[A-Z]$/', $dni))
            $valido = False;
        else
        {
            $letras = 'TRWAGMYFPDXBNJZSQVHLCKE';
            $valido = ($letras[substr($dni, 0, 8) % 23] == substr($dni, 8));
        }

        if (!$valido)
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
    }
}
