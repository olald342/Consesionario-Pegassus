# Laboratorio de fallas - U3S07

| # | Qué rompí | Lo que predije | Excepción y mensaje real | ¿El mensaje me orienta? |
|---|---|---|---|---|
| 1 | La ruta del archivo | | | |
| 2 | El JSON | | | |
| 3 | Un campo | | | |
| 4 | La búsqueda | | | |
| 5 | Un tipo de dato | | | |

## ¿Por qué el experimento 5 es el más peligroso?
Porque ningun producto es gratis y menos en carros
PHP convierte el texto "gratis" a número 0 sin lanzar error o rompe la vista más adelante al formatear el precio, el fallo pasa silencioso o corrompe datos financieros sin avisar dónde estuvo el origen