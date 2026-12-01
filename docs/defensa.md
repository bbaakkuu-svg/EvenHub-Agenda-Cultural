# Guion de defensa y preparación

Documento de apoyo para preparar la demostración de FLOCK y justificar
decisiones técnicas. Las atribuciones siguientes se basan en mensajes del
historial Git y deben contrastarse con el equipo antes de presentarlas como
una descripción completa de la autoría.

## Guion de demostración

1. **Presentación (1 min):** explicar que FLOCK publica la agenda cultural
   municipal y permite consultar eventos y reservar plazas.
2. **Recorrido de visitante (2 min):** navegar por el catálogo, filtrar
   actividades, abrir el detalle de un evento y mostrar la disponibilidad.
3. **Reserva (1 min):** completar una inscripción con datos ficticios y
   explicar el localizador, el control de aforo y la diferencia entre una
   reserva gratuita confirmada y una reserva de pago pendiente de cobro.
4. **Gestión (2 min):** iniciar sesión, revisar las métricas y próximos
   eventos, crear un evento de prueba y mostrar su edición. Usar una base de
   datos desechable si se demuestra la eliminación, porque también elimina
   sus inscripciones.
5. **Arquitectura y seguridad (1 min):** describir el recorrido navegador →
   PHP → PDO → MariaDB/MySQL y las protecciones principales.
6. **Cierre (1 min):** indicar con claridad las funciones pendientes; la
   gestión permite consultar reservas pendientes de pago, pero aún no ofrece
   un historial completo de asistentes. Los reproductores de audio y vídeo y
   la animación están integrados en el detalle; quedan pendientes la matriz
   visual en Chrome, Firefox y Edge y la evidencia de validación CSS.

La secuencia dura aproximadamente ocho minutos; reservar tiempo para preguntas
si el formato de la defensa lo permite.

## Justificaciones técnicas

- **Aplicación web tradicional:** las páginas PHP renderizan el contenido en
  servidor y usan formularios HTTP para las operaciones; esto mantiene el
  flujo de la aplicación simple y apropiado para el alcance del proyecto.
- **Persistencia:** PDO conecta con MariaDB/MySQL y las consultas preparadas
  permiten pasar los valores como parámetros.
- **Inscripciones:** el servidor valida los datos y la disponibilidad antes
  de confirmar plazas; el formulario usa un token CSRF. En eventos de pago, la
  plaza queda retenida hasta el cobro presencial o el vencimiento del plazo,
  con un máximo de 24 horas y sin superar el inicio del evento.
- **Acceso de gestión:** las rutas de gestión requieren sesión; la contraseña
  se verifica contra su hash y la sesión se regenera tras iniciar sesión.
- **Interfaz:** Bootstrap y las hojas CSS propias proporcionan la cuadrícula
  responsive; los cambios visuales se deben revisar con teclado y en varios
  tamaños de pantalla.
- **Multimedia:** el detalle integra reproductores HTML nativos para audio y
  vídeo y una animación con alternativa estática para `prefers-reduced-motion`.
  El inventario documenta fuentes, formatos, edición y licencias; aún debe
  confirmarse la procedencia y el permiso de reutilización de la identidad
  gráfica institucional.

## Preparación individual de bloques críticos

- **Conexión PDO — `app/Infrastructure/Database.php`:** explicar la carga de configuración,
  el DSN, el modo de excepciones, las consultas preparadas usadas por los
  modelos y por qué el error visible al usuario no incluye credenciales.
- **Validación JavaScript — `public/assets/js/validator.js`:** describir las
  expresiones regulares de nombre, correo, teléfono y hora, los eventos
  `blur`/`input`, y por qué la validación del servidor sigue siendo necesaria.
- **Diseño responsive — `public/assets/css/styles.css`:** mostrar la cuadrícula
  Bootstrap de tarjetas y las reglas por breakpoint; comprobar con teclado y
  viewport reducido que los controles siguen operables.
- **Pruebas del catálogo y CRUD — `docs/pruebas.md`:** CAT-06 y CRUD-01–CRUD-05
  se comprobaron por HTTP/PDO con una base desechable. Esta evidencia acredita
  las respuestas del servidor y los cambios de datos, no una prueba visual ni
  compatibilidad entre navegadores.
- **Multimedia:** mostrar los reproductores y la animación en el detalle,
  describir sus fuentes y atribuciones en `docs/multimedia.md`, y señalar que
  la matriz visual cross-browser y la confirmación de la identidad gráfica
  institucional siguen pendientes.

## Evidencia de contribuciones en Git

La siguiente tabla resume ejemplos de commits no merge visibles en
`develop`; no sustituye la confirmación de responsabilidades del equipo.

| Identidad mostrada en Git | Ejemplos de commits | Área reflejada por los mensajes |
|---|---|---|
| Bakunin Sosa / `bbaakkuu-svg` | `4b41dde`, `1c68268`, `31b0dfc`, `09d5e11` | Formularios de eventos, correcciones de filtros/credenciales, eliminación de eventos y correcciones de la lista. |
| Darío Rumí Cabello / `dariorumi5` | `b82d46b`, `3638f69`, `9084bc5`, `8a4f88c` | Estilos responsive, navegación/tema y página de agenda. |
| `Faseisee` | `d1340d3`, `d3cf116`, `b0cc138` | Formularios CRUD y flujo de eliminación de eventos. |

Antes de la defensa, cada participante debe revisar los commits que se le
atribuyen, confirmar su identidad/alias y completar los aportes que no puedan
deducirse del historial. No se incluyen direcciones de correo personales.

## Preguntas para practicar

- ¿Cómo se evita confirmar más plazas de las disponibles?
- ¿Qué validaciones se ejecutan en el servidor además de las del navegador?
- ¿Por qué se usan consultas preparadas y tokens CSRF?
- ¿Qué información ofrece actualmente el panel y qué funciones todavía no
  están implementadas?
- ¿Qué evidencias se han ejecutado realmente en navegador y cuáles son solo
  pruebas HTTP?
