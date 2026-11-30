# Modelo de datos

El modelo relacional descrito aquí corresponde al script
[`sql/schema.sql`](sql/schema.sql). El diagrama se incluye como
[imagen PNG](img/diagrama_er.png); su fuente Mermaid editable está más abajo.

## Diagrama entidad-relación

![Diagrama entidad-relación de FLOCK](img/diagrama_er.png)

```mermaid
erDiagram
    USUARIOS {
        int id PK
        string username UK
        string password_hash
        string nombre_completo
        string email UK
        string rol
        timestamp created_at
    }

    CATEGORIAS {
        int id PK
        string nombre UK
        string slug UK
        string color_badge
        text descripcion
    }

    ESPACIOS_MUNICIPALES {
        int id PK
        string nombre UK
        string direccion
        int aforo_maximo
        text descripcion
    }

    EVENTOS {
        int id PK
        int categoria_id FK
        int espacio_id FK
        string titulo
        text descripcion
        date fecha
        time hora
        int aforo_total
        decimal precio
        string imagen_url
        string estado
        timestamp created_at
    }

    INSCRIPCIONES {
        int id PK
        int evento_id FK
        string localizador UK
        string nombre_asistente
        string email_asistente
        string telefono_asistente
        int plazas_reservadas
        text observaciones
        timestamp fecha_registro
        string estado
        string estado_pago
        datetime fecha_limite_pago
        decimal importe_total
    }

    CATEGORIAS ||--o{ EVENTOS : clasifica
    ESPACIOS_MUNICIPALES ||--o{ EVENTOS : alberga
    EVENTOS ||--o{ INSCRIPCIONES : recibe
```

`USUARIOS` aparece sin relaciones porque el esquema actual no declara claves
foráneas desde o hacia esa tabla.

## Entidades y atributos

`NOT NULL` indica que el valor es obligatorio. `AUTO_INCREMENT` identifica
valores generados por la base de datos. Cuando el SQL no establece un valor por
defecto, se indica `—`.

### `usuarios`

| Columna | Tipo | Nulable | Predeterminado / restricción |
|---|---|---|---|
| `id` | `INT UNSIGNED` | No | `AUTO_INCREMENT`, clave primaria |
| `username` | `VARCHAR(50)` | No | Único |
| `password_hash` | `VARCHAR(255)` | No | — |
| `nombre_completo` | `VARCHAR(100)` | No | — |
| `email` | `VARCHAR(120)` | No | Único |
| `rol` | `ENUM('admin','gestor')` | No | `'gestor'` |
| `created_at` | `TIMESTAMP` | No | `CURRENT_TIMESTAMP` |

### `categorias`

| Columna | Tipo | Nulable | Predeterminado / restricción |
|---|---|---|---|
| `id` | `INT UNSIGNED` | No | `AUTO_INCREMENT`, clave primaria |
| `nombre` | `VARCHAR(60)` | No | Único |
| `slug` | `VARCHAR(60)` | No | Único |
| `color_badge` | `VARCHAR(20)` | No | `'#4a5568'` |
| `descripcion` | `TEXT` | Sí | `NULL` |

### `espacios_municipales`

| Columna | Tipo | Nulable | Predeterminado / restricción |
|---|---|---|---|
| `id` | `INT UNSIGNED` | No | `AUTO_INCREMENT`, clave primaria |
| `nombre` | `VARCHAR(100)` | No | Único |
| `direccion` | `VARCHAR(150)` | No | — |
| `aforo_maximo` | `INT UNSIGNED` | No | — |
| `descripcion` | `TEXT` | Sí | `NULL` |

### `eventos`

