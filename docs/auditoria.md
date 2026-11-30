# Auditoría previa a la entrega

**Corte:** 2026-11-30
**Rama revisada:** `feature/Documentation,-QA,-DevOps-&-Delivery-(Transversal)`
**Commit sincronizado con `develop`:** `fd98f07`
**Commit de rama revisado:** `33aba60` (coincide con la rama remota al revisar)

Esta revisión contrasta los entregables disponibles, el estado del repositorio
y las comprobaciones que se pudieron ejecutar. No sustituye la rúbrica oficial
del docente: no se encontró una rúbrica con desglose de puntos en el
repositorio. `docs/propuesta_inicial.md` enumera resultados de aprendizaje y
evidencias previstas, pero no asigna ponderaciones suficientes para calcular
una nota objetiva sobre 10 por módulo. Por tanto, este documento no inventa
puntuaciones.

## Resumen ejecutivo

- La guía de instalación se siguió desde un clon limpio en `htdocs`, con una
  base de datos de auditoría aislada. La portada, el catálogo, el detalle y el
  acceso de administración respondieron correctamente.
- El historial integra la versión actual de `develop` en la rama documental.
  La integración está comprometida localmente; no hay un PR abierto para esta
  rama.
- El escaneo de archivos versionados no encontró configuraciones locales,
  archivos `.env`, claves privadas, temporales ni archivos basura. Las cuentas
  y hashes de prueba del esquema SQL son datos de demostración documentados.
- Los entregables de instalación y README están listos para revisión de PR.
  La guía de usuario, la auditoría final, la defensa y la matriz QA conservan
  limitaciones explícitas; no se deben cerrar sus issues como si estuvieran
  completas.

## Evidencia por módulo

La columna de estado evalúa la evidencia observable, no predice la calificación.

| Módulo / criterio documentado | Evidencia encontrada | Estado y brecha |
|---|---|---|
| **DWC — Cliente**: validación, DOM, preferencias y estructura JavaScript | `public/js/validator.js`, `public/js/dom-interactions.js`, `public/js/cookies.js` y `public/js/EventAgendaManager.js`; los cuatro archivos pasan `node --check`. | Implementación presente. No se encontró una suite automatizada de JavaScript ni una rúbrica oficial con ponderaciones para puntuar cada resultado. |
| **DWS — Servidor y persistencia**: PHP, formularios, PDO y operaciones de negocio | `src/Database.php`, controladores y modelos; 44 archivos PHP pasan `php -l`. El registro de QA incluye pruebas HTTP de catálogo, detalle, inscripción, pago presencial y CRUD-01–CRUD-05 en una copia y base desechables. | Evidencia técnica presente. Las operaciones CRUD y sus validaciones negativas pasaron a nivel HTTP/PDO; no equivalen a revisión visual. Gestión permite consultar reservas pendientes de pago, pero no ofrece un historial completo de asistentes. |
| **DIW — Diseño y responsive**: guía visual y estilos adaptables | `docs/diseno.md`, `public/css/styles.css`, tema alternativo y capturas reales de portada en Chrome y Edge, en tres viewports. | Portada comprobada sin desbordamiento horizontal. Catálogo, detalle y formulario necesitan revisión visual; Firefox no está instalado. |
| **DIW — Preparación e interacción multimedia** | Inventario en `docs/multimedia.md` y archivos de imagen/vídeo bajo `assets/`. | Parcial: no hay reproductor de audio/vídeo integrado ni evidencia de reproducción; falta validar procedencia/licencias y las pruebas multimedia. |
| **Entrega y puesta en marcha** | `docs/instalacion.md`; prueba de clonación y arranque descrita más abajo. | Verificado en este entorno local. |

Los criterios enumerados en esta tabla se basan en el resumen de resultados de
aprendizaje de `docs/propuesta_inicial.md`; no equivalen a una rúbrica de
puntuación confirmada por el docente.

## Hallazgo: reservas de actividades con precio

### Situación observada en el commit auditado

