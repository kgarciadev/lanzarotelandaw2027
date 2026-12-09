<?php

class Textarea extends Elemento
{
    public $obligatorio;

    function __construct($datos=[])
    {
        $this->obligatorio = empty($datos['obligatorio']) ? False : True;
        parent::__construct($datos);
    }

    function validar()
    {
        // Campo opcional: solo valida si se marca como obligatorio
        if ($this->obligatorio && empty(Campo::val($this->nombre)))
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
    }

    function pintar()
    {
        $this->previo_pintar();

        return "
            {$this->previo_envoltorio}
            <textarea {$this->disabled} name=\"{$this->nombre}\" class=\"form-control\" id=\"id{$this->nombre}\" rows=\"4\">". Campo::val($this->nombre) ."</textarea>
            {$this->literal_error}
            {$this->post_envoltorio}
        ";
    }
}
