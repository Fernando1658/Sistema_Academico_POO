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
            throw new InvalidArgumentException(
                "El estudiante {$estudiante->nombre} ({$estudiante->codigo}) no está matriculado en el curso {$this->nombre}."
            );
        }

        $calificacion = new Calificacion($estudiante, $evaluacion, $nota);
        $this->calificaciones[] = $calificacion;

        return $calificacion;
    }

    public function calcularPromedio(Estudiante $estudiante)
    {
        if (!isset($this->estudiantes[$estudiante->codigo])) {
            throw new InvalidArgumentException(
                "El estudiante {$estudiante->nombre} ({$estudiante->codigo}) no está matriculado en el curso {$this->nombre}."
            );
        }

        $suma = 0.0;
        $cantidad = 0;

        foreach ($this->calificaciones as $calificacion) {
            if ($calificacion->estudiante->codigo === $estudiante->codigo) {
                $suma += $calificacion->nota;
                $cantidad++;
            }
        }

        if ($cantidad === 0) {
            return 0.0;
        }

        return round($suma / $cantidad, 2);
    }

    public function generarActaFinal()
    {
        $detalleEstudiantes = [];

        foreach ($this->estudiantes as $estudiante) {
            $promedio = $this->calcularPromedio($estudiante);
            $estado = $promedio >= 3.0 ? 'Aprobado' : 'Reprobado';

            $detalleEstudiantes[] = [
                'codigo' => $estudiante->codigo,
                'nombre' => $estudiante->nombre,
                'programaAcademico' => $estudiante->programaAcademico,
                'promedio' => $promedio,
                'estado' => $estado,
            ];
        }

        return [
            'codigo' => $this->codigo,
            'curso' => $this->nombre,
            'docente' => $this->docenteTitular->nombre,
            'estudiantes' => $detalleEstudiantes,
        ];
    }
}

class Calificacion
{
    public $estudiante;
    public $evaluacion;
    public $nota;

    public function __construct(Estudiante $estudiante, $evaluacion, $nota)
    {
        if (trim((string) $evaluacion) === '') {
            throw new InvalidArgumentException('El nombre de la evaluación no puede estar vacío.');
        }

        if (!is_numeric($nota) || $nota < 0.0 || $nota > 5.0) {
            throw new InvalidArgumentException('La nota debe estar en la escala de 0.0 a 5.0.');
        }

        $this->estudiante = $estudiante;
        $this->evaluacion = (string) $evaluacion;
        $this->nota = (float) $nota;
    }
}

if (PHP_SAPI === 'cli' && realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    $docente = new Docente('DOC-01', 'Laura Gómez', 'laura.gomez@ejemplo.edu', 'Programación Orientada a Objetos');
    $curso = new Curso('CUR-101', 'Programación II', $docente);

    $est1 = new Estudiante('EST-01', 'Carlos Pérez', 'carlos.perez@ejemplo.edu', 'Ingeniería de Sistemas');
    $est2 = new Estudiante('EST-02', 'María Rodríguez', 'maria.rodriguez@ejemplo.edu', 'Ingeniería de Software');
    $estNoMatriculado = new Estudiante('EST-03', 'Juan López', 'juan.lopez@ejemplo.edu', 'Ingeniería Industrial');

    $curso->matricularEstudiante($est1);
    $curso->matricularEstudiante($est2);

    $curso->registrarCalificacion($est1, 'Parcial 1', 4.0);
    $curso->registrarCalificacion($est1, 'Parcial 2', 3.5);
    $curso->registrarCalificacion($est2, 'Parcial 1', 2.5);
    $curso->registrarCalificacion($est2, 'Parcial 2', 2.8);

    try {
        $curso->registrarCalificacion($est1, 'Taller fuera de rango', 5.5);
    } catch (InvalidArgumentException $e) {
        echo "Validación de rango OK: {$e->getMessage()}\n";
    }

    try {
        $curso->registrarCalificacion($estNoMatriculado, 'Parcial 1', 4.0);
    } catch (InvalidArgumentException $e) {
        echo "Validación de matrícula OK: {$e->getMessage()}\n";
    }

    $acta = $curso->generarActaFinal();
    echo "\n=== ACTA FINAL: {$acta['codigo']} - {$acta['curso']} (Docente: {$acta['docente']}) ===\n";
    foreach ($acta['estudiantes'] as $fila) {
        echo "- {$fila['codigo']} | {$fila['nombre']} ({$fila['programaAcademico']}) | Promedio: "
            . number_format($fila['promedio'], 2) . " | {$fila['estado']}\n";
    }
}

