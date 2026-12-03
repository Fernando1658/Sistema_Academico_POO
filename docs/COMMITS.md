# Convenciones de commits

El proyecto usa Conventional Commits con un tipo en inglés y una descripción
en español, en minúsculas y con un verbo en infinitivo.

```text
tipo(alcance): descripción breve
tipo: descripción breve
```

El alcance es opcional. Úsalo cuando identifique con claridad el módulo o el
área afectada (`personas`, `docentes`, `estudiantes`, `cursos`, `calificaciones`).
Procura que el encabezado tenga hasta 72 caracteres y evita cerrarlo con un punto.

| Tipo | Uso |
|---|---|
| `feat` | Incorporar una funcionalidad. |
| `fix` | Corregir un error. |
| `docs` | Crear o actualizar documentación. |
| `refactor` | Reorganizar el código preservando su comportamiento. |
| `test` | Añadir o modificar pruebas. |
| `build` | Cambiar configuración de dependencias o herramientas de ejecución. |
| `chore` | Realizar tareas de mantenimiento general. |

## Descripción

Haz un commit por cambio lógico. Si el título es insuficiente, deja una línea
en blanco y añade un cuerpo breve con dos a cinco puntos que expliquen qué
cambió y qué módulos se vieron afectados. Menciona verificaciones solo cuando
se hayan realizado. Para un cambio incompatible, usa `!` después del tipo o
alcance, o el pie `BREAKING CHANGE:` con la explicación correspondiente.

Ejemplo de un commit del proyecto:

```text
feat(calificaciones): validar rango de nota y matrícula previa

- exigir matrícula previa del estudiante en el curso antes de calificar
- validar que la nota esté en la escala de 0.0 a 5.0
- calcular el promedio y generar el acta final (Aprobado >= 3.0 o Reprobado)
```

## Autoría y publicación

- Cada integrante del equipo debe usar su propia cuenta verificada de GitHub y
  su identidad Git configurada (`user.name` y `user.email`) al registrar
  commits, conservando las atribuciones legítimas del historial.
- Mantén la autoría exclusivamente a nombre de los integrantes del equipo. Queda
  prohibido añadir asistentes, bots o terceros como coautores o contribuidores,
  incluidas las líneas `Co-authored-by` automáticas.
- Antes de publicar, verifica la identidad efectiva del commit, la cuenta
  autenticada, el remoto (`origin` en `Fernando1658/Sistema_Academico_POO`) y la
  rama de destino. Si la cuenta o la identidad quedan sin verificar, pausa la
  publicación e informa al equipo.
- Revisa los cambios preparados con `git diff --staged`. Excluye credenciales,
  datos personales reales y archivos temporales.
- Publica únicamente en tu rama de trabajo o en la rama autorizada, evita
  `--force` y confirma que el remoto apunta al commit publicado. Consulta el
  [flujo de ramas y Pull Requests](../CONTRIBUTING.md).
