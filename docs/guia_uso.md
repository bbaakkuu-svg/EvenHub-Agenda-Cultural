# Guía de uso

Guía de las funciones disponibles actualmente en FLOCK — Agenda Cultural.
Para instalar la aplicación localmente, sigue primero la
[guía de instalación](instalacion.md).

## Para visitantes

### Explorar y filtrar actividades

1. Abre la aplicación con la URL local indicada en la guía de instalación.
2. En **Calendario Cultural**, usa **Anterior** y **Siguiente** para recorrer
   los meses; los días señalados enlazan a los eventos programados.
3. En la navegación, selecciona **Eventos** para abrir el catálogo.
4. Usa las categorías para limitar la programación a una disciplina. También
   puedes escribir un término en el buscador y pulsar **Buscar**. El filtro
   instantáneo del navegador también encuentra coincidencias de fecha entre
   los eventos cargados; no existe un filtro de calendario o rango de fechas
   en el servidor.
5. Para quitar los filtros, usa **Limpiar** cuando esté disponible o vuelve a
   **Eventos** sin parámetros.
6. Cada tarjeta identifica si la actividad es gratuita o de pago. Pulsa
   **Detalles e Inscripción** para consultar su descripción, fecha, hora,
   espacio, precio y disponibilidad de plazas.

### Reservar plazas

1. En la ficha de un evento activo con plazas disponibles, revisa el aviso de
   pago y pulsa **Reservar mi plaza** si es gratuito o **Iniciar reserva** si
   tiene precio.
2. Completa nombre completo, correo electrónico, teléfono y número de
   plazas. Las observaciones o necesidades de accesibilidad son opcionales.
3. Elige entre una y cinco plazas, sin superar las que queden disponibles, y
   envía el formulario. La pantalla indica el precio por plaza y la política
   aplicable antes de crear la reserva.
4. Las actividades gratuitas se confirman inmediatamente. En las actividades
   de pago, la plaza queda pendiente y retenida hasta un máximo de 24 horas o
   hasta el inicio del evento, lo que ocurra antes. Paga en efectivo en la
   taquilla municipal antes de la hora límite. La confirmación muestra el
   importe, el localizador y esa hora; si vence, la reserva se cancela y las
   plazas se liberan.
5. Conserva el localizador para consultar el estado de la reserva desde su
   página de confirmación.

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

### Registrar pagos presenciales

1. Desde el panel, abre **Gestionar pagos**. La pantalla lista las reservas de
   pago pendientes y vigentes, con los datos de contacto, evento, plazas,
   importe y hora límite.
2. Después de recibir el efectivo en la taquilla, pulsa **Registrar cobro en
   efectivo**. La reserva pasa a confirmada y el estado del pago queda
   registrado.
3. Si la persona no va a completar la reserva, pulsa **Cancelar reserva** para
   liberar sus plazas. Las reservas cuyo plazo venció dejan de ocupar aforo y
   no se pueden confirmar como pagadas.

### Crear un evento

1. Inicia sesión y abre **Crear evento** desde el panel de gestión o desde los
   accesos de gestión de la portada.
2. Selecciona la categoría y el espacio municipal. El formulario muestra el
   aforo máximo del espacio.
3. Completa el título, la descripción, la fecha y hora, el aforo y el precio.
   Los campos obligatorios están señalados en el formulario.
4. Pulsa **Crear evento**. Si los datos no son válidos, corrígelos siguiendo
   los mensajes que aparecen; al guardar correctamente, el sistema confirma
   la operación.

### Gestionar eventos existentes

1. Abre **Gestionar eventos** para consultar la tabla de eventos.
2. Pulsa **Editar** en la fila correspondiente para modificar sus datos y
   guardar los cambios.
3. La fila también ofrece **Eliminar**. Esa acción solicita confirmación y
   elimina las inscripciones asociadas al evento; úsala con cuidado.

### Consultar inscripciones

El panel muestra el número agregado de reservas confirmadas y las plazas
ocupadas. La pantalla **Gestionar pagos** permite consultar únicamente las
reservas pendientes de pago; no es un historial completo de asistentes ni
incluye búsqueda de reservas confirmadas.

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
