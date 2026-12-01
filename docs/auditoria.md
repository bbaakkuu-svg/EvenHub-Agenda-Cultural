# Auditoría previa a la entrega

- **Corte:** 2026-12-01
- **Rama revisada:** `feature/Documentation,-QA,-DevOps-&-Delivery-(Transversal)`
- **Commit revisado:** `8f6d27f` (HEAD y remoto coinciden)
- **`develop` local y remoto:** `707141aefff49371084fe6aca2df2ecf46835eb6`
- **Pull request multimedia:** #44 sigue abierta en borrador; no está integrada en `develop`.

La auditoría contrasta la rama de trabajo y `develop` por separado. Se encontró
la rúbrica del proyecto facilitada al equipo, pero no está versionada en el
repositorio. Indica que cada resultado de aprendizaje (RA) se califica sobre
10 y que la nota de cada módulo es una media ponderada; no especifica los pesos
de los RA. Por ello, las notas de módulo que siguen son promedios orientativos
con ponderación igual, no calificaciones oficiales. La defensa y los
modificadores individuales tampoco se han evaluado.

## Resumen ejecutivo

- Se clonó `develop` en una carpeta temporal limpia en el commit
  `707141aefff49371084fe6aca2df2ecf46835eb6`, se importó el esquema en una
  base de pruebas aislada y se verificaron páginas públicas, login y cierre de
  sesión. El resultado detallado está en `docs/pruebas.md`.
- `php -l` pasó en 43 archivos PHP y `node --check` en los 4 JavaScript del
  clon limpio. En la rama de trabajo, pasaron 48 archivos PHP y los mismos 4
  JavaScript.
- La interfaz local de la rama se pudo recorrer desde la agenda al detalle de
  un evento y de vuelta. La exportación del vídeo de esa sesión falló; no se
  presenta como evidencia una captura que no se generó.
- `develop` no contiene reproductores `<audio>`/`<video>` ni integración de
  recursos de `assets/video/`. La matriz visual todavía carece de revisión
  completa de catálogo, detalle y formulario en Firefox y otros navegadores.
- El escaneo de rutas versionadas en esta rama (90) y en `develop` (85) no
  encontró basura, configuración local, claves privadas ni archivos
  temporales. `WorkFlow/` continúa excluida por `.gitignore`.
- Los hashes y contraseñas de demostración son datos públicos de evaluación,
  no credenciales privadas; deben reemplazarse antes de exponer una instalación.
- La rama evidencia trabajo continuado, pero su nombre no cumple la convención
  acordada y el historial contiene mensajes genéricos/no convencionales.

### Actualización posterior del checkout local

En una ejecución posterior, el detalle del evento 3 de la rama local mostró
los reproductores integrados. En Chrome 158.0.8127.37, el audio avanzó hasta
7,18 s y el vídeo hasta 8,06 s; ambos se pausaron desde sus controles. Los
recursos MP3, MP4 y GIF respondieron HTTP 200. Se integró además la animación
con una imagen estática para `prefers-reduced-motion`, y se corrigió la
ubicación de esa regla CSS para que no dependa del breakpoint de escritorio.
El smoke no aporta captura exportada ni sustituye la matriz completa de
navegadores, vistas y tamaños descrita en `docs/pruebas.md`.
Firefox 161 se pudo iniciar, pero la interfaz de automatización no expuso un
campo accesible para navegar a localhost; no se ejecutó esa prueba. Edge no
apareció como aplicación de navegador lanzable en el inventario de UI.

## Evaluación punto por punto de la rúbrica

Los nombres se resumen para evitar reproducir la rúbrica completa. Cada
desglose respeta el máximo indicado para sus criterios. Las puntuaciones son
una estimación de evidencias del proyecto y de las pruebas documentadas, no
una nota docente.

La puntuación por RA revisa el contenido de la rama auditada `8f6d27f`; la
prueba de instalación limpia se ejecutó por separado sobre `develop`
`707141a`. Los cambios que solo están en la rama de trabajo no se consideran
desplegados en `develop`.

