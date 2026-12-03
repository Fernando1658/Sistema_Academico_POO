<?php

class PersonaAcademica
{
    public $codigo;
    public $nombre;
    public $correo;

    public function __construct($codigo, $nombre, $correo)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->correo = $correo;
    }
}

class Docente extends PersonaAcademica
{
    public $especialidad;

    public function __construct($codigo, $nombre, $correo, $especialidad)
    {
        parent::__construct($codigo, $nombre, $correo);
        $this->especialidad = $especialidad;
    }
}
