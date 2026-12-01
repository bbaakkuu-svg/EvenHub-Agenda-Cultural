# Inventario multimedia

Este inventario describe los recursos incorporados a la versión prevista para
la entrega, su procedencia, licencia, formato y tratamiento. Los créditos se
incluyen voluntariamente para facilitar la trazabilidad; no sustituyen las
condiciones de cada licencia.

## Imágenes de eventos

Las imágenes de catálogo son WebP de 600 × 400 px. Se recortaron a 3:2 y se
optimizaron para web. Todas proceden de publicaciones concretas de Unsplash,
bajo la [Unsplash License](https://unsplash.com/license), que permite su uso
bajo sus condiciones y no exige atribución.

| Recurso | Formato, dimensiones y tamaño | Edición | Autor y fuente | Atribución recomendada |
|---|---|---|---|---|
| `public/media/images/evento-cine-social.webp` | WebP, 600 × 400, 28 932 B | Pillow 13.0.0: recorte 3:2, redimensionado y exportación WebP, calidad 78. | [Krists Luhaers](https://unsplash.com/@kristsll), [público en una sala de cine](https://unsplash.com/photos/person-watching-movie-AtPWnYNDJnM). | Foto de Krists Luhaers en Unsplash. |
| `public/media/images/evento-cineforum-juvenil.webp` | WebP, 600 × 400, 23 548 B | Pillow 13.0.0: recorte 3:2, redimensionado y exportación WebP, calidad 78. | [Rob Laughter](https://unsplash.com/@roblaughter), [telón de teatro](https://unsplash.com/photos/red-theater-curtain-WW1jsInXgwM). | Foto de Rob Laughter en Unsplash. |
| `public/media/images/evento-conferencia-sostenibilidad.webp` | WebP, 600 × 400, 15 396 B | Pillow 13.0.0: recorte 3:2, redimensionado y exportación WebP, calidad 78. | [Headway](https://unsplash.com/@headwayio), [público en una conferencia](https://unsplash.com/photos/crowd-of-people-sitting-on-chairs-inside-room-F2KRf_QfCqw). | Foto de Headway en Unsplash. |
| `public/media/images/evento-expo-arte-urbano.webp` | WebP, 600 × 400, 15 864 B | Pillow 13.0.0: recorte 3:2, redimensionado y exportación WebP, calidad 78. | [Zalfa Imani](https://unsplash.com/@zalfaimani), [visitante en una galería](https://unsplash.com/photos/woman-in-black-coat-standing-in-front-of-paintings-1xp5VxvyKL0). | Foto de Zalfa Imani en Unsplash. |
| `public/media/images/evento-feria-fanzines.webp` | WebP, 600 × 400, 61 392 B | Pillow 13.0.0: recorte 3:2, redimensionado y exportación WebP, calidad 78. | [Euronewsweek Media](https://unsplash.com/@euronewsweek), [feria editorial en Olympia London](https://unsplash.com/photos/busy-exhibition-hall-with-many-booths-and-attendees-KVvEpFVq_-U). | Foto de Euronewsweek Media en Unsplash. Representa una feria editorial, no un puesto de fanzines concreto. |
| `public/media/images/evento-festival-urbano.webp` | WebP, 600 × 400, 28 720 B | Pillow 13.0.0: recorte 3:2, redimensionado y exportación WebP, calidad 78. | [Sebastian Mark](https://unsplash.com/@sebastianmark), [puestos de festival con guirnaldas](https://unsplash.com/photos/festival-stalls-with-colorful-bunting-9xsXiWvjnLQ). | Foto de Sebastian Mark en Unsplash. |
| `public/media/images/evento-gala-coral.webp` | WebP, 600 × 400, 12 752 B | Pillow 13.0.0: recorte 3:2, redimensionado y exportación WebP, calidad 78. | [Amonwat Dumkrut](https://unsplash.com/@amonwatdumkrut), [cantantes en un escenario](https://unsplash.com/photos/three-singers-performing-on-stage-with-microphones-iM_BX8XqedQ). | Foto de Amonwat Dumkrut en Unsplash. Representa una actuación, no una gala específica. |
| `public/media/images/evento-jazz-medianoche.webp` | WebP, 600 × 400, 41 586 B | GIMP 3.2.8: recorte a 3:2, redimensionado y exportación WebP. | [Israel Palacio](https://unsplash.com/@israelpalacio), [micrófono con luces desenfocadas](https://unsplash.com/photos/bokeh-photography-of-condenser-microphone-Y20JJ_ddy9M). | Foto de Israel Palacio en Unsplash. |
| `public/media/images/evento-mesa-debate.webp` | WebP, 600 × 400, 22 980 B | Pillow 13.0.0: recorte 3:2, redimensionado y exportación WebP, calidad 78. | [Al Butler](https://unsplash.com/@albutler), [butacas de un auditorio](https://unsplash.com/photos/empty-rows-of-seats-in-a-dark-auditorium-s_oqP2s5NAs). | Foto de Al Butler en Unsplash. |

## Animación

| Recurso | Formato, dimensiones y tamaño | Herramienta y tratamiento | Fuentes, licencia y atribución |
|---|---|---|---|
| `public/media/images/agenda-cultural-animacion.gif` | GIF animado, 320 × 213, 12 fotogramas, 453 598 B. | Pillow 13.0.0: secuencia de imágenes fijas con transiciones fundidas, paleta de 128 colores y optimización GIF. | Derivado de las fotos de Sebastian Mark, Israel Palacio, Zalfa Imani y Krists Luhaers descritas arriba, bajo Unsplash License. Crédito recomendado: «Fotos de Sebastian Mark, Israel Palacio, Zalfa Imani y Krists Luhaers en Unsplash». |
| `public/media/images/agenda-cultural-animacion-poster.webp` | WebP estático, 320 × 213, 12 894 B. | Primer fotograma del GIF, exportado con Pillow como alternativa para quienes prefieren reducir el movimiento. | Mismas fuentes, licencia y atribución recomendada que la animación. |

La animación se muestra en el bloque multimedia del detalle del evento. El
elemento `<picture>` ofrece el fotograma estático cuando el navegador informa
`prefers-reduced-motion: reduce`; las transiciones CSS también se reducen en
todos los tamaños de pantalla.

## Audio y vídeo

El audio y el vídeo se integran en la ficha pública de cada evento. Los
reproductores HTML nativos ofrecen controles de reproducción y pausa; el vídeo
incluye póster y `playsinline`. Ambos usan carga `metadata` para no descargar
todo el recurso antes de que la persona lo reproduzca.

| Recurso | Formato y tamaño | Edición | Procedencia, licencia y atribución |
|---|---|---|---|
| `assets/audio/Sonido_ambiente.mp3` | MP3, 80,065 s, estéreo, 44,1 kHz, 256 kb/s, 2 562 089 B. | Original descargado sin modificar; fuente del archivo optimizado. | [WR-Sound-Library, «Relaxing Music from Xylophone with Street Traffic Ambiance or Sound»](https://pixabay.com/music/meditationspiritual-relaxing-music-from-xylophone-with-street-traffic-ambiance-or-sound-374738/), bajo [Pixabay Content License](https://pixabay.com/service/license-summary/). Crédito recomendado: «Música de WR-Sound-Library en Pixabay». La ficha indica registro en Content ID, por lo que una publicación en YouTube podría recibir reclamaciones automatizadas. |
| `public/media/audio/ambiente-cultural.mp3` | MP3, 80,065 s, estéreo, 44,1 kHz, 128 kb/s, 1 282 040 B. | FFmpeg 9.0.2: normalización EBU R128 a -16 LUFS/-1,5 dBTP, fundidos de entrada y salida de 1,5 s y codificación MP3 a 128 kb/s. | Derivado del audio de WR-Sound-Library en Pixabay descrito arriba; conserva la misma licencia y crédito. |
| `public/media/video/agenda-cultural-teaser.mp4` | MP4/H.264 + AAC, 1280 × 720, 30 fps, 14,2 s, 955 435 B. | FFmpeg 9.0.2: montaje de cuatro fotos con fundidos de 0,6 s, H.264 CRF 24, AAC a 128 kb/s y `faststart`. | Montaje con fotos de Sebastian Mark, Israel Palacio, Zalfa Imani y Krists Luhaers, bajo Unsplash License, y audio de WR-Sound-Library, bajo Pixabay Content License. Se recomiendan los créditos de todas las fuentes citadas. |

## Recursos institucionales y elementos retirados

`assets/img/Logo-FLOCK.webp` y
`assets/img/Escudo-Ayuntamiento_Villaverde-de-la-Ribera.jpg` se conservan como
identidad gráfica del proyecto. Su autoría, procedencia original y permiso de
reutilización no están especificados en el repositorio; el equipo debe
confirmarlos antes de publicar la aplicación fuera del contexto académico.

Se retiraron de la aplicación las imágenes de eventos y los dos vídeos
heredados de `assets/img/` y `assets/video/` al no disponer de procedencia y
licencia verificables. La imagen candidata de Gabriel Gurrola no se usa en la
galería ni en la animación porque no se pudo verificar la página original.

## Verificación

Las rutas de esta tabla describen los archivos que se sirven desde el proyecto.
Los casos de reproducción y compatibilidad por navegador se registran en
[`pruebas.md`](pruebas.md); este inventario no declara pruebas aprobadas por sí
solo.
