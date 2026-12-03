<?php

require_once __DIR__ . '/Docente.php';
require_once __DIR__ . '/Estudiante.php';
require_once __DIR__ . '/Calificacion.php';

class Curso
{
    public $codigo;
    public $nombre;
    public $docenteTitular;
    public $estudiantes = [];
    public $calificaciones = [];

    public function __construct($codigo, $nombre, Docente $docenteTitular)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->docenteTitular = $docenteTitular;
    }

    public function matricularEstudiante(Estudiante $estudiante)
    {
        $this->estudiantes[$estudiante->codigo] = $estudiante;
    }

    public function registrarCalificacion(Estudiante $estudiante, $evaluacion, $nota)
    {
        if (!isset($this->estudiantes[$estudiante->codigo])) {
            throw new Exception("El estudiante {$estudiante->nombre} no está matriculado en este curso.");
        }

        $this->calificaciones[] = new Calificacion($estudiante, $evaluacion, $nota);
    }

    public function calcularPromedio($codigoEstudiante)
    {
        $suma = 0.0;
        $cantidad = 0;

        foreach ($this->calificaciones as $calificacion) {
            if ($calificacion->estudiante->codigo === $codigoEstudiante) {
                $suma += $calificacion->nota;
                $cantidad++;
            }
        }

        if ($cantidad === 0) {
            return 0.0;
        }

        return $suma / $cantidad;
    }

    public function generarActaFinal()
    {
        echo "=== ACTA FINAL DEL CURSO ===\n";
        echo "Curso: {$this->codigo} - {$this->nombre}\n";
        echo "Docente titular: {$this->docenteTitular->nombre} ({$this->docenteTitular->especialidad})\n\n";

        foreach ($this->estudiantes as $estudiante) {
            $promedio = $this->calcularPromedio($estudiante->codigo);
            $estado = ($promedio >= 3.0) ? "Aprobado" : "Reprobado";
            $promedioTexto = number_format($promedio, 2);

            echo "{$estudiante->codigo} | {$estudiante->nombre} ({$estudiante->programaAcademico}) | Promedio: {$promedioTexto} | {$estado}\n";
        }
    }
}