El commit `fd98f07` no registraba el pago ni su vencimiento. El flujo de esa
versión creaba las inscripciones como `confirmada`, sin distinguir actividades
gratuitas de las que tienen precio, y no ofrecía una pantalla para que gestión
registrara el cobro. Por tanto, una reserva de una actividad de pago no
demostraba que se hubiera pagado y podía ocupar aforo aunque la persona no se
presentara.

### Alternativas sencillas

| Alternativa | Ventaja | Riesgo o coste |
|---|---|---|
| Pagar en el recinto el día del evento | No requiere pasarela ni pago previo. | Las reservas fantasma pueden bloquear plazas hasta el día del evento. |
| Pago presencial anticipado con retención temporal | No requiere pasarela y libera automáticamente las plazas impagadas tras el plazo. | Requiere que la taquilla pueda atender y que gestión registre el pago. |
| Pasarela de pago online | La reserva puede confirmarse al completar el cobro. | Añade integración, configuración de comercio, confirmaciones, devoluciones y pruebas de webhooks. |
| Reserva sin pago para todos los eventos | Es el flujo más simple de operar. | No resuelve el cobro de eventos con precio y conserva el riesgo de no presentación. |

### Respuesta funcional implementada en la rama local

La rama de trabajo implementa la política acordada, sin pasarela online ni
almacenamiento de datos de tarjeta:

1. Las reservas de actividades gratuitas se confirman inmediatamente, como
   antes.
2. Las reservas de actividades con precio quedan pendientes y bloquean sus
   plazas durante un máximo de 24 horas desde su creación, sin superar el
   inicio del evento.
3. El personal confirma el pago en efectivo desde una vista protegida de
   gestión. Si vence el plazo sin pago, la reserva caduca y deja de contar
   contra el aforo; la ciudadanía tendría que reservar de nuevo si quedan
   plazas.
4. La confirmación inicial indica que la plaza está retenida, no pagada, y
   muestra el importe, el localizador y la hora límite de pago.
5. Las tarjetas de eventos, la ficha y el formulario distinguen claramente
   eventos gratuitos y de pago, y explican el plazo y la liberación de plazas.
6. La migración aditiva conserva los datos anteriores; sus pagos quedan como
   `no_aplica` porque no es posible inferir su estado histórico.

Esta política limita el tiempo durante el cual una reserva impagada puede
retener aforo y evita depender de un cobro online. Aun así, hace falta una
operativa real de taquilla que permita registrar pagos dentro del plazo.

La implementación se verificó en la base de datos de prueba aislada descrita
en `docs/pruebas.md` y se integró en la rama documental mediante el commit
`a915e01`, posterior al corte `fd98f07`. Esta revisión no acredita un despliegue
en producción.

### Requisitos y límites antes de desplegar

- Definir dirección y horario de la taquilla, así como qué ocurre si cierra
  durante el plazo de 24 horas.
- Acordar cómo se gestionan cancelaciones, devoluciones y eventos cancelados.
- La capacidad deja de contar una reserva al vencer su fecha límite aunque su
  fila se marque como caducada al consultarla o gestionar pagos; no hay una
  tarea programada de limpieza.
- Probar la migración en cada entorno antes de desplegar. No ejecutar el
  esquema destructivo sobre una base existente ni importar el esquema sobre
  `flock_db` si contiene datos que se quieran conservar.

## Prueba de clonación limpia y arranque

El 2026-11-30 se clonó el commit `fd98f07` en
`C:\xampp\htdocs\EvenHub-Clean-Audit-2026-11-30`, se copió
`config/config.example.php` a `config/config.php` y se ajustó la conexión a una
base aislada llamada `flock_audit_20261130_fabdff85`. El esquema de prueba se
importó con el nombre de base sustituido en la copia del SQL; no se importó
sobre la base local `flock_db`.

Entorno comprobado: Apache 2.4.58, PHP 8.2.12 y MariaDB 10.4.32.

| Comprobación | Resultado |
|---|---|
| Clon local con rama y árbol limpio antes de configurar | Aprobada |
| Importación del esquema aislado | Aprobada: 5 tablas y 10 eventos semilla |
| `GET /public/` | HTTP 200, sin mensajes PHP `Fatal error`, `Warning` o `Parse error` |
| `GET /public/eventos.php` | HTTP 200, sin errores PHP |
| `GET /public/evento.php?id=1` | HTTP 200, sin errores PHP |
| `GET /public/login.php` | HTTP 200, sin errores PHP |
| Acceso de prueba `admin` | Aprobado: redirige al panel de administración |
| Cierre de sesión y protección del panel | Aprobado: tras salir, el acceso al panel redirige al login |