| Módulo / RA | Desglose criterio por criterio (obtenido/máximo) | Evidencia y brecha principal | Estimación del RA |
|---|---|---|---:|
| **DWC RA1** — arquitectura y tecnologías cliente | ejecución/tecnologías 5/5; integración JavaScript-marcado 3/3; herramientas 2/2 | `docs/tecnica.md` explica la separación cliente/servidor, carga de scripts y DevTools. | **10/10** |
| **DWC RA2** — sintaxis y control | sintaxis/variables/conversiones 3/4; ámbitos/comentarios 2/2; decisiones/bucles 2/2; prueba/depuración 1/2 | Código y lint presentes; hay pruebas de navegador, pero no un registro específico de depuración de los formularios JS. | **8/10** |
| **DWC RA3** — objetos del navegador | `window`/`document` 2/2; generación/modificación DOM 3/3; interacción 2/2; cookies 2/2; prueba/documentación 0/1 | `dom-interactions.js` y `cookies.js` implementan las funciones; falta un caso registrado que pruebe persistencia y recuperación de cookies. | **9/10** |
| **DWC RA4** — estructuras propias | funciones/arrays 4/4; objeto propio 4/4; patrón 1/1; prueba/documentación 0/1 | `EventAgendaFilter` y `EventAgendaManager` están documentados; falta una prueba específica registrada de búsqueda interactiva. | **9/10** |
| **DWS RA1** — arquitectura servidor | páginas dinámicas 3/3; ejecución e integración PHP/servidor 3/3; tecnologías y marcado 2/2; herramientas 2/2 | `docs/tecnica.md`, las vistas PHP y la instalación describen Apache, PHP, PDO y herramientas. | **10/10** |
| **DWS RA2** — sentencias PHP y marcado | PHP embebido 4/4; sentencias/HTML resultante 2/2; directivas/redirecciones 1/1; variables/operadores 2/2; ámbitos 1/1 | Vistas y formularios funcionales; el clon limpio responde correctamente y el lint no detecta errores. | **10/10** |
| **DWS RA3** — estructuras y formularios | estructuras de control 3/3; arrays 2/2; funciones/comentarios 2/2; procesamiento de formularios 3/3 | Pruebas registradas de inscripción, filtros, alta, edición y baja en datos desechables. | **10/10** |
| **DWS RA6** — acceso a datos | conexión/tecnología 3/3; lectura/publicación 2/2; organización de datos 1/1; CRUD 3/3; prueba/documentación 1/1 | PDO, consultas preparadas, transacciones y casos CRUD documentados; no hay suite automatizada versionada. | **10/10** |
| **DIW RA1** — planificación visual | comunicación/presentación 3/3; color/tipografía 2/2; guía de estilo aplicada 1/2; tecnologías/plantillas 2/3 | `docs/diseno.md` es extenso, pero algunos componentes descritos no se verifican por completo en la interfaz actual. | **8/10** |
| **DIW RA2** — estilos y adaptación | estilos/clases 3/4; validación CSS 0/1; responsive 2/5 | Hay CSS externo, tema alternativo y capturas de portada en Chrome/Edge; falta evidencia de validador CSS y revisión visual completa de las vistas/browsers. | **5/10** |
| **DIW RA3** — preparación multimedia | derechos/procedencia 0/2; formatos/exportación 2/3; herramientas/optimización 0/3; animación 0/2 | Hay imágenes y vídeos, pero falta procedencia individual y evidencia de edición/optimización; no hay audio ni animación integrados en la entrega auditada. | **2/10** |
| **DIW RA4** — multimedia e interacción | tecnología/compatibilidad 1/2; herramienta gráfica/código 0/2; integración multimedia 0/2; estados/transiciones 1/2; compatibilidad en dispositivos 1/2 | Existen estados CSS y algunas pruebas responsive; faltan reproductores, evidencia de herramienta gráfica y matriz cross-browser completa. | **3/10** |

### Estimación por módulo y criterios transversales

| Módulo | RAs evaluados | Media simple orientativa | Lectura |
|---|---|---:|---|
| DWC | RA1–RA4 | **9,00/10** | Buena evidencia de implementación; faltan pruebas específicas de algunas interacciones de cliente. |
| DWS | RA1, RA2, RA3 y RA6 | **10,00/10** | Funcionalidad, instalación y pruebas documentadas; la estimación no sustituye la ponderación docente. |
| DIW | RA1–RA4 | **4,50/10** | La mayor brecha es multimedia y la cobertura visual/validación CSS. |

