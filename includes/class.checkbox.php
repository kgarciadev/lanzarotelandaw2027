<?php

class Checkbox extends Elemento
{
    public $obligatorio;

    function __construct($datos=[])
    {
        $datos['type']     = 'checkbox';
        $this->obligatorio = empty($datos['obligatorio']) ? False : True;
        parent::__construct($datos);
    }

    function validar()
    {
        // Si no se marca, el navegador NO envía el campo
        if ($this->obligatorio && Campo::val($this->nombre) != '1')
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
    }

    function pintar()
    {
        $this->previo_pintar();

        $checked  = (Campo::val($this->nombre) == '1') ? ' checked="checked" ' : '';
        $disabled = $this->disabled ? ' disabled="disabled" ' : '';

        return "
            {$this->previo_envoltorio}
            <div>
                <input type=\"checkbox\" name=\"{$this->nombre}\" value=\"1\" id=\"id{$this->nombre}\" {$checked} {$disabled}>
            </div>
            {$this->literal_error}
            {$this->post_envoltorio}
        ";
    }
}
