# Memoria técnica: EventHub – Agenda Cultural

## 1. Resumen de la arquitectura

EventHub se ha construido con una **arquitectura web tradicional multipágina**: PHP genera el HTML en el servidor, JavaScript y CSS aportan comportamiento y presentación en el navegador, y MySQL conserva los datos. La comunicación se hace únicamente con enlaces y formularios convencionales (GET y POST). No hay API REST, ni SPA, ni `fetch()`.

| Capa | Tecnología | Dónde se ejecuta |
|---|---|---|
| Presentación | HTML5, CSS3, Bootstrap 5.3.2 | Navegador |
| Comportamiento | JavaScript (vanilla) | Navegador |
| Servidor web | Apache (XAMPP) | Servidor |
| Lógica de aplicación | PHP con PDO | Servidor |
| Persistencia | MySQL / MariaDB | Servidor |
| Control de versiones | Git + GitHub | Repositorio del equipo |

```
Navegador ──GET/POST──► Apache ──► PHP (PDO) ──► MySQL
   ▲                                  │
   └────────── HTML generado ◄────────┘
```

## 2. Recorrido de una petición HTTP

**Ejemplo GET: listado de eventos.**

1. El usuario pulsa un enlace. El navegador resuelve el host, abre la conexión TCP y envía `GET /eventos.php?categoria=3&q=musica HTTP/1.1` con las cabeceras `Host`, `Cookie` y `Accept`.
2. **Apache** recibe la petición, la asocia al `DocumentRoot` del proyecto y, al tratarse de un `.php`, la entrega al intérprete de PHP.
3. **PHP** se ejecuta en el servidor: lee `$_GET`, recupera la sesión si procede y abre la conexión **PDO**.
4. `EventoCatalogo` lanza una consulta preparada sobre `eventos`, `categorias`, `espacios_municipales` e `inscripciones`, aplica los filtros y recibe las filas.
5. PHP recorre los resultados con un bucle y los inserta en la plantilla HTML, escapando la salida con `htmlspecialchars()`.
6. Apache responde `200 OK` con `Content-Type: text/html` y el documento ya completo.
7. El navegador construye el DOM, solicita los recursos enlazados (CSS, JS, imágenes, audio, vídeo) con nuevas peticiones GET y ejecuta el JavaScript.

**Ejemplo POST: gestionar un evento o inscribirse.**

1. El navegador envía el formulario (`method="post"`) con los datos en el cuerpo de la petición.
2. PHP los recibe en `$_POST` y **valida en el servidor**. La creación, edición y eliminación de eventos requieren sesión autenticada y token CSRF; la inscripción es pública y también valida un token CSRF de sesión.
3. La aplicación ejecuta una operación preparada con PDO. Las reservas verifican de nuevo el estado del evento y el aforo dentro de una transacción.
4. Tras guardar, PHP responde con una **redirección** (`header('Location: ...')`) siguiendo *Post/Redirect/Get*: se usa HTTP 303 en la inscripción y la redirección predeterminada en la gestión de eventos.
5. El navegador sigue la redirección con un GET y muestra la confirmación o el error.

```mermaid
sequenceDiagram
    participant N as Navegador
    participant A as Apache
    participant P as PHP
    participant M as MySQL
    N->>A: POST /create-event.php (formulario autenticado)
    A->>P: Ejecuta el script
    P->>M: INSERT (consulta preparada)
    M-->>P: OK
    P-->>N: 302 Location: detalle.php
    N->>A: GET /detalle.php
    A->>P: Ejecuta el script
    P->>M: SELECT
    M-->>P: Filas
    P-->>N: 200 OK + HTML
```

## 3. Ejecución en cliente y en servidor: responsabilidades

### Servidor (Apache + PHP + MySQL)

- **Procesamiento:** lógica de la aplicación, filtrado, generación de las vistas con PHP embebido en HTML.
- **Persistencia:** CRUD de `eventos` y consultas de `categorias`, `espacios_municipales`, `inscripciones` y `usuarios`, mediante PDO.
- **Sesiones y autenticación:** las cuentas se almacenan en `usuarios`; las contraseñas se verifican con `password_verify()` y las operaciones de gestión requieren autenticación.
- **Seguridad:** validación definitiva de todos los datos, consultas preparadas contra inyección SQL y escape de la salida contra XSS.
- **Calendario:** `public/index.php` genera el mes actual a partir de las fechas de la base de datos; los días con eventos enlazan a su ficha.

