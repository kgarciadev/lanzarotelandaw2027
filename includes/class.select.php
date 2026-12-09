<?php

class Select extends Elemento
{
    function __construct($datos=[])
    {
        $datos['type'] = 'select';
        parent::__construct($datos);
    }

    function validar()
    {
        $valor = Campo::val($this->nombre);

        if (empty($valor) || !is_array($this->options) || !array_key_exists($valor, $this->options))
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
    }

    function pintar()
    {
        $this->previo_pintar();

        $html_options = '<option value="">'. Idioma::lit('seleccione') .'</option>';

        foreach ($this->options as $valor => $literal)
        {
            $selected = (Campo::val($this->nombre) == $valor) ? ' selected="selected" ' : '';
            $html_options .= "<option value=\"{$valor}\" {$selected}>{$literal}</option>";
        }

        $disabled = $this->disabled ? ' disabled="disabled" ' : '';

        return "
            {$this->previo_envoltorio}
            <select {$disabled} name=\"{$this->nombre}\" class=\"form-select\" id=\"id{$this->nombre}\">
                {$html_options}
            </select>
            {$this->literal_error}
            {$this->post_envoltorio}
        ";
    }
}
