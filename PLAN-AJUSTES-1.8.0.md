# Plan de ajustes 1.8.0 — Imágenes nuevas, galería y Doctoralia

> Archivo vivo. Se actualiza cada vez que se completa una tarea.
> Inicio: 2026-12-09 (America/Mexico_City). Versión objetivo del tema: **1.8.0**.

## 1. Estado actual (auditoría 2026-12-09)

| Área | Estado |
|---|---|
| Producción | `https://nefrologoedgar.com.mx` sana. Tema 1.7.1, commit `fa4f8fb`, rama `codex/whatsapp-xalapa-170`. WordPress 7.2, PHP 8.2.32. |
| Código | Carpeta local = GitHub (sin diferencias de código). Docs locales con notas posteriores a sept. que no están en GitHub. |
| GitHub | `AsaelMarcial/medical-landing`. `main` atrasado 18 commits respecto a la rama productiva. |
| TLS | Renovado; vence 2027-02-06. |
| VPS | Debian 12, 76 días arriba, contenedores sanos, sin OOM. RAM justa (776 MiB swap en uso). |
| Riesgos | 3306 (MariaDB del host) y 8081 abiertos a internet; root por contraseña sin llaves; sin respaldos desde 22-sep; email admin `admin@medical-landing.local`; 3 plugins activos con updates; usuario admin expuesto en `/wp-json/wp/v2/users`. |
| Contenido | Retrato actual (`dredgar-profesional-*`) **ya no es válido** según el médico. Citas solo por WhatsApp. |

## 2. Qué vamos a agregar ahora

### 2.1 Nueva portada (hero)
- Imagen elegida: `imagenes-nuevas/WhatsApp Image 2026-11-04 at 7.46.37 PM.jpeg` (#1). Retrato de estudio, traje con insignia de la marca y fondo degradado verde-dorado de la paleta oficial. Es la única foto profesional de estudio y coincide con la identidad.
- Derivado 4:5 para el hero, sin el logotipo incrustado (ya aparece en el header). El fondo se reconstruye con el mismo degradado.
- Versión cuadrada completa (con logotipo) como imagen social Open Graph para que WhatsApp y Facebook la muestren al compartir.
- Se retira el retrato anterior del tema. Los originales del médico se conservan sin modificar en `imagenes-nuevas/`.

### 2.2 Foto en "Sobre el doctor"
- Imagen #0 (traje formal, exterior junto a escultura), recortada a 4:5.

### 2.3 Nueva sección "Práctica clínica" (galería)
Selección propuesta (orden de aparición):

| # | Imagen | Pie de foto propuesto |
|---|---|---|
| 10 | Colocación de acceso vascular guiado | Procedimientos de acceso vascular para hemodiálisis |
| 5 | Procedimiento con ultrasonido | Procedimientos guiados por ultrasonido |
| 3 | Equipo de terapia de reemplazo renal continuo | Terapia de reemplazo renal continua en pacientes hospitalizados |
| 15 | Revisión al microscopio (recortada, sin la pantalla del sistema hospitalario) | Interpretación de biopsia renal |
| 11 | Histología de glomérulo | Patología renal: glomérulo al microscopio |
| 9 | Histología renal (tinción especial) | Estudio histológico del riñón |
| 14 | Ultrasonido portátil | Ultrasonido en el punto de atención |
| 13 | Diplomado de Terapias de Reemplazo Renal Continuo | Formación médica continua |

Descartadas por defecto y por qué:
- #8: muestra documento de laboratorio de un paciente (privacidad).
- #12: ilustración con derechos de Oxford University Press.
- #7: muestra la tarjeta de otra médica.
- #17: rostros de personal/estudiantes sin consentimiento documentado.
- #4: caricatura/ilustración, no encaja con el tono premium.
- #2, #6, #16: de menor calidad o duplicadas de otras.

Diseño: cuadrícula responsive (2 columnas móvil, 4 escritorio), imágenes WebP con `loading="lazy"`, pies de foto ES/EN, sin sliders ni JavaScript adicional.

### 2.4 Integración Doctoralia (citas en línea)
- Perfil: `https://www.doctoralia.com.mx/perfil/edgar-e-hernandez-enriquez`.
- Widget **calendario** (`big_with_calendar`): nueva sección "Agenda en línea" en Home y en Contacto.
- Widget **botón** (`big`): en la página de consultorios (Xalapa).
- Carga diferida: el script `platform.docplanner.com/js/widget.js` solo se inyecta cuando el widget se acerca a la pantalla, para no afectar PageSpeed. Sin JavaScript queda un enlace funcional al perfil.
- Ids únicos por widget (el script reconoce la clase `.zl-url`).
- Hero: enlace secundario "Agenda en línea" hacia la sección.
- Schema: perfil de Doctoralia en `sameAs`.
- Decisión: las citas pasan de "exclusivamente WhatsApp" a **WhatsApp + Doctoralia**. Se actualizan textos y documentación.

### 2.5 Publicación
- Respaldo SQL + tema en el VPS antes de desplegar.
- Nueva rama `codex/doctoralia-galeria-180` en GitHub; pull en `/opt/med-landing-dev/repo`; limpiar solo la caché del sitio médico.
- QA público ES/EN, móvil/escritorio, widgets y Lighthouse.

### 2.6 Riesgos del servidor (fase siguiente, requiere confirmación)
Respaldos automáticos externos, email admin real, actualización de plugins, ocultar usuarios en REST, cerrar 3306/8081, llave SSH + usuario de despliegue. Estos cambios pueden afectar a otros proyectos del VPS y se harán con confirmación explícita.

## 3. Avance

- [x] Auditoría inicial (local, GitHub, sitio, VPS).
- [x] Análisis de las 18 imágenes y selección de portada.
- [ ] Derivados web (hero 4:5, OG, sobre el doctor, galería) y retiro del retrato anterior.
- [ ] Sección de galería ES/EN.
- [ ] Widgets Doctoralia con carga diferida + schema.
- [ ] Build, sintaxis JS, versión 1.8.0, documentación y bitácora.
- [ ] Respaldo en VPS, publicación en GitHub y servidor.
- [ ] QA público y Lighthouse.

## 4. Pendientes con el médico
- Confirmar pies de foto de la galería y consentimiento de pacientes visibles (#5, #10).
- Confirmar si se puede usar #17 (rostros de terceros).
- Confirmar que Doctoralia muestra los dos consultorios correctos.
