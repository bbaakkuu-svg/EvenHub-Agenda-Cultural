# Plan y registro de pruebas

Documento vivo de QA para FLOCK — Agenda Cultural. Separa los casos
definidos, las pruebas ejecutadas y las comprobaciones que todavía están
pendientes o bloqueadas.

> **Importante:** una prueba solo se marca como `Aprobada` o `Fallida` después
> de ejecutarla y registrar el resultado observado. Los casos aprobados por
> HTTP no equivalen a una comprobación visual en navegador.

## Alcance

Se cubrirán:

- Catálogo, filtros y detalle de eventos.
- Inscripción, validación de datos y límites de aforo.
- Alta, edición y baja de eventos.
- Presentación responsive en smartphone, tablet y escritorio.
- Compatibilidad visual y funcional en Chrome, Firefox y Edge.
- Reproducción de audio, vídeo y animaciones/transiciones de interfaz.

## Entorno y precondiciones

Las pruebas funcionales que escriban datos deben ejecutarse en una copia local
con una base de datos de pruebas importada desde `database/schema.sql`. Ese
esquema elimina y vuelve a crear sus tablas; **no usar una base con datos que se
quieran conservar**. Para validar capacidad, usar únicamente los datos semilla
o datos desechables de esa copia.

| Componente | Referencia disponible | Versión exacta durante la ejecución |
|---|---|---|
| SO / equipo | Windows con XAMPP local | Windows; smoke manual en el checkout local |
| Apache | XAMPP | 2.4.58 (entorno local comprobado) |
| PHP | XAMPP, extensiones `PDO` y `pdo_mysql` | 8.2.12 (entorno local comprobado) |
| MariaDB | XAMPP | 10.4.32 (entorno local comprobado) |
| Navegadores requeridos | Chrome, Firefox y Edge | Prueba manual confirmada el 2026-12-01; versiones no comunicadas |
| Revisión/código probado | Rama de trabajo | Las comprobaciones manuales del 2026-12-01 preceden a la sincronización de PR #45 con `develop`; el commit exacto no se registró |

### Resoluciones responsive previstas

Registrar el viewport real utilizado en cada prueba. Para una matriz repetible
se proponen estos tamaños:

| Formato | Viewport CSS |
|---|---:|
| Smartphone | 390 × 844 |
| Tablet | 768 × 1024 |
| Escritorio | 1366 × 768 |

## Casos funcionales

`Pendiente` significa que el caso está definido pero no se ha ejecutado en esta
campaña. `Bloqueada` indica que falta una funcionalidad necesaria. Completar
fecha, resultado observado y evidencia al ejecutar cada caso.

