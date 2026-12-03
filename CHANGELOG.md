# Historial de cambios

Los cambios se agrupan por versión y fecha de desarrollo en el repositorio.

## [Por publicar]

Espacio reservado para registrar los cambios de los cinco módulos del sistema académico en PHP (POO) conforme se integren en `dev`, `qa` y `main`:

- **Módulo `personas`:** Persona académica base (código, nombre, correo).
- **Módulo `docentes`:** Docente con especialidad heredando de la persona académica base.
- **Módulo `estudiantes`:** Estudiante con programa académico heredando de la persona académica base.
- **Módulo `cursos`:** Curso con código, nombre, docente titular y matrícula de estudiantes.
- **Módulo `calificaciones`:** Registro de calificaciones (estudiante matriculado previamente, evaluación y nota validada en escala `0.0` a `5.0`), cálculo de promedio por estudiante y generación del acta final (`Aprobado` con promedio `>= 3.0` o `Reprobado`).

## Versión 0.1.0 — 2026-12-03

Configuración inicial del repositorio y documentación de colaboración para el desarrollo en equipo del sistema académico en PHP con Programación Orientada a Objetos.

### Cambios incluidos

- **Inicialización del repositorio:** Se creó el proyecto base con `README.md` y la estructura de ramas `main`, `dev` y `qa`.
- **Convenciones de commits:** Se adaptó `docs/COMMITS.md` al formato Conventional Commits con alcances para los cinco módulos (`personas`, `docentes`, `estudiantes`, `cursos`, `calificaciones`) y reglas de autoría para los cinco integrantes del equipo.
- **Guía de colaboración:** Se adaptó `CONTRIBUTING.md` al flujo de ramas (`dev`, `qa`, `main`), la división en cinco módulos en PHP POO y las pautas de Issues, pruebas locales en PHP y Pull Requests dentro del alcance definido.
- **Historial de cambios:** Se incorporó `CHANGELOG.md` para documentar las versiones y avances de cada módulo sin salir del alcance del sistema académico.
