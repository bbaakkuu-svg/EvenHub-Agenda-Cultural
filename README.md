# EvenHub — Agenda Cultural

Aplicación web municipal para publicar actividades culturales, gestionar eventos y reservar plazas. Desarrollada con PHP, MariaDB/MySQL, HTML, CSS, JavaScript y Bootstrap.

## Requisitos

- PHP 8.1 o superior, con las extensiones `pdo_mysql` y `mbstring`.
- MariaDB 10.4 o superior, o MySQL compatible.
- Apache 2.4 o superior.
- Conexión a Internet para cargar Bootstrap y Bootstrap Icons desde CDN.

## Acceso local

Al clonar el repositorio dentro de `htdocs/` y configurar el servidor local:

`http://localhost/EvenHub-Agenda-Cultural/public/`

También se puede configurar un virtual host de Apache que apunte a `public/`.

## Documentación disponible

- [Propuesta inicial y alcance](docs/propuesta_inicial.md)
- [Diseño y wireframes](docs/diseno.md)
- [Arquitectura técnica](docs/tecnica.md)
- [Scrum Sprint Backlog](docs/scrum_sprint_backlog.md)
- [Esquema de base de datos](docs/sql/schema.sql)

El esquema SQL contiene instrucciones destructivas (`DROP TABLE`). Importarlo únicamente en una base de datos nueva o de pruebas, nunca sobre una base de datos con información que se quiera conservar.

## Documentación pendiente

La guía de instalación, la guía de uso, el diagrama entidad-relación y el plan y registro de pruebas están pendientes de completar en las issues #22–#24. El trabajo de recursos multimedia sigue pendiente en #19–#20. Este README no enlaza ni publica archivos de configuración locales.

## Estado de las issues por feature

Los estados siguientes reflejan GitHub al actualizar este índice. Algunas issues siguen abiertas aunque su implementación ya esté integrada en `develop`; en esos casos se indica explícitamente para separar el estado del código del estado del tracker.

### 1. Core, arquitectura y base de datos
- Cerradas: #2, #4, #6

### 2. Catálogo, detalle y gestión de eventos
- Cerradas: #7, #8
- Implementadas en `develop`, issue todavía abierta: #9, #10

### 3. Inscripciones y reservas
- Cerrada: #11

### 4. Seguridad y control de acceso
- Cerrada: #12
- Pendiente: #21

### 5. Interactividad cliente
- Cerrada: #13
- Implementadas en `develop`, issues todavía abiertas: #14, #15, #16

### 6. Diseño UI/UX y multimedia
- Cerradas: #3, #17, #18
- Pendientes: #19, #20

### 7. Documentación, QA, DevOps y entrega
- Cerradas: #1, #5
- Pendientes: #22, #23, #24, #26, #27
- #25: índice actualizado en esta rama; falta cerrar la issue tras incorporar los documentos pendientes.
