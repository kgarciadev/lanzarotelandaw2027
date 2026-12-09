<?php

class Isla extends Modelo
{
    public $tabla;

    function __construct()
    {
        $this->tabla = 'islas';
    }

    // Devuelve [id => nombre] listo para usar como 'options' de un Select
    function opciones()
    {
        $opciones = [];
        $datos    = $this->listado();

        foreach ($datos['registros'] as $id => $registro)
            $opciones[$id] = $registro['nombre'];

        return $opciones;
    }
}