| ID | Caso y pasos resumidos | Resultado esperado | Estado | Evidencia |
|---|---|---|---|---|
| HTTP-01 | Abrir la portada de la aplicación en una copia limpia con la base configurada. | Respuesta correcta y contenido principal visible, sin errores PHP. | Aprobada (HTTP) | Registro HTTP-01 |
| CAT-01 | Abrir `eventos.php` sin filtros. | Se muestra el catálogo con los eventos disponibles en la base semilla. | Aprobada (HTTP) | Registro CAT-01 |
| CAT-02 | Filtrar el catálogo por una categoría existente. | Solo aparecen eventos de la categoría seleccionada. | Aprobada (HTTP) | Registro CAT-02 |
| CAT-03 | Buscar un término existente. | La búsqueda devuelve coincidencias sin error. | Aprobada (HTTP, búsqueda) | Registro CAT-03 |
| CAT-04 | Abrir `eventos.php` sin parámetros. | Se recupera el catálogo completo sin filtros. | Aprobada (HTTP) | Registro CAT-04 |
| CAT-05 | Enviar una categoría o un término de búsqueda inválido. | Se presenta una respuesta controlada, sin error fatal ni resultados engañosos. | Aprobada (HTTP, categoría inválida) | Registro CAT-05 |
| CAT-06 | Usar la acción visible para limpiar filtros aplicados. | Se eliminan los filtros y vuelve a mostrarse el catálogo completo. | Aprobada (HTTP) | Ejecución de catálogo y CRUD, 2026-11-30 |
| CAL-01 | Navegar desde la portada al mes anterior y siguiente, incluidos cambios de año. | El encabezado y los días del calendario corresponden al mes elegido, y sus eventos enlazan al detalle correcto. | Aprobada (Playwright) | Registro CAL-01 |
| DET-01 | Abrir `evento.php?id=1` con los datos semilla. | Se muestra la ficha del evento solicitado. | Aprobada (HTTP) | Registro DET-01 |
| DET-02 | Abrir un identificador inexistente o inválido. | Se presenta la página 404 y no se muestra un error PHP. | Aprobada (HTTP) | Registro DET-02 |
| INS-01 | Abrir `inscribirse.php?evento_id=1`. | Se muestra el formulario de inscripción y el token CSRF de la sesión. | Aprobada (HTTP) | Registro INS-01 |
| INS-02 | Enviar el formulario con campos obligatorios vacíos o formatos inválidos y token de la sesión. | La inscripción se rechaza, aparecen mensajes de validación y no se crea una reserva. | Aprobada (HTTP) | Registro INS-02 |
| INS-03 | Enviar datos válidos y reservar una plaza en la base de pruebas. | Se crea una sola reserva y se muestra su localizador de confirmación. | Aprobada (HTTP) | Registro INS-03 |
| INS-04 | Preparar un evento de prueba con una plaza libre y enviar una solicitud de dos plazas. | La operación se rechaza por aforo insuficiente y el número de reservas no aumenta. | Aprobada (HTTP) | Registro INS-04 |
| INS-05 | Reutilizar un token CSRF inválido o caducado al enviar una inscripción. | El servidor rechaza el envío y muestra el aviso de sesión/token no válido. | Aprobada (HTTP, token inválido) | Registro INS-05 |
| INS-06 | Reservar plazas en una actividad con precio que empieza más de 24 horas después. | Se crea `pendiente_pago` con total correcto y vencimiento a 24 horas; no se presenta como confirmada. | Aprobada (aislada) | Ejecución de pagos, 2026-11-30 |
| INS-07 | En una actividad de pago, repetir la reserva activa o intentar superar el aforo con reservas pendientes vigentes. | Se rechazan el duplicado y la solicitud que excede el aforo. | Aprobada (aislada) | Ejecución de pagos, 2026-11-30 |
| INS-08 | Completar una reserva gratuita. | Se crea `confirmada` con estado de pago `no_aplica`, sin fecha límite y sin espera. | Aprobada (aislada) | Ejecución de pagos, 2026-11-30 |
| INS-09 | Reservar un evento de pago cuyo inicio es anterior al límite de 24 horas. | La fecha límite de pago se fija en el inicio del evento, no después. | Aprobada (aislada) | Ejecución de pagos, 2026-11-30 |
| PAY-01 | Registrar desde gestión el cobro en efectivo de una reserva pendiente vigente. | La reserva pasa a `confirmada` y el pago a `pagado`; el aforo sigue ocupado. | Aprobada (Playwright) | Ejecución de pagos, 2026-11-30 |
| PAY-02 | Intentar confirmar una reserva cuyo vencimiento ya pasó. | Se marca como caducada y no se confirma; la plaza deja de contar contra el aforo. | Aprobada (aislada) | Ejecución de pagos, 2026-11-30 |
| PAY-03 | Cancelar desde gestión una reserva pendiente vigente. | La reserva pasa a cancelada y sus plazas se liberan. | Aprobada (Playwright) | Ejecución de pagos, 2026-11-30 |
| PAY-04 | Abrir la gestión de pagos sin iniciar sesión y enviar un token CSRF inválido. | El acceso no autenticado redirige al login y el POST con token inválido se rechaza. | Aprobada (Playwright) | Ejecución de pagos, 2026-11-30 |
| DB-01 | Aplicar la migración a una copia de la base anterior al cambio. | Se conservan las filas existentes y se añaden los campos e índice de pago sin modificar su estado confirmado. | Aprobada (aislada) | Ejecución de pagos, 2026-11-30 |
| UI-PAY-01 | Revisar tarjetas de pago y gratuitas, detalle y formulario en 390, 768 y 1366 px. | Avisos visibles y diferenciados, con instrucciones coherentes y sin desbordamiento horizontal. | Aprobada (Playwright) | Navegador integrado; sin captura exportada |
| CRUD-01 | Crear un evento con datos válidos y volver a consultarlo en el listado. | El evento queda guardado una vez y sus datos se muestran correctamente. | Aprobada (HTTP/PDO) | Ejecución de catálogo y CRUD, 2026-11-30 |
| CRUD-02 | Intentar el alta con campos obligatorios o valores fuera de rango. | El alta se rechaza con errores comprensibles y sin insertar datos. | Aprobada (HTTP/PDO) | Ejecución de catálogo y CRUD, 2026-11-30 |
| CRUD-03 | Editar un evento existente y comprobar el cambio en detalle/listado. | Se guarda el cambio una sola vez y se conservan los datos no modificados. | Aprobada (HTTP/PDO) | Ejecución de catálogo y CRUD, 2026-11-30 |
| CRUD-04 | Intentar una edición con datos inválidos. | Se rechaza la edición y el registro conserva sus datos previos. | Aprobada (HTTP/PDO) | Ejecución de catálogo y CRUD, 2026-11-30 |
| CRUD-05 | Eliminar un evento de prueba con confirmación y comprobar sus inscripciones relacionadas. | La acción requiere confirmación y elimina solo los datos asociados al evento desechable. | Aprobada (HTTP/PDO) | Ejecución de catálogo y CRUD, 2026-11-30 |

## Matriz responsive y cross-browser

El usuario confirmó la ejecución manual de las comprobaciones de inicio,
detalle del evento, interacciones CSS y reproductores en los tres navegadores.
Se probaron anchos de 390, 768 y 1280 px; no se comunicaron alturas,
versiones exactas ni capturas de esta ejecución. Esta cobertura no incluye los
flujos funcionales completos de catálogo, inscripción o administración.

| Navegador | Anchos probados | Resultado comunicado | Versión |
|---|---|---|---|
| Chrome | 390, 768 y 1280 px | Correcto en las comprobaciones descritas | No comunicada |
| Firefox | 390, 768 y 1280 px | Correcto en las comprobaciones descritas | No comunicada |
| Edge | 390, 768 y 1280 px | Correcto en las comprobaciones descritas | No comunicada |

Esta confirmación parcial no sustituye la matriz completa de catálogo, detalle
y formularios en cada viewport. Registrar versiones y capturas cuando se
ejecute esa revisión.

### Capturas responsive de portada — 2026-11-30

Se capturó la portada real servida por Apache en Chrome y Edge, usando las tres
resoluciones indicadas en la tabla. En ambas pruebas el ancho del documento no
superó el viewport configurado. Estas capturas corresponden a una ejecución
anterior y solo documentan la portada; la ejecución manual posterior del
2026-12-01 amplió la comprobación a las páginas y controles indicados arriba.
Firefox no estuvo disponible durante la captura del 2026-11-30, pero sí fue
incluido en esa ejecución manual. El catálogo, el detalle y el formulario aún
requieren revisión visual completa en cada navegador y viewport.

| Fecha | ID | Navegador / entorno | Viewport | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|---|
| 2026-11-30 | RESP-01 | Chrome 158.0.8127.37, Windows | 390 × 844 | Portada renderizada; ancho del documento igual al viewport, sin desbordamiento horizontal. | Aprobada (portada) | [Captura](img/pruebas/HOME_Chrome_390x844.png) |
| 2026-11-30 | RESP-02 | Chrome 158.0.8127.37, Windows | 768 × 1024 | Portada renderizada; ancho del documento no supera el viewport. | Aprobada (portada) | [Captura](img/pruebas/HOME_Chrome_768x1024.png) |
| 2026-11-30 | RESP-03 | Chrome 158.0.8127.37, Windows | 1366 × 768 | Portada renderizada; ancho del documento no supera el viewport. | Aprobada (portada) | [Captura](img/pruebas/HOME_Chrome_1366x768.png) |
| 2026-11-30 | RESP-04 | Edge 158.0.4370.45, Windows | 390 × 844 | Portada renderizada; ancho del documento igual al viewport, sin desbordamiento horizontal. | Aprobada (portada) | [Captura](img/pruebas/HOME_Edge_390x844.png) |
| 2026-11-30 | RESP-05 | Edge 158.0.4370.45, Windows | 768 × 1024 | Portada renderizada; ancho del documento no supera el viewport. | Aprobada (portada) | [Captura](img/pruebas/HOME_Edge_768x1024.png) |
| 2026-11-30 | RESP-06 | Edge 158.0.4370.45, Windows | 1366 × 768 | Portada renderizada; ancho del documento no supera el viewport. | Aprobada (portada) | [Captura](img/pruebas/HOME_Edge_1366x768.png) |

