# EvenHub — Agenda Cultural

EvenHub es una aplicación web municipal para publicar y consultar actividades
culturales, filtrar eventos y reservar plazas. Incluye un panel de gestión
para la programación cultural.

El proyecto desarrolla contenidos de **DWC** (interfaces e interactividad de
cliente), **DWS** (lógica de servidor y persistencia) y **DIW** (diseño
responsive y recursos multimedia).

## Tecnologías y requisitos

| Área | Tecnologías / requisitos |
|---|---|
| Servidor | PHP 8.1 o superior; Apache 2.4 o superior |
| Persistencia | MariaDB 10.4 o MySQL compatible; PDO y `pdo_mysql` |
| Cliente | HTML, CSS, JavaScript, Bootstrap y Bootstrap Icons |
| Ejecución | Conexión a Internet para cargar recursos desde CDN |

## Inicio rápido

Consulta la [guía de instalación](docs/instalacion.md) para clonar el
repositorio, preparar la base de datos y configurar XAMPP. La URL local es:

<http://localhost/EvenHub-Agenda-Cultural/public/>

## Documentación

### Instalación y uso

- [Instalación local en XAMPP](docs/instalacion.md)
- [Guía de uso](docs/guia_uso.md)

### Diseño, arquitectura y datos

- [Diseño y guía visual](docs/diseno.md)
- [Memoria técnica](docs/tecnica.md) — pendiente de revisar los marcadores
  `[VERIFICAR]`.
- [Modelo de datos y diagrama E-R](docs/modelo_datos.md)
- [Diagrama E-R en PNG](docs/img/diagrama_er.png)
- [Esquema SQL](docs/sql/schema.sql)

### Multimedia, pruebas y planificación

- [Recursos y estado multimedia](docs/multimedia.md)
- [Plan y registro de pruebas](docs/pruebas.md)
- [Auditoría previa a la entrega](docs/auditoria.md)
- [Guion de defensa](docs/defensa.md)
- [Scrum Sprint Backlog](docs/scrum_sprint_backlog.md)
- [Tablero de proyecto en GitHub](https://github.com/users/bbaakkuu-svg/projects/12)

## Autoría y licencia

Autores registrados en el historial Git: **Bakunin Sosa**, **Darío Rumí
Cabello** y **Faseisee**. La lista de contribuciones puede consultarse en
[GitHub Contributors](https://github.com/bbaakkuu-svg/EvenHub-Agenda-Cultural/graphs/contributors).

El repositorio no contiene un archivo `LICENSE` ni declara una licencia
explícita. No se debe asumir que el código está publicado bajo una licencia
de uso o redistribución.

## Estado de las issues por feature

Estados consultados en GitHub el 30 de noviembre de 2026:

### 1. Core, arquitectura y base de datos
- Cerradas: #2, #4, #6

### 2. Catálogo, detalle y gestión de eventos
- Cerradas: #7, #8
- Cerrada: #10
- Abierta: #9

### 3. Inscripciones y reservas
- Cerrada: #11

### 4. Seguridad y control de acceso
- Cerrada: #12
- Abierta: #21

### 5. Interactividad cliente
- Cerradas: #13, #14, #15, #16

### 6. Diseño UI/UX y multimedia
- Cerradas: #3, #17, #18
- Abiertas: #19, #20

### 7. Documentación, QA, DevOps y entrega
- Cerradas: #1, #5
- Abiertas: #22, #23, #24, #25, #26, #27
