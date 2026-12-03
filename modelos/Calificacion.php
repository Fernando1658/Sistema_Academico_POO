<?php

require_once __DIR__ . '/Estudiante.php';

class Calificacion
{
    public $estudiante;
    public $evaluacion;
    public $nota;

    public function __construct(Estudiante $estudiante, $evaluacion, $nota)
    {
        if ($nota < 0.0 || $nota > 5.0) {
            throw new Exception("La nota debe estar entre 0.0 y 5.0.");
        }

        $this->estudiante = $estudiante;
        $this->evaluacion = $evaluacion;
        $this->nota = $nota;
    }
}