La matriz completa debe revisar, además, catálogo y formulario de inscripción:
sin desbordamiento horizontal, controles legibles y operables, contenido
completo y navegación funcional. Una prueba HTTP o la comprobación de una sola
página no sustituye esa revisión.

## Multimedia e interacción visual

| ID | Caso | Resultado esperado | Estado | Dependencia |
|---|---|---|---|---|
| UI-01 | Recorrer enlaces y controles con `Tab` y comprobar los estados hover/active. | Foco visible e interacciones utilizables. | Aprobada según confirmación manual en Chrome, Firefox y Edge (2026-12-01) | — |
| MED-01 | Reproducir, pausar y reanudar el audio integrado. | Controles funcionales y reproducción iniciada por el usuario. | Aprobada según confirmación manual en Chrome, Firefox y Edge (2026-12-01) | — |
| MED-02 | Reproducir, pausar y buscar en el vídeo integrado. | Portada visible, controles funcionales y sin reproducción automática. | Aprobada según confirmación manual en Chrome, Firefox y Edge (2026-12-01) | — |
| MED-03 | Probar el GIF y la preferencia de movimiento reducido. | La animación carga y se respeta `prefers-reduced-motion` cuando está activo. | Pendiente: no consta esta comprobación específica | — |

Las versiones y capturas de la ejecución manual no fueron comunicadas. Las
pruebas ampliadas de catálogo, inscripción y administración siguen pendientes.

### Smoke multimedia local — 2026-12-01

Se abrió el detalle del evento 3 en Chrome 158.0.8127.37 sobre Windows,
servido desde Apache local. La página ofreció los controles nativos; con el
audio silenciado, el control de audio pasó a pausa y el indicador avanzó a
7,18 s antes de detenerlo. El vídeo pasó a pausa y su indicador avanzó a
8,06 s antes de detenerlo. Los archivos MP3, MP4 y GIF respondieron HTTP 200
con tipos `audio/mpeg`, `video/mp4` e `image/gif`. No se envió ningún
formulario ni se modificaron datos.

Esta ejecución solo verifica reproducción básica en Chrome en escritorio; no
comprueba calidad audiovisual, controles de búsqueda/reanudación, el fallback
de movimiento reducido ni otros navegadores o tamaños. Tras recargar, el árbol
de accesibilidad mostró el título y el texto alternativo de la animación; no se
exportó captura ni se verificó visualmente el cambio de fotogramas.

## Registro de ejecución

Añadir una fila por caso y ejecución. Para pruebas de navegador, completar
también el viewport y enlazar la evidencia. No guardar datos personales reales;
usar exclusivamente datos ficticios en la base aislada.

### Comprobación manual cross-browser — 2026-12-01

El usuario confirmó que las comprobaciones solicitadas se completaron
correctamente en Chrome, Firefox y Edge. La revisión incluyó la presentación
responsive a 390, 768 y 1280 px, los estados de interacción CSS y la
reproducción de audio y vídeo en las páginas probadas. No se comunicaron las
versiones exactas, las alturas de viewport ni capturas. Esta ejecución ocurrió
antes de sincronizar la rama con `develop`; por ello, no se presenta como una
validación del merge actual.

