# Plan y registro de pruebas

Documento vivo de QA para EvenHub — Agenda Cultural. Separa los casos
definidos, las pruebas ejecutadas y las comprobaciones que todavía están
bloqueadas por funcionalidades pendientes.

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
con una base de datos de pruebas importada desde `docs/sql/schema.sql`. Ese
esquema elimina y vuelve a crear sus tablas; **no usar una base con datos que se
quieran conservar**. Para validar capacidad, usar únicamente los datos semilla
o datos desechables de esa copia.

| Componente | Referencia disponible | Versión exacta durante la ejecución |
|---|---|---|
| SO / equipo | Windows con XAMPP local | Registrar antes de ejecutar la matriz visual |
| Apache | XAMPP | 2.4.58 (entorno local comprobado) |
| PHP | XAMPP, extensiones `PDO` y `pdo_mysql` | 8.2.12 (entorno local comprobado) |
| MariaDB | XAMPP | 10.4.32 (entorno local comprobado) |
| Navegadores requeridos | Chrome, Firefox y Edge | Prueba manual confirmada el 2026-12-01; versiones no comunicadas |
| Revisión/código probado | Rama de trabajo | La ejecución manual se realizó antes de sincronizar con `develop`; commit exacto no registrado |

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
| CAT-06 | Usar la acción visible para limpiar filtros aplicados. | Se eliminan los filtros y vuelve a mostrarse el catálogo completo. | Pendiente | — |
| DET-01 | Abrir `evento.php?id=1` con los datos semilla. | Se muestra la ficha del evento solicitado. | Aprobada (HTTP) | Registro DET-01 |
| DET-02 | Abrir un identificador inexistente o inválido. | Se presenta la página 404 y no se muestra un error PHP. | Aprobada (HTTP) | Registro DET-02 |
| INS-01 | Abrir `inscribirse.php?evento_id=1`. | Se muestra el formulario de inscripción y el token CSRF de la sesión. | Aprobada (HTTP) | Registro INS-01 |
| INS-02 | Enviar el formulario con campos obligatorios vacíos o formatos inválidos y token de la sesión. | La inscripción se rechaza, aparecen mensajes de validación y no se crea una reserva. | Aprobada (HTTP) | Registro INS-02 |
| INS-03 | Enviar datos válidos y reservar una plaza en la base de pruebas. | Se crea una sola reserva y se muestra su localizador de confirmación. | Aprobada (HTTP) | Registro INS-03 |
| INS-04 | Preparar un evento de prueba con una plaza libre y enviar una solicitud de dos plazas. | La operación se rechaza por aforo insuficiente y el número de reservas no aumenta. | Aprobada (HTTP) | Registro INS-04 |
| INS-05 | Reutilizar un token CSRF inválido o caducado al enviar una inscripción. | El servidor rechaza el envío y muestra el aviso de sesión/token no válido. | Aprobada (HTTP, token inválido) | Registro INS-05 |
| CRUD-01 | Crear un evento con datos válidos y volver a consultarlo en el listado. | El evento queda guardado una vez y sus datos se muestran correctamente. | Pendiente | Ruta `create-event.php` disponible; falta ejecutar en base desechable |
| CRUD-02 | Intentar el alta con campos obligatorios o valores fuera de rango. | El alta se rechaza con errores comprensibles y sin insertar datos. | Pendiente | — |
| CRUD-03 | Editar un evento existente y comprobar el cambio en detalle/listado. | Se guarda el cambio una sola vez y se conservan los datos no modificados. | Pendiente | — |
| CRUD-04 | Intentar una edición con datos inválidos. | Se rechaza la edición y el registro conserva sus datos previos. | Pendiente | — |
| CRUD-05 | Eliminar un evento de prueba con confirmación y comprobar sus inscripciones relacionadas. | La acción requiere confirmación y elimina solo los datos asociados al evento desechable. | Pendiente | Ruta `eliminar-evento.php` disponible; probar solo en una base desechable porque elimina inscripciones |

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

### Capturas responsive de portada — 2026-11-30

Se capturó la portada real servida por Apache en Chrome y Edge, usando las tres
resoluciones indicadas en la tabla. En ambas pruebas el ancho del documento no
superó el viewport configurado. Estas capturas corresponden a una ejecución
anterior y solo documentan la portada; la ejecución manual posterior del
2026-12-01 amplió la comprobación al detalle y los reproductores. Firefox no
estuvo disponible durante la captura del 2026-11-30, pero sí fue incluido en la
ejecución manual posterior.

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

- La ejecución manual cross-browser cubre los casos UI-01, MED-01 y MED-02 en
  los anchos y navegadores comunicados. Siguen pendientes los casos funcionales
  no ejecutados de las tablas, incluidos los flujos de catálogo e inscripción.
- La ruta de baja ya existe; la prueba CRUD-05 sigue pendiente y solo debe
  ejecutarse con un evento y una base de datos desechables, porque eliminar un
  evento también elimina sus inscripciones asociadas.
- Los reproductores de audio y vídeo están integrados y sus comprobaciones
  manuales se informaron como correctas; falta comprobar específicamente el GIF
  y el comportamiento con `prefers-reduced-motion`.
- La ejecución manual reportada cubrió tres navegadores y anchos de 390, 768 y
  1280 px antes de sincronizar con `develop`, pero no se comunicaron versiones
  ni capturas. El smoke test posterior al merge solo cubrió Chromium y no
  sustituye una regresión manual actualizada en Chrome, Firefox y Edge. La
  matriz visual de portada con evidencias corresponde solo a Chrome y Edge;
  catálogo e inscripción aún requieren revisión visual completa.
- Las respuestas HTTP, las capturas de portada y la confirmación manual parcial
  no sustituyen la comprobación completa de todos los flujos en los tres
  navegadores solicitados.
- #22 permanece abierta por la cobertura funcional pendiente (incluidos CRUD),
  la revisión visual restante y la comprobación específica del GIF/movimiento
  reducido.
