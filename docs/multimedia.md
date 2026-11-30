# Recursos multimedia

Este documento inventaría los recursos multimedia que están en el repositorio
y distingue los archivos presentes de los reproductores integrados en la
interfaz. No acredita por sí solo permisos, licencias ni derechos de uso.

## Recursos disponibles

| Ruta | Contenido | Estado |
|---|---|---|
| `assets/img/` | Imágenes de categorías y eventos en formatos JPG y WebP. | Se utilizan como imágenes de portada o respaldo visual. |
| `assets/img/Logo-FLOCK.webp` | Logotipo FLOCK con versiones sobre fondos claro y coral en el mismo lienzo. | La versión sobre fondo claro se muestra recortada en la navegación principal. |
| `assets/img/Escudo-Ayuntamiento_Villaverde-de-la-Ribera.jpg` | Escudo del Ayuntamiento de Villaverde de la Ribera. | Se muestra junto al logotipo en la navegación principal. |
| `assets/video/concierto1-Pixabay-Josh_Malic.mp4` | Archivo de vídeo de concierto. | Archivo disponible; no se encontró un reproductor integrado en las vistas. |
| `assets/video/concierto2-Pixabay-ablink1234.mp4` | Archivo de vídeo de concierto. | Archivo disponible; no se encontró un reproductor integrado en las vistas. |

No se encontró un directorio de audio ni un elemento `<audio>` integrado en
las vistas durante la revisión de esta entrega.

## Integración y accesibilidad

Los archivos de vídeo todavía no están enlazados desde una vista pública con
controles de reproducción. Antes de integrarlos, hay que verificar su origen y
condiciones de uso, optimizar el formato/tamaño y añadir controles accesibles,
subtítulos o una transcripción cuando corresponda.

La integración de reproductores y las transiciones asociadas siguen pendientes
en las issues #19 y #20. Por ese motivo, la documentación de QA marca los casos
multimedia como bloqueados y no como pruebas aprobadas.

## Pendiente de completar

- Registrar la procedencia y licencia de cada recurso multimedia.
- Incorporar el contenido multimedia a las páginas adecuadas con controles
  utilizables por teclado y tecnologías de asistencia.
- Probar carga, reproducción, pausa, errores y comportamiento responsive en
  los navegadores objetivo.