| Fecha | ID | Método / navegador y versión | Viewport | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|---|
| 2026-12-01 | UI-01 / MED-01 / MED-02 | Prueba manual, Chrome; versión no comunicada | Anchos 390, 768 y 1280 px; alturas no comunicadas | El usuario informó que las comprobaciones de interfaz, audio y vídeo funcionaron correctamente. | Aprobada según confirmación del usuario | Sin captura comunicada |
| 2026-12-01 | UI-01 / MED-01 / MED-02 | Prueba manual, Firefox; versión no comunicada | Anchos 390, 768 y 1280 px; alturas no comunicadas | El usuario informó que las comprobaciones de interfaz, audio y vídeo funcionaron correctamente. | Aprobada según confirmación del usuario | Sin captura comunicada |
| 2026-12-01 | UI-01 / MED-01 / MED-02 | Prueba manual, Edge; versión no comunicada | Anchos 390, 768 y 1280 px; alturas no comunicadas | El usuario informó que las comprobaciones de interfaz, audio y vídeo funcionaron correctamente. | Aprobada según confirmación del usuario | Sin captura comunicada |

### Smoke test visual del merge — 2026-12-01

Tras sincronizar con `develop`, se revisaron la portada y el detalle del evento
9 en el navegador integrado basado en Chromium 150.0.7871.250 sobre Windows.
La portada y el detalle no presentaron desbordamiento horizontal en los
viewports indicados; el detalle mostró ambos controles multimedia y el vídeo
reprodujo, avanzó y pudo pausarse. Las respuestas HTTP HEAD de los recursos de
audio, vídeo y portada fueron 200. Este smoke test no sustituye la regresión
manual completa en Chrome, Firefox y Edge.

| Fecha | ID | Método / navegador y versión | Viewport | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|---|
| 2026-12-01 | MERGE-UI-01 | Smoke automatizado, Chromium 150.0.7871.250 (Integrated Browser) | 390 × 844, 768 × 900 y 1280 × 900 | Portada y detalle del evento 9 sin desbordamiento horizontal. | Aprobada (smoke) | Sin captura |
| 2026-12-01 | MERGE-MED-01 | Smoke automatizado, Chromium 150.0.7871.250 (Integrated Browser) | Detalle del evento 9 | Controles de audio y vídeo presentes; vídeo reproducido, avanzó y se pausó; recursos respondieron HTTP 200. | Aprobada (smoke) | Sin captura |

### Ejecución funcional HTTP — 2026-11-30

Se probaron los flujos indicados por HTTP desde PowerShell en clones locales y
bases de datos de pruebas aisladas, importadas desde el esquema semilla. Las
bases temporales se eliminaron al terminar. Entorno: PHP 8.2.12, Apache 2.4.58
y MariaDB 10.4.32. Las pruebas no usaron navegador, por lo que no aportan
evidencia visual, viewport ni resultado cross-browser.

| Fecha | ID | Método / navegador y versión | Viewport | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|---|
| 2026-11-30 | HTTP-01 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | Portada HTTP 200; contenido principal presente, sin error PHP en la respuesta. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | CAT-01 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | Catálogo HTTP 200 con eventos semilla. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | CAT-02 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | Filtro `festivales` HTTP 200 y dos tarjetas coincidentes. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | CAT-03 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | Búsqueda `Festival` devolvió dos tarjetas. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | CAT-04 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | Catálogo sin filtros devolvió diez tarjetas. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | CAT-05 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | Categoría inválida mostró aviso controlado y no produjo error PHP. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | DET-01 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | Detalle del evento semilla 1 HTTP 200. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | DET-02 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | ID inexistente respondió HTTP 404. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | INS-01 | HTTP, PowerShell `Invoke-WebRequest` | No aplica | Formulario HTTP 200 con token CSRF de sesión. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | INS-02 | HTTP, POST con sesión y campos inválidos | No aplica | El servidor rechazó los datos, devolvió mensajes de validación y no insertó filas. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | INS-03 | HTTP, POST válido con email ficticio | No aplica | Se creó la reserva aislada y se mostró la confirmación con localizador. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | INS-04 | HTTP, POST con 1 plaza libre y 2 solicitadas | No aplica | El servidor rechazó la reserva por aforo insuficiente y no insertó filas. | Aprobada (HTTP) | Sin captura de navegador |
| 2026-11-30 | INS-05 | HTTP, POST con token CSRF inválido | No aplica | El servidor rechazó el envío por token inválido. | Aprobada (HTTP) | Sin captura de navegador |

### Ejecución del flujo de pago presencial — 2026-11-30

