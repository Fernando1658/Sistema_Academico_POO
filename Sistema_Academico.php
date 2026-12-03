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

class Estudiante extends PersonaAcademica
{
    public $programaAcademico;

    public function __construct($codigo, $nombre, $correo, $programaAcademico)
    {
        parent::__construct($codigo, $nombre, $correo);
        $this->programaAcademico = $programaAcademico;
    }
}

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

$docente = new Docente("DOC-01", "Laura Gómez", "laura@ejemplo.edu", "POO en PHP");

$est1 = new Estudiante("EST-01", "Carlos Pérez", "carlos@ejemplo.edu", "ADSO");
$est2 = new Estudiante("EST-02", "Ana Martínez", "ana@ejemplo.edu", "ADSO");
$est3 = new Estudiante("EST-03", "Luis Rojas", "luis@ejemplo.edu", "Sistemas");

$curso = new Curso("POO-101", "Programación Orientada a Objetos", $docente);
$curso->matricularEstudiante($est1);
$curso->matricularEstudiante($est2);

$curso->registrarCalificacion($est1, "Taller 1", 3.5);
$curso->registrarCalificacion($est1, "Parcial", 4.1);

$curso->registrarCalificacion($est2, "Taller 1", 2.4);
$curso->registrarCalificacion($est2, "Parcial", 2.9);

try {
    $curso->registrarCalificacion($est1, "Final", 5.5);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    $curso->registrarCalificacion($est3, "Taller 1", 4.0);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n";
$curso->generarActaFinal();
