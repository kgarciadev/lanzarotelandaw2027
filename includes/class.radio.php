<?php

class Radio extends Elemento
{
    function __construct($datos=[])
    {
        $datos['type'] = 'radio';
        parent::__construct($datos);
    }

    function validar()
    {
        $valor = Campo::val($this->nombre);

        if (empty($valor) || !array_key_exists($valor, $this->options))
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
    }

    function pintar()
    {
        $this->previo_pintar();

        $disabled = $this->disabled ? ' disabled="disabled" ' : '';
        $html     = '';

        foreach ($this->options as $valor => $literal)
        {
            $checked = (Campo::val($this->nombre) == $valor) ? ' checked="checked" ' : '';
            $html .= "
                <label class=\"me-3\">
                    <input type=\"radio\" name=\"{$this->nombre}\" value=\"{$valor}\" {$checked} {$disabled}> {$literal}
                </label>";
        }

        return "
            {$this->previo_envoltorio}
            <div>{$html}</div>
            {$this->literal_error}
            {$this->post_envoltorio}
        ";
    }
}