Se usaron bases de datos desechables independientes de `flock_db`, creadas
desde el esquema actual y desde la versión anterior del esquema para probar la
migración. La prueba web se sirvió desde una copia temporal con PHP 8.2.12 y
MariaDB 10.4.32. La comprobación de interfaz usó el navegador integrado
Chromium 150.0.7871.250 en Windows; no sustituye la matriz completa de Chrome,
Firefox y Edge.

| Fecha | ID | Método / navegador y versión | Viewport | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|---|
| 2026-11-30 | INS-06 | PHP CLI, integración PDO / MariaDB 10.4.32 | No aplica | Reserva de pago creada pendiente con el importe total correcto y límite calculado a 24 horas; el flujo web mostró el estado pendiente y el total. | Aprobada | Base temporal; sin captura |
| 2026-11-30 | INS-07 | PHP CLI, integración PDO / MariaDB 10.4.32 | No aplica | Se rechazó el correo duplicado y una reserva adicional que excedía el aforo ocupado por una retención activa. | Aprobada | Base temporal; sin captura |
| 2026-11-30 | INS-08 | PHP CLI, integración PDO / MariaDB 10.4.32 | No aplica | La reserva gratuita quedó confirmada, con `no_aplica` y sin fecha límite. | Aprobada | Base temporal; sin captura |
| 2026-11-30 | INS-09 | PHP CLI, integración PDO / MariaDB 10.4.32 | No aplica | Con evento a dos horas, el vencimiento coincidió con su inicio y no superó el límite. | Aprobada | Base temporal eliminada |
| 2026-11-30 | PAY-01 | Playwright, Chromium 150.0.7871.250 / copia temporal | No aplica | Tras autenticarse, la reserva apareció en gestión; el registro del cobro en efectivo la confirmó y la retiró de la lista pendiente. | Aprobada | Aserciones de navegador; sin captura |
| 2026-11-30 | PAY-02 | PHP CLI, integración PDO / MariaDB 10.4.32 | No aplica | Una reserva con vencimiento pasado no pudo confirmarse; quedó `cancelada`/`caducado` y liberó aforo. | Aprobada | Base temporal; sin captura |
| 2026-11-30 | PAY-03 | PHP CLI, integración PDO / MariaDB 10.4.32 | No aplica | La cancelación administrativa de una reserva pendiente liberó sus plazas. | Aprobada | Base temporal; sin captura |
| 2026-11-30 | PAY-04 | Playwright, Chromium 150.0.7871.250 / copia temporal | No aplica | El acceso sin sesión redirigió al login y el POST autenticado con token CSRF incorrecto respondió HTTP 403. | Aprobada | Aserciones de navegador; sin captura |
| 2026-11-30 | DB-01 | PDO / MariaDB 10.4.32, esquema anterior aislado | No aplica | La migración conservó las seis inscripciones de prueba y añadió los campos de pago; todas permanecieron confirmadas con pago `no_aplica`. | Aprobada | Bases temporales eliminadas |
| 2026-11-30 | UI-PAY-01 | Playwright, Chromium 150.0.7871.250 / copia temporal | 390 × 844, 768 × 1024, 1366 × 768 | Las tarjetas gratuitas y de pago mostraron el aviso correcto; detalle y formulario explicaron el pago; no hubo desbordamiento horizontal en esos tamaños. | Aprobada (Playwright) | Aserciones sin captura; la exportación de screencast falló |

### Navegación del calendario cultural — 2026-11-30

Se probaron los controles de mes desde la portada, incluidos los cambios de
año y un mes con eventos. La navegación no presentó desbordamiento horizontal
en el viewport móvil comprobado.

| Fecha | ID | Método / navegador y versión | Viewport | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|---|
| 2026-11-30 | CAL-01 | Playwright, Chromium 150.0.7871.250 / localhost | 320 × 740, 390 × 844 | Navegación Nov 2026 → Oct 2026 → Nov 2026 → Dic 2026 → Ene 2027 → Dic 2026; los eventos de diciembre abrieron su detalle y la cabecera no desbordó a 320 px. Un mes inválido volvió al mes actual. | Aprobada (Playwright) | Aserciones de navegador; sin captura |

### Ejecución de catálogo y CRUD — 2026-11-30

