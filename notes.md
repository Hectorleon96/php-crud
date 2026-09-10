# PHP + MVC desde cero

## Proyecto `Task Manager`

```bash
┌──────────────────────────────┐
│          TAREAS              │
├──────────────────────────────┤
│ [Nueva tarea]                │
│                              │
│ ☐ Aprender PHP               │
│ ☑ Terminar curso de MVC      │
│ ☐ Estudiar Laravel           │
│                              │
│ editar | eliminar            │
└──────────────────────────────┘
```

Tendremos únicamente estas operaciones:

```bash
CREATE → crear tarea
READ   → listar tareas
UPDATE → editar/completar tarea
DELETE → eliminar tarea
```

## MVC

### Model

Se encarga de los datos.

Por ejemplo:

```bash
Task
 ├── obtener tareas
 ├── obtener una tarea
 ├── crear tarea
 ├── actualizar tarea
 └── eliminar tarea
```

El Model será quien hable con MySQL.

### View

Se encarga de <strong>mostrar HTML</strong>

Por ejemplo:

```bash
task/index.php
```

recibe las tareas y las muestra.

La View <strong>no debería hacer consultas SQL.</strong>

### Controller

Es el intermediario.

Por ejemplo:

```bash
Usuario
   ↓
Controller
   ↓
Model
   ↓
MySQL

MySQL
   ↓
Model
   ↓
Controller
   ↓
View
   ↓
Usuario
```
