<?php

class Producto extends Modelo
{
    public $tabla;

    function __construct()
    {
        $this->tabla = 'productos';
    }
}
