<?php

require_once __DIR__ . '/PersonaAcademica.php';

class Estudiante extends PersonaAcademica
{
    public $programaAcademico;

    public function __construct($codigo, $nombre, $correo, $programaAcademico)
    {
        parent::__construct($codigo, $nombre, $correo);
        $this->programaAcademico = $programaAcademico;
    }
}
