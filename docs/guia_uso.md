# Guía de uso

Guía de las funciones disponibles actualmente en EvenHub — Agenda Cultural.
Para instalar la aplicación localmente, sigue primero la
[guía de instalación](instalacion.md).

## Para visitantes

### Explorar y filtrar actividades

1. Abre la aplicación con la URL local indicada en la guía de instalación.
2. En la navegación, selecciona **Eventos** para abrir el catálogo.
3. Usa las categorías para limitar la programación a una disciplina. También
   puedes escribir un término en el buscador y pulsar **Buscar**.
4. Para quitar los filtros, usa **Limpiar** cuando esté disponible o vuelve a
   **Eventos** sin parámetros.
5. Pulsa **Detalles e Inscripción** en una actividad para consultar su
   descripción, fecha, hora, espacio, precio y disponibilidad de plazas.

### Reservar plazas

1. En la ficha de un evento activo con plazas disponibles, pulsa
   **Reservar Mi Plaza**.
2. Completa nombre completo, correo electrónico, teléfono y número de
   plazas. Las observaciones o necesidades de accesibilidad son opcionales.
3. Elige entre una y cinco plazas, sin superar las que queden disponibles, y
   pulsa **Confirmar mi reserva**.
4. Si el envío es válido, se muestra una confirmación con los datos de la
   reserva y un **localizador**. Anótalo o imprime la página para conservarlo.

El sistema no admite una nueva inscripción activa para el mismo evento y
correo. Si el formulario señala que quedan menos plazas de las solicitadas,
reduce el número de plazas o elige otro evento. Los datos deben ser ficticios
en las instalaciones de evaluación; no uses datos personales reales.

## Para gestores

### Iniciar sesión y consultar el panel

1. Pulsa **Acceso Gestor** en la navegación.
2. Introduce el usuario y la contraseña de una cuenta válida y pulsa
   **Iniciar sesión**. Las cuentas de demostración locales se indican en la
   [guía de instalación](instalacion.md).
3. El panel muestra métricas de eventos activos, reservas confirmadas, plazas
   ocupadas y espacios culturales, además de una tabla de próximos eventos.
4. Usa **Ver Catálogo Público** para consultar la agenda como visitante y
   **Cerrar sesión** para salir del panel.

### Funciones de gestión pendientes

Actualmente el panel permite consultar sus métricas y próximos eventos, pero
no ofrece una pantalla para crear o editar eventos ni para consultar la lista
de asistentes de una reserva. Por tanto, esta guía no describe esos pasos como
si ya estuvieran disponibles. La gestión completa de eventos y la consulta de
inscripciones quedan pendientes de integrar y verificar en la aplicación.

## Ayuda ante problemas habituales

- **No se puede cargar la aplicación o aparecen datos no disponibles:** revisa
  que Apache y MariaDB/MySQL estén iniciados y que la configuración de base de
  datos sea correcta; consulta la guía de instalación.
- **El evento no aparece o no permite reservar:** comprueba su estado y la
  disponibilidad mostrada en la ficha.
- **El formulario indica que los datos no son válidos:** revisa los campos
  obligatorios, el formato del correo y teléfono y el número de plazas.
- **La sesión de gestión no se abre:** verifica el usuario y la contraseña de
  la instalación local. Las contraseñas de demostración no deben usarse en un
  entorno público.