Se ejecutaron CAT-06 y CRUD-01–CRUD-05 mediante HTTP y consultas PDO contra
una copia temporal del commit `33aba60` y una base desechable importada desde
`database/schema.sql` con un nombre aislado. Entorno: PHP 8.2.12 y MariaDB
10.4.32. Se inició sesión con la cuenta local de demostración. No se usó
Firefox ni se realizaron comprobaciones visuales de navegador en esta tanda;
estos resultados no cuentan como evidencia responsive o cross-browser. No se
usaron datos personales reales ni se modificó `flock_db`.

| Fecha | ID | Método / navegador y versión | Viewport | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|---|
| 2026-11-30 | CAT-06 | HTTP, copia temporal / MariaDB 10.4.32 | No aplica | Con categoría y búsqueda aplicadas se mostró el enlace para limpiar filtros; al abrir su destino, el catálogo volvió a mostrar los 10 eventos semilla. | Aprobada (HTTP) | Aserciones HTTP; sin captura |
| 2026-11-30 | CRUD-01 | HTTP/PDO, PHP 8.2.12 / MariaDB 10.4.32 | No aplica | El evento ficticio se insertó una sola vez y apareció en el catálogo al buscarlo por título. | Aprobada | Base desechable; sin captura |
| 2026-11-30 | CRUD-02 | HTTP/PDO, PHP 8.2.12 / MariaDB 10.4.32 | No aplica | El alta sin título mostró un error de campo obligatorio y no aumentó el número de eventos. | Aprobada | Base desechable; sin captura |
| 2026-11-30 | CRUD-03 | HTTP/PDO, PHP 8.2.12 / MariaDB 10.4.32 | No aplica | Se actualizaron título y descripción del evento desechable; los nuevos datos aparecieron en el detalle y en el catálogo, con un único registro. | Aprobada | Base desechable; sin captura |
| 2026-11-30 | CRUD-04 | HTTP/PDO, PHP 8.2.12 / MariaDB 10.4.32 | No aplica | Se rechazó el precio fuera del máximo y se conservaron los valores guardados antes del intento. | Aprobada | Base desechable; sin captura |
| 2026-11-30 | CRUD-05 | HTTP/PDO, PHP 8.2.12 / MariaDB 10.4.32 | No aplica | El GET mostró la confirmación sin borrar; el POST con token CSRF eliminó el evento desechable y su inscripción asociada mediante la relación de cascada. | Aprobada | Base desechable; sin captura |

### Auditoría de instalación limpia y entrega — 2026-12-01 (issue #26)

Se clonó `develop` con `--single-branch` en
`C:\xampp\htdocs\EvenHub-Clean-Audit-20261201-0253`. El clon estaba limpio
antes de configurar y su commit fue
`707141aefff49371084fe6aca2df2ecf46835eb6`. Se creó `config/config.php` desde
la plantilla y se importó el esquema en la base aislada
`flock_audit_20261201_0253`; no se modificó `flock_db`. La instalación se
ejecutó con Apache 2.4.58, PHP 8.2.12 y MariaDB 10.4.32.

