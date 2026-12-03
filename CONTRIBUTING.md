# Guía de colaboración

Para consultar la descripción general del proyecto, revisa el [README](README.md).

## Ramas

| Rama | Propósito |
|---|---|
| `dev` | Integración del trabajo de desarrollo de los cinco módulos. |
| `qa` | Verificación de los cambios integrados antes de promoverlos a la rama estable. |
| `main` | Estado estable aprobado del aplicativo. |

1. Crea una rama de trabajo a partir de `dev` para el módulo asignado (por ejemplo, `feat/personas`, `feat/docentes`, `feat/estudiantes`, `feat/cursos` o `feat/calificaciones`) y abre un Pull Request hacia `dev`.
2. Promueve los cambios de `dev` a `qa` mediante un Pull Request. Comprueba en `qa` el alcance del cambio y el flujo completo en PHP orientado a objetos: herencia desde la persona académica base, matrícula en cursos, validación de notas (`0.0` a `5.0`) con matrícula previa, cálculo de promedio y generación del acta final (`Aprobado` si promedio `>= 3.0` o `Reprobado`).
3. Promueve de `qa` a `main` mediante un Pull Request una vez aprobada la verificación. Si encuentras un problema, corrígelo en `dev` y repite la promoción.

Las integraciones en `dev`, `qa` y `main` deben respetar el alcance definido del sistema académico. Consulta las [reglas de autoría y publicación](docs/COMMITS.md).

## Módulos y alcance del equipo

El aplicativo se desarrolla en PHP aplicando Programación Orientada a Objetos (POO), dividido en cinco módulos para los cinco integrantes del equipo, sin funcionalidades fuera de este alcance:

| Módulo | Responsabilidad dentro del alcance |
|---|---|
| `personas` | Persona académica base con código, nombre y correo. |
| `docentes` | Docente con especialidad que hereda de la persona académica base. |
| `estudiantes` | Estudiante con programa académico que hereda de la persona académica base. |
| `cursos` | Curso con código, nombre, docente titular y matrícula de estudiantes. |
| `calificaciones` | Registro de calificaciones (estudiante matriculado previamente, evaluación y nota validada en escala `0.0` a `5.0`), cálculo de promedio por estudiante y generación del acta final (`Aprobado` con promedio `>= 3.0` o `Reprobado`). |

## Issues

- Usa un título específico e indica el módulo afectado (`personas`, `docentes`, `estudiantes`, `cursos` o `calificaciones`).
- Para un error, describe los pasos para reproducirlo en PHP, la excepción o salida obtenida y el resultado esperado.
- Para una mejora dentro del alcance, explica la necesidad, el módulo afectado y el resultado esperado.
- Usa datos ficticios en ejemplos y pruebas.

## Pruebas locales en PHP

Verifica los cambios en tu entorno local con PHP CLI usando datos ficticios aislados, sin dejar archivos temporales ni datos personales en el repositorio:

1. Ejecuta el script o prueba local del módulo correspondiente en PHP verificando las reglas del dominio:
   - `Docente` y `Estudiante` heredan correctamente código, nombre y correo de la persona académica base.
   - `Curso` asigna docente titular y permite matricular estudiantes.
   - El registro de calificación rechaza notas fuera de `0.0` a `5.0` y rechaza estudiantes no matriculados previamente en el curso.
   - El cálculo de promedio y el acta final muestran `Aprobado` cuando el promedio es `>= 3.0` y `Reprobado` en caso contrario.
2. Verifica con `git status` que no queden archivos temporales sin seguimiento antes de confirmar cambios.

## Pull Requests

- Usa en la descripción dos secciones: **Objetivo**, con una frase sobre qué módulo se integra y en qué rama, y **Cambios incorporados**, con un punto breve por cambio. No incluyas verificaciones ni pendientes. Referencia el Issue si existe.
- Comprueba que los archivos incluidos correspondan estrictamente al alcance del proyecto y que la rama de destino sea la correcta.
- Atiende las observaciones de revisión antes de integrar el cambio.