### Cliente (navegador)

- **Renderizado:** el navegador interpreta HTML y CSS y construye el DOM.
- **Interactividad:** JavaScript gestiona eventos y modifica el documento mediante `document` y `window`. `dom-interactions.js` crea la vista previa accesible del evento y calcula el importe estimado según plazas.
- **Validación:** el formulario se valida con JavaScript (expresiones regulares y control del evento `submit`) para dar respuesta inmediata.
- **Preferencias del usuario:** la vista de cuadrícula/lista del catálogo (`catalogView`) y el tema (`tema_visual`) se guardan en cookies no sensibles; los valores no reconocidos restablecen la cuadrícula y el tema claro.

**Regla de diseño:** el cliente mejora la experiencia, pero **nunca es de fiar**. Cualquier validación del navegador se repite en el servidor porque puede saltarse.

### Flujo de inscripción y control de aforo

`public/inscribirse.php` muestra el formulario y procesa el envío POST. El servidor valida nombre, correo, teléfono, observaciones y plazas antes de delegar el registro. `InscripcionRegistrar` ejecuta la reserva dentro de una transacción InnoDB: bloquea la fila del evento, vuelve a comprobar que siga activo y futuro, impide una segunda inscripción activa para el mismo evento y correo normalizado, y verifica de nuevo el aforo antes del `INSERT`. Así las reservas concurrentes no pueden superar la capacidad. Los eventos gratuitos generan reservas confirmadas; los de pago crean una retención de hasta 24 horas, con importe total y fecha límite no posterior al inicio del evento. Las consultas de aforo cuentan las reservas confirmadas y las retenciones vigentes, no las vencidas.

Tras confirmar la transacción, el controlador responde con una redirección HTTP 303 a `public/confirmacion-inscripcion.php` (Post/Redirect/Get). La confirmación recupera el registro mediante un localizador aleatorio no secuencial de 64 bits; la URL no contiene los datos personales del asistente. El personal gestiona cobros y cancelaciones desde `public/admin/pagos.php`, que requiere sesión autenticada y token CSRF. La operación bloquea el evento y la inscripción dentro de una transacción y solo permite confirmar un pago si la reserva sigue pendiente y vigente. Los formularios públicos usan token CSRF de sesión y la salida se escapa con `e()`. La validación HTML mejora la experiencia, pero todas las reglas de negocio se aplican de nuevo en el servidor.

## 4. Tecnologías y su integración con HTML

### PHP en el servidor

PHP se mezcla con el marcado dentro de los ficheros `.php`: Apache ejecuta los bloques `<?php ... ?>` y envía al navegador solo el HTML resultante, sin rastro del código PHP.

Apache ejecuta PHP mediante la integración configurada por XAMPP. No se usa un servidor de aplicaciones adicional.

Los modelos mantienen sus interfaces públicas y delegan responsabilidades específicas: `Evento` separa consultas de catálogo, resúmenes y persistencia; `Inscripcion` delega las lecturas en `InscripcionConsulta` y el registro en `InscripcionRegistrar`, que delega las comprobaciones de disponibilidad en `InscripcionDisponibilidad`. `config/config.php` aporta la configuración local y `Database` crea y comparte una única conexión PDO; la plantilla de ejemplo contiene solo parámetros, no abre conexiones. La pantalla de error de conexión se mantiene en `app/Views/errors/database-unavailable.php`.

Las imágenes de respaldo del catálogo se publican en `public/assets/media/images/` y se sirven localmente mediante `obtenerImagenEvento()`. El audio y el vídeo promocionales se publican en `public/assets/media/audio/` y `public/assets/media/video/`; su inventario, procedencia, licencias y herramientas de edición se documentan en [`multimedia.md`](multimedia.md).

### JavaScript en el navegador