La carpeta del clon y la base aislada son artefactos temporales de esta
verificación; no forman parte del repositorio ni se deben conservar como datos
de producción.

## Flujo Git y limpieza del repositorio

- La rama sigue el prefijo `feature/` y contiene commits descriptivos. El
  commit `fd98f07` integra el `develop` actual mediante merge, sin conflictos
  pendientes.
- Los cambios del flujo de pago presencial están comprometidos en `a915e01`;
  la navegación del calendario, en `33aba60`. En la revisión, `HEAD` coincidía
  con `origin/feature/Documentation,-QA,-DevOps-&-Delivery-(Transversal)`.
- GitHub mostraba cero PR abiertos en el repositorio al revisar. El cambio
  local previo a esta actualización era únicamente un comentario en
  `src/Database.php`; se preserva y no afecta a la ejecución.
- Se revisaron las 90 rutas versionadas actuales. No hay rutas versionadas para
  `config/config.php`, `.env`, `.DS_Store`, `Thumbs.db`, logs, temporales,
  respaldos ni archivos `.pem`/`.key`; `config/config.php` y `scratch/` están
  ignorados por Git en la copia local.
- Las contraseñas de demostración están documentadas y sus hashes bcrypt
  corresponden a `admin123` y `cultura2026`; son solo para instalaciones
  locales de prueba y deben cambiarse antes de publicar una instancia.

## Estado de las issues de esta entrega

| Issue | Estado de aceptación observado | Siguiente paso |
|---|---|---|
| **#22 — Plan y registro de pruebas** | Parcial. CAT-06 y CRUD-01–CRUD-05 pasaron mediante HTTP/PDO en entorno desechable; hay capturas de portada en Chrome y Edge. Faltan Firefox, revisión visual de otras páginas y reproducción multimedia. | Mantener abierta; completar la matriz visual/cross-browser y las pruebas multimedia dependientes de #19/#20. |
| **#23 — Instalación** | Criterios de la guía cubiertos y arranque desde clon limpio comprobado. | Se puede cerrar después de integrar el cambio. |
| **#24 — Guía y modelo de datos** | Parcial. Guía, entidades y diagrama incluidos; no existe filtro de fecha en servidor ni historial completo de inscripciones. La gestión individual añadida en la rama local solo cubre reservas pendientes de pago. | Mantener abierta hasta que el producto cubra esos flujos o se ajuste formalmente su alcance. |
| **#25 — README** | Criterios cubiertos: título, descripción modular, requisitos, índice, autoría y situación de licencia. | Se puede cerrar después de integrar el cambio. |
| **#26 — Auditoría transversal** | Parcial. Clon limpio, arranque, historial y limpieza comprobados; la política de reservas de pago está integrada en `a915e01` y tiene pruebas aisladas documentadas. No se encontró la rúbrica docente con puntuaciones. | Solicitar la rúbrica oficial y contrastar criterio por criterio sin inferir notas. |
| **#27 — Defensa** | Guion, justificaciones y ejemplos de commits preparados; el equipo debe confirmar las atribuciones y ensayar las respuestas. | Mantener abierta hasta confirmar autoría y completar el ensayo individual/grupal. |

## Orden recomendado

1. Abrir un PR de esta entrega documental contra `develop`, una vez publicados
   los commits de la rama, y revisar el diff de forma incremental.
2. Tras el merge, cerrar #23 y #25, cuyos criterios están cubiertos.
3. Conseguir la rúbrica oficial y completar #26 sin inferir puntuaciones.
4. Confirmar con cada integrante las atribuciones y ensayar #27.
5. Resolver las carencias funcionales de #24 y las dependencias multimedia
   de #19/#20; completar después la matriz visual y los casos restantes de #22.
6. Eliminar la rama solo después de que su PR se haya fusionado y las tareas
   abiertas estén preservadas en sus issues.