La media simple se muestra solo porque no se han proporcionado ponderaciones
por RA; la rúbrica define una media ponderada. No se asigna el modificador
transversal de hasta ±2 puntos: puesta en marcha y código tienen evidencia
parcialmente favorable, pero la presentación/defensa individual no se ha
evaluado y siguen pendientes correcciones documentales. Tampoco se aplica la
posible evaluación individual de la defensa.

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

## Clonación limpia y arranque

El 2026-12-01 se clonó `develop` en
`C:\xampp\htdocs\EvenHub-Clean-Audit-20261201-0253`. El clon estaba limpio
antes de configurar y quedó en `707141aefff49371084fe6aca2df2ecf46835eb6`.
Se copió `config/config.example.php` a `config/config.php` y se configuró la
base aislada `flock_audit_20261201_0253`. El esquema se importó desde una copia
temporal con ese nombre de base; no se modificó `flock_db`.

Entorno comprobado: Windows/XAMPP, Apache 2.4.58, PHP 8.2.12 y MariaDB 10.4.32.

| Comprobación | Resultado |
|---|---|
| Clon de `develop` y árbol limpio antes de configurar | Aprobado; hash exacto registrado arriba |
| Importación del esquema en base aislada | Aprobada: 5 tablas y 10 eventos semilla |
| `GET /public/` y `GET /public/eventos.php` | HTTP 200, contenido esperado y sin errores PHP visibles |
| `GET /public/evento.php?id=1` | HTTP 200, detalle del evento semilla |
| `GET /public/inscribirse.php?evento_id=1` | HTTP 200, formulario y token CSRF de sesión |
| `GET /public/login.php` | HTTP 200, sin errores PHP visibles |
| Login de demostración `admin` | Aprobado; redirige al panel de administración |
| Logout y protección del panel | Aprobado; una sesión cerrada vuelve al login |
| `php -l` en el clon | Aprobado en 43 archivos PHP |
| `node --check` en el clon | Aprobado en los 4 archivos JavaScript |
| `php -l` en la rama auditada | Aprobado en 48 archivos PHP |
| `node --check` en la rama auditada | Aprobado en los 4 archivos JavaScript |

El clon y la base fueron temporales y se eliminaron después de registrar los
resultados. La prueba de 2026-11-30 sobre `fd98f07` sigue siendo evidencia
histórica independiente; no sustituye esta comprobación del `develop` actual.

## Flujo Git y limpieza del repositorio

- La rama documental está en `8f6d27f` y coincide con su rama remota. Está
  cuatro commits por delante y uno por detrás de `develop`; los cambios de
  pagos presenciales (`a915e01`) y calendario (`33aba60`) pertenecen a esta
  rama, no al `develop` auditado.
- El nombre `feature/Documentation,-QA,-DevOps-&-Delivery-(Transversal)` no
  sigue la convención acordada de nombre inglés en kebab-case con el número de
  issue. El historial contiene ramas y merges que muestran trabajo
  continuado, pero también mensajes sin formato convencional o poco
  descriptivos, por ejemplo `Implement cash payment handling for event
  registrations` y `Implement code changes to enhance functionality and
  improve performance`. No se reescribe el historial existente como parte de
  esta auditoría; aplicar la convención en las siguientes ramas y commits.
