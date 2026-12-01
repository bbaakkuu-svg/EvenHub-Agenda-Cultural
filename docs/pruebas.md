# Plan y registro de pruebas manuales

## Alcance

Este registro cubre las comprobaciones responsive, de interacción y de
reproducción multimedia relacionadas con las issues #20 y #22.

- Inicio: `http://localhost/EvenHub-Agenda-Cultural/public/`
- Detalle de evento y reproductores: `http://localhost/EvenHub-Agenda-Cultural/public/evento.php?id=9`
- Componentes revisados: [detalle del evento](../views/eventos/detalle.php) y
  [estilos](../public/css/styles.css).

## Casos y resultados

El usuario confirmó el 1 de diciembre de 2026 que realizó las comprobaciones
indicadas en Chrome, Firefox y Edge y que todas funcionaron correctamente.
Los resultados de la tabla reflejan esa ejecución manual. No se comunicaron
las versiones exactas de los navegadores.

| ID | Comprobación | Resultado esperado | Chrome | Firefox | Edge |
|---|---|---|---|---|---|
| QA-RESP-01 | Revisar la página de inicio y el detalle del evento a 1280, 768 y 390 px. | Contenido adaptable, sin desbordamiento horizontal. | Correcto | Correcto | Correcto |
| QA-UI-01 | Pasar el ratón por tarjetas y botones; comprobar `:hover` y `:active`. | Microinteracciones visibles y transiciones fluidas. | Correcto | Correcto | Correcto |
| QA-UI-02 | Recorrer enlaces y controles con `Tab`. | El foco de teclado es visible. | Correcto | Correcto | Correcto |
| QA-MEDIA-01 | Reproducir, pausar y comprobar el avance del audio. | Controles disponibles; reproducción iniciada solo por el usuario. | Correcto | Correcto | Correcto |
| QA-MEDIA-02 | Comprobar la portada y reproducir, pausar y buscar en el vídeo. | Portada visible, controles funcionales y sin reproducción automática. | Correcto | Correcto | Correcto |
| QA-MEDIA-03 | Comprobar la carga de los recursos y observar errores de consola/red. | Audio y vídeo cargan sin errores que impidan su uso. | Correcto | Correcto | Correcto |

## Resumen de ejecución

| Navegador | Versión | Resultado |
|---|---|---|
| Chrome | No comunicada | Correcto |
| Firefox | No comunicada | Correcto |
| Edge | No comunicada | Correcto |

La ejecución fue realizada manualmente por el usuario. Las versiones exactas
y los códigos HTTP individuales no se registraron; por tanto, este documento
no los atribuye ni inventa.