- Los scripts se cargan desde `app/Views/layout/footer.php`: `cookies.js`, `validator.js`, `dom-interactions.js` y `EventAgendaManager.js`.
- Opera sobre el DOM que PHP ya ha generado y sin JavaScript la aplicación sigue funcionando con enlaces y formularios; con él gana validación y comodidad.
- El código se organiza en funciones reutilizables y clases pequeñas con responsabilidades diferenciadas. `public/assets/js/EventAgendaManager.js` conecta los controles del catálogo con `EventAgendaFilter`, que filtra las tarjetas cargadas.
- Particularidades de los scripts: se interpretan en el navegador, tipado dinámico, ejecución dirigida por eventos y acceso limitado por la seguridad del navegador.
- `public/assets/js/cookies.js` expone `setCookie`, `getCookie` y `deleteCookie`. `catalogView` acepta `grid` o `list` y expira en 180 días; `tema_visual` acepta `light` o `dark` y expira en 30 días. Ambas usan `path=/` y `SameSite=Lax`; solo contienen preferencias visuales, nunca credenciales ni datos personales.

#### Gestión del catálogo con `EventAgendaManager`

`EventAgendaManager` se inicializa únicamente en páginas que contienen el catálogo de eventos; conecta la entrada y el botón de reinicio con el DOM. `EventAgendaFilter` guarda las tarjetas cargadas, normaliza el texto y aplica el filtro, devolviendo las estadísticas para actualizar el contador. La búsqueda ignora diferencias entre mayúsculas y minúsculas y acentos.

El filtrado en vivo solo actúa sobre las tarjetas que PHP ya ha renderizado. El formulario GET y su botón Buscar siguen enviando la consulta al servidor; no se modifican las consultas ni se sustituyen los filtros de backend. Sin JavaScript, el formulario GET mantiene la búsqueda disponible.

#### Vista previa y estimación de plazas

`dom-interactions.js` construye la vista previa del evento con `document.createElement` y la añade al DOM. La ventana se cierra con el botón, al pulsar fuera o con Escape; gestiona el foco y limita la navegación por teclado. El estimador valida el número entero de plazas frente a la disponibilidad y muestra el total sin crear una reserva.

### HTML y CSS

HTML aporta la estructura semántica; CSS externo (con Bootstrap y estilos propios) aporta presentación responsive. El detalle visual se documenta en el documento de diseño.

## 5. Justificación de la arquitectura frente a una solución en cliente (SPA)

| Criterio | Tradicional (PHP + MySQL) | SPA + API |
|---|---|---|
| Complejidad | Un solo proyecto, un lenguaje de servidor | Dos proyectos, framework, API, CORS |
| Primera carga y SEO | HTML completo desde el servidor | Depende de descargar y ejecutar JS |
| Seguridad | Sesiones, validación y acceso a datos solo en servidor | Más superficie: tokens, CORS, lógica expuesta |
| Despliegue | Apache + PHP + MySQL (XAMPP) | Frontend y backend por separado |

**Ventajas de generar páginas dinámicamente en el servidor:**

- El contenido siempre refleja el estado actual de la base de datos.
- La lógica y los datos permanecen en el servidor, fuera del alcance del usuario.
- El navegador solo necesita interpretar HTML, CSS y un poco de JavaScript, por lo que funciona en cualquier dispositivo.

**Por qué es adecuada para EventHub:** es una agenda de consulta con formularios sencillos (publicar actividades, inscribirse), sin necesidad de funciones en tiempo real. El enfoque tradicional resuelve esos flujos con menos complejidad y coincide con el alcance exigido por el proyecto.

**Limitaciones asumidas:**

- Cada acción recarga la página, por lo que la experiencia es menos fluida que en una SPA.
- Parte de la carga recae en el servidor.
- Para una futura app móvil habría que exponer una API.

## 6. Herramientas utilizadas

| Ámbito | Herramienta | Uso |
|---|---|---|
| Entorno servidor | XAMPP (Apache, PHP, MySQL) | Ejecución local del proyecto |
| Base de datos  | phpMyAdmin / MySQL Workbench | Diseño, importación de `schema.sql` y pruebas |
| Editor | VS Code | Programación de PHP, JS y CSS |
| Depuración en cliente | DevTools del navegador | *Console* (errores JS), *Elements* (DOM y CSS), *Network* (peticiones, códigos de estado, cabeceras), *Application* (cookies) |
| Depuración en servidor | Log de errores de Apache y PHP, `var_dump()` | Diagnóstico de errores de PHP y de configuración |
| Validación | W3C CSS Validator | Comprobación de la hoja de estilos |
| Versionado | Git + GitHub | Historial y trabajo en equipo |