- Las referencias local y remota de `develop` coinciden en
  `707141aefff49371084fe6aca2df2ecf46835eb6` (merge de la PR #43). La PR #44
  de multimedia apunta a ese `develop`, pero sigue abierta en borrador y no
  está fusionada. No hay una PR abierta para la rama documental actual.
- El checkout local que sirve `http://localhost/EvenHub-Agenda-Cultural/`
  corresponde a la rama documental, no a `develop`. En esa instancia el
  detalle del evento 9 respondió HTTP 200 sin etiquetas multimedia; las rutas
  de recursos bajo `public/media/` respondieron 404. El puerto
  `127.0.0.1:8137` no aceptó conexiones durante esta comprobación.
- El recuento actual es de 90 rutas versionadas en esta rama y 85 en
  `develop`. Se comprobaron nombres de archivo y contenido versionado: no se
  encontraron `.DS_Store`, `Thumbs.db`, `.env`, `config.php`, temporales,
  logs, backups, claves privadas ni coincidencias de patrones de tokens o
  claves. `WorkFlow/` y `*.docx` continúan excluidos por `.gitignore`.
- Las contraseñas de demostración están documentadas y sus hashes bcrypt
  corresponden a `admin123` y `cultura2026`; son solo para instalaciones
  locales de prueba y deben cambiarse antes de publicar una instancia.

## Estado de las issues de esta entrega

| Issue | Estado de aceptación observado | Siguiente paso |
|---|---|---|
| **#22 — Plan y registro de pruebas** | Parcial. En el checkout local de esta rama se verificó la reproducción básica de audio y vídeo en Chrome; la animación ofrece una alternativa estática con movimiento reducido. Firefox y Edge, el resto de tamaños/vistas, la validación CSS y las capturas siguen pendientes. `develop` no contiene estos cambios multimedia. | Mantener abierta; integrar la versión objetivo y completar la matriz con evidencias en los tres navegadores. |
| **#23 — Instalación** | La guía cubre requisitos, clonado, esquema, configuración, URLs y credenciales. Se verificó el arranque limpio de `develop` 707141a con una base aislada. | Integrar la documentación y cerrar solo después de comprobar que los criterios de aceptación restantes están satisfechos. |
| **#24 — Guía y modelo de datos** | Parcial. Guía, entidades y diagrama incluidos; no existe filtro de fecha en servidor ni historial completo de inscripciones. La gestión individual añadida en la rama local solo cubre reservas pendientes de pago. | Mantener abierta hasta que el producto cubra esos flujos o se ajuste formalmente su alcance. |
| **#25 — README** | El criterio del título en la issue se actualizó el 1 de diciembre para coincidir con el README: **FLOCK — Agenda Cultural**. La issue continúa abierta; no se han cerrado sus demás criterios. | Verificar el resto de criterios de aceptación en la versión que se integre antes de cerrar la issue. |
| **#26 — Auditoría transversal** | Parcial. Se contrastaron punto por punto los RA y se registraron estimaciones, la clonación limpia de `develop` y el escaneo de limpieza. No cumple plenamente el criterio de Git Flow por el nombre de rama/historial; faltan los pesos oficiales de RA y la defensa. | Mantener abierta; acordar los pesos con el docente, completar la defensa y aplicar la convención Git en futuras ramas/commits antes de declarar la entrega final. |
| **#27 — Defensa** | Guion, justificaciones y ejemplos de commits preparados; el equipo debe confirmar las atribuciones y ensayar las respuestas. | Mantener abierta hasta confirmar autoría y completar el ensayo individual/grupal. |

## Confirmaciones externas de entrega

- **Aprobación docente de la propuesta:** confirmada por el equipo.
- **Entrega de coevaluación:** pendiente; se tramita mediante la actividad
  independiente del docente y no se incorpora al repositorio.

## Orden recomendado

1. Resolver el estado de la PR #44: integrarla tras cerrar sus requisitos
   pendientes o actualizar su alcance; no marcar #19/#20/#22 como terminadas
   solo por la confirmación manual pre-merge.
2. Preparar y revisar un PR de la rama documental contra el `develop` real,
   separando o justificando los cambios funcionales de pagos y calendario que
   hoy no están en la rama base.
3. Conservar el registro de clonación limpia de `develop` para #23 y #26;
   repetirlo si cambia el commit objetivo antes de la entrega.
4. Completar la evidencia cross-browser y multimedia de #22 después de que la
   implementación correspondiente esté integrada.
5. Completar y verificar los criterios restantes de #25, confirmar con el
   docente las ponderaciones de la rúbrica para #26 y verificar
   atribuciones/ensayo de #27. La aprobación de la propuesta está confirmada;
   la coevaluación sigue pendiente de entrega.
6. Abordar las brechas funcionales de #24; cerrar issues solo con sus criterios
   comprobados y conservar abiertos los trabajos restantes.
