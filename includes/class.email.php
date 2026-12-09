<?php

class Email extends Elemento
{
    public $unico;

    function __construct($datos=[])
    {
        $datos['type'] = 'email';
        $this->unico   = empty($datos['unico']) ? False : $datos['unico'];   // nombre del modelo, p.ej. 'Usuario'
        parent::__construct($datos);
    }

    function validar()
    {
        $email = Campo::val($this->nombre);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $this->error = True;
            Formulario::$numero_errores++;
        }
        elseif ($this->unico)
        {
            $modelo = new $this->unico();
            $datos  = $modelo->listado(['where' => [$this->nombre => $email]]);

            foreach ($datos['registros'] as $id => $registro)
            {
                if ($id != Campo::val('id'))          // en modi, el propio registro no cuenta
                {
                    $this->error = True;
                    Formulario::$numero_errores++;
                    break;
                }
            }
        }
    }
}
