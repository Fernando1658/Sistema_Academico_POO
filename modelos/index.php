<?php

require_once __DIR__ . '/PersonaAcademica.php';
require_once __DIR__ . '/Docente.php';
require_once __DIR__ . '/Estudiante.php';
require_once __DIR__ . '/Calificacion.php';
require_once __DIR__ . '/Curso.php';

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