| Fecha | ID | Método / entorno | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|
| 2026-12-01 | AUD-CLONE-01 | Git, clon limpio de `develop` | Se obtuvo el commit indicado arriba; el árbol estaba limpio antes de crear la configuración local. | Aprobada | Clon temporal, eliminado al terminar |
| 2026-12-01 | AUD-DB-01 | MariaDB 10.4.32, esquema de prueba | La importación creó 5 tablas y 10 eventos semilla en la base aislada. | Aprobada | Base temporal, eliminada al terminar |
| 2026-12-01 | AUD-HTTP-01 | HTTP, `GET /public/` | HTTP 200; se mostró el contenido principal y no hubo errores PHP visibles. | Aprobada | Clon limpio; sin captura |
| 2026-12-01 | AUD-HTTP-02 | HTTP, `GET /public/eventos.php` | HTTP 200 con catálogo y eventos semilla. | Aprobada | Clon limpio; sin captura |
| 2026-12-01 | AUD-HTTP-03 | HTTP, `GET /public/evento.php?id=1` | HTTP 200 con el detalle del evento semilla. | Aprobada | Clon limpio; sin captura |
| 2026-12-01 | AUD-HTTP-04 | HTTP, `GET /public/inscribirse.php?evento_id=1` | HTTP 200 con formulario y token CSRF de sesión. | Aprobada | Clon limpio; sin captura |
| 2026-12-01 | AUD-AUTH-01 | HTTP, login local de demostración | El usuario `admin` accedió al panel; tras cerrar sesión, el panel redirigió al login. | Aprobada | Clon limpio; sin captura |
| 2026-12-01 | AUD-LINT-01 | PHP CLI, `php -l` | Sin errores de sintaxis en 43 archivos del clon limpio y 48 de la rama auditada. | Aprobada | Salida de consola |
| 2026-12-01 | AUD-LINT-02 | Node.js, `node --check` | Sin errores de sintaxis en los 4 archivos JavaScript, tanto en el clon como en la rama auditada. | Aprobada | Salida de consola |
| 2026-12-01 | AUD-UI-01 | Navegador integrado, checkout de la rama auditada | La agenda se abrió, el primer enlace de detalle mostró el evento esperado y la navegación volvió a la agenda. El detalle no contiene elementos `<audio>`/`<video>`. No se escribieron datos. | Aprobada (smoke) | Aserciones Playwright; sin vídeo exportado |

La comprobación de archivos versionados en la rama y en `develop` no encontró
archivos basura, temporales, configuración local, claves privadas ni patrones
de tokens. Las cuentas semilla y sus hashes son de demostración y están
documentados como tales; no se consideran secretos privados. La exportación
del vídeo del smoke visual no se pudo completar porque el exportador informó
`ENOENT` al buscar el archivo temporal, por lo que no se adjunta un clip.
Este smoke no constituye una revisión visual completa ni reemplaza la matriz
responsive y cross-browser.

### Plantilla para nuevas ejecuciones

| Fecha | ID | Método / navegador y versión | Viewport | Resultado observado | Estado | Evidencia |
|---|---|---|---|---|---|---|
| — | — | — | — | — | — | — |

### Evidencias

Guardar capturas reales en `docs/img/pruebas/` y nombrarlas con el ID, navegador
y viewport, por ejemplo `CAT-01_Chrome_390x844.png`. Enlazar cada archivo desde
la fila del registro. No añadir capturas de datos reales ni marcar como evidencia
una imagen que no corresponda a la ejecución descrita.

## Cobertura pendiente y bloqueos conocidos

- CAT-06 y CRUD-01–CRUD-05 se aprobaron mediante HTTP/PDO en una copia y una
  base de datos desechables. No son pruebas visuales ni cross-browser; siguen
  pendientes las interacciones de navegador y los demás casos no ejecutados.
- CRUD-05 confirmó que la baja elimina las inscripciones asociadas; repetir
  esta comprobación solo con un evento y una base de datos desechables.
- La ejecución manual cross-browser cubre los casos UI-01, MED-01 y MED-02 en
  los anchos y navegadores comunicados. Siguen pendientes los casos funcionales
  no ejecutados de las tablas, incluidos los flujos de catálogo e inscripción.
- Los reproductores de audio y vídeo están integrados y sus comprobaciones
  manuales se informaron como correctas; falta comprobar específicamente el GIF
  y el comportamiento con `prefers-reduced-motion`.
- La ejecución manual reportada cubrió tres navegadores y anchos de 390, 768 y
  1280 px antes de sincronizar con `develop`, pero no se comunicaron versiones
  ni capturas. El smoke test posterior al merge solo cubrió Chromium y no
  sustituye una regresión manual actualizada en Chrome, Firefox y Edge. La
  matriz visual de portada con evidencias corresponde solo a Chrome y Edge;
  catálogo e inscripción aún requieren revisión visual completa.
- No se ha ejecutado un validador CSS ni se ha guardado evidencia de validación.
- Las respuestas HTTP, las capturas de portada y la confirmación manual parcial
  no sustituyen la comprobación visual y funcional completa en los tres
  navegadores solicitados.
- #22 permanece abierta por la cobertura funcional pendiente (incluidos CRUD),
  la revisión visual restante y la comprobación específica del GIF/movimiento
  reducido.
