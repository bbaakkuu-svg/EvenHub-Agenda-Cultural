# Auditoría previa a la entrega

**Corte:** 2026-11-30
**Rama revisada:** `feature/Documentation,-QA,-DevOps-&-Delivery-(Transversal)`
**Commit sincronizado con `develop`:** `fd98f07`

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
| **DWS — Servidor y persistencia**: PHP, formularios, PDO y operaciones de negocio | `src/Database.php`, controladores y modelos; 42 archivos PHP pasan `php -l`. El registro de QA contiene pruebas HTTP de catálogo, detalle e inscripción. | Evidencia técnica presente. Las pruebas CRUD de alta, edición y baja aún están pendientes; el panel no incluye una pantalla para consultar inscripciones individuales. |
| **DIW — Diseño y responsive**: guía visual y estilos adaptables | `docs/diseno.md`, `public/css/styles.css`, tema alternativo y capturas reales de portada en Chrome y Edge, en tres viewports. | Portada comprobada sin desbordamiento horizontal. Catálogo, detalle y formulario necesitan revisión visual; Firefox no está instalado. |
| **DIW — Preparación e interacción multimedia** | Inventario en `docs/multimedia.md` y archivos de imagen/vídeo bajo `assets/`. | Parcial: no hay reproductor de audio/vídeo integrado ni evidencia de reproducción; falta validar procedencia/licencias y las pruebas multimedia. |
| **Entrega y puesta en marcha** | `docs/instalacion.md`; prueba de clonación y arranque descrita más abajo. | Verificado en este entorno local. |

Los criterios enumerados en esta tabla se basan en el resumen de resultados de
aprendizaje de `docs/propuesta_inicial.md`; no equivalen a una rúbrica de
puntuación confirmada por el docente.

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
- El diff de la rama contra `develop` se limita a documentación y evidencias
  visuales; no contiene cambios funcionales ajenos a esta entrega.
- No se encontró un PR abierto para esta rama al hacer la revisión.
- Se revisaron 84 rutas versionadas. No aparecen `config/config.php`,
  archivos `.env`, `.DS_Store`, `Thumbs.db`, logs, temporales, respaldos ni
  archivos `.pem`/`.key`. `config/config.php` y `scratch/` están ignorados por
  Git en la copia local.
- Las contraseñas de demostración están documentadas y sus hashes bcrypt
  corresponden a `admin123` y `cultura2026`; son solo para instalaciones
  locales de prueba y deben cambiarse antes de publicar una instancia.

## Estado de las issues de esta entrega

| Issue | Estado de aceptación observado | Siguiente paso |
|---|---|---|
| **#22 — Plan y registro de pruebas** | Parcial. Casos y pruebas HTTP documentados; hay capturas de portada en Chrome y Edge. Faltan CRUD, Firefox, revisión visual de otras páginas y reproducción multimedia. | Mantener abierta; completar después de disponer de las funciones multimedia de #19/#20 y de los navegadores/casos pendientes. |
| **#23 — Instalación** | Criterios de la guía cubiertos y arranque desde clon limpio comprobado. | Se puede cerrar después de integrar el cambio. |
| **#24 — Guía y modelo de datos** | Parcial. Guía, entidades y diagrama incluidos; no existe filtro de fecha en servidor ni pantalla de consulta individual de inscripciones. | Mantener abierta hasta que el producto cubra esos flujos o se ajuste formalmente su alcance. |
| **#25 — README** | Criterios cubiertos: título, descripción modular, requisitos, índice, autoría y situación de licencia. | Se puede cerrar después de integrar el cambio. |
| **#26 — Auditoría transversal** | Parcial. Clon limpio, arranque, historial y limpieza comprobados; no está disponible la rúbrica oficial con puntuaciones. | Solicitar/añadir la rúbrica docente para completar la comprobación y no inventar una nota. |
| **#27 — Defensa** | Guion, justificaciones y ejemplos de commits preparados; el equipo debe confirmar las atribuciones y ensayar las respuestas. | Mantener abierta hasta confirmar autoría y completar el ensayo individual/grupal. |

## Orden recomendado

1. Abrir un PR de esta entrega documental contra `develop`, una vez publicados
   los commits de la rama, y revisar el diff de forma incremental.
2. Tras el merge, cerrar #23 y #25, cuyos criterios están cubiertos.
3. Conseguir la rúbrica oficial y completar #26 sin inferir puntuaciones.
4. Confirmar con cada integrante las atribuciones y ensayar #27.
5. Resolver las carencias funcionales de #24 y las dependencias multimedia
   antes de completar #22; después ejecutar y registrar los casos restantes.
6. Eliminar la rama solo después de que su PR se haya fusionado y las tareas
   abiertas estén preservadas en sus issues.