| Columna | Tipo | Nulable | Predeterminado / restricción |
|---|---|---|---|
| `id` | `INT UNSIGNED` | No | `AUTO_INCREMENT`, clave primaria |
| `categoria_id` | `INT UNSIGNED` | No | FK a `categorias.id` |
| `espacio_id` | `INT UNSIGNED` | No | FK a `espacios_municipales.id` |
| `titulo` | `VARCHAR(150)` | No | — |
| `descripcion` | `TEXT` | No | — |
| `fecha` | `DATE` | No | — |
| `hora` | `TIME` | No | — |
| `aforo_total` | `INT UNSIGNED` | No | — |
| `precio` | `DECIMAL(6,2)` | No | `0.00` |
| `imagen_url` | `VARCHAR(255)` | Sí | `NULL` |
| `estado` | `ENUM('activo','cancelado','finalizado')` | No | `'activo'` |
| `created_at` | `TIMESTAMP` | No | `CURRENT_TIMESTAMP` |

### `inscripciones`

| Columna | Tipo | Nulable | Predeterminado / restricción |
|---|---|---|---|
| `id` | `INT UNSIGNED` | No | `AUTO_INCREMENT`, clave primaria |
| `evento_id` | `INT UNSIGNED` | No | FK a `eventos.id` |
| `localizador` | `VARCHAR(20)` | No | Único |
| `nombre_asistente` | `VARCHAR(100)` | No | — |
| `email_asistente` | `VARCHAR(120)` | No | — |
| `telefono_asistente` | `VARCHAR(20)` | No | — |
| `plazas_reservadas` | `TINYINT UNSIGNED` | No | `1` |
| `observaciones` | `TEXT` | Sí | `NULL` |
| `fecha_registro` | `TIMESTAMP` | No | `CURRENT_TIMESTAMP` |
| `estado` | `ENUM('pendiente_pago','confirmada','cancelada')` | No | `'confirmada'` |
| `estado_pago` | `ENUM('no_aplica','pendiente','pagado','caducado','cancelado')` | No | `'no_aplica'` |
| `fecha_limite_pago` | `DATETIME` | Sí | `NULL`; fecha límite para reservas de pago |
| `importe_total` | `DECIMAL(8,2)` | Sí | `NULL`; total calculado al reservar |

## Relaciones y reglas de integridad

| Relación | Cardinalidad | Regla de borrado | Regla de actualización |
|---|---|---|---|
| `categorias` → `eventos` | Una categoría puede clasificar cero o muchos eventos; cada evento tiene una categoría. | `RESTRICT`: no borrar una categoría referenciada. | `CASCADE` |
| `espacios_municipales` → `eventos` | Un espacio puede albergar cero o muchos eventos; cada evento tiene un espacio. | `RESTRICT`: no borrar un espacio referenciado. | `CASCADE` |
| `eventos` → `inscripciones` | Un evento puede tener cero o muchas inscripciones; cada inscripción pertenece a un evento. | `CASCADE`: borrar el evento elimina sus inscripciones relacionadas. | `CASCADE` |

El esquema crea índices adicionales en `eventos.fecha`, `eventos.categoria_id`,
`eventos.espacio_id`, `inscripciones.evento_id` e
`inscripciones.email_asistente`; el índice compuesto de estado y vencimiento
facilita encontrar y liberar reservas pendientes. Además de las claves foráneas, establece
restricciones únicas en los nombres y slugs de categoría, el nombre del
espacio, el nombre de usuario y correo del usuario y el localizador de
inscripción.

La aplicación comprueba que no se repita una inscripción activa con el mismo
correo para un evento, pero el esquema no declara una restricción `UNIQUE` sobre
la combinación de esas dos columnas. Esa regla de negocio se valida en la
lógica de aplicación, no como clave única de la base de datos.

Las inscripciones gratuitas se crean como `confirmada` con pago `no_aplica`.
Las actividades de pago se crean como `pendiente_pago`, con pago `pendiente`,
importe total y vencimiento como máximo 24 horas después de la reserva, pero
nunca posterior al inicio del evento. El personal puede marcar el pago como
`pagado` (la reserva pasa a `confirmada`) o cancelarla. Al vencer el plazo, la
reserva pasa a `cancelada` con pago `caducado` y deja de ocupar aforo. Las
instalaciones existentes deben aplicar la migración aditiva
[`sql/migrations/20261130_add_cash_payment_holds.sql`](sql/migrations/20261130_add_cash_payment_holds.sql);
no se debe volver a importar el esquema destructivo sobre una base existente.
