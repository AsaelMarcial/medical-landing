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
- [x] Derivados web (hero 4:5 sin logo, OG 1200 con logo, semblanza, 8 de galería en WebP 400/800) y retiro del retrato anterior del tema. Script reproducible fuera del repo; originales intactos en `imagenes-nuevas/` (excluida de Git por privacidad).
- [x] Sección «Práctica clínica» ES/EN (`template-parts/sections/gallery.php`), cuadrícula 2/4 columnas, lazy, sin JS.
- [x] Doctoralia: `inc/booking.php`, componente `doctoralia-widget.php`, sección `booking.php` (Home y Contacto, calendario), botón en Xalapa, enlace «Agenda en línea» en hero, carga diferida en `navigation.js`, evento `doctoralia_click`, `sameAs` y slug editable en Customizer.
- [x] Build Tailwind 4.3.0 correcto, `node --check` correcto, versión 1.8.0. Commit `bb59fab` en rama `codex/doctoralia-galeria-180` (GitHub).
- [x] Documentación: `AGENTS.md`/`CLAUDE.md`, bloque 1.8.0 y bitácora en `CONTEXTO-PROYECTO.md`.
- [x] Respaldo en VPS (`backups/20261209-before-180/`), staging y producción: `bb59fab` publicado. Ajuste `18672db` (ancho del widget botón) en GitHub, **pendiente de desplegar**: el sistema de permisos de la sesión SSH espera aprobación del usuario.
- [x] QA público en navegador: hero, galería, calendario Doctoralia (escritorio), móvil ES/EN sin desbordes, consola limpia. Lighthouse 1.8.0 móvil 98/99/100/100.
- [x] Análisis UX/SEO y mejoras 1.8.1 implementadas en local (ver sección 5).
- [x] 1.8.1 (`c45a7c9`) publicada con respaldo `backups/20261209-before-181`; QA en navegador correcto. Lighthouse móvil 96/100/100/100.
- [x] 1.8.2 (`1d37b3c`) publicada en producción y staging: semblanza recomprimida (400/640/800) y marco del calendario más ancho en móvil. Lighthouse móvil (2 corridas): 97/100/100/100, LCP 2.6 s, CLS 0.

## 4. Pendientes con el médico
- Aviso de privacidad: agregar a Doctoralia como tercero que recibe datos de reserva (texto legal aprobado; no se modificó).
- Autorizar retiro de `graficos/dredgar_profesional.png` (retrato inválido, accesible en el servidor).
- Confirmar pies de foto de la galería y consentimiento de pacientes visibles (#5, #10).
- Confirmar si se puede usar #17 (rostros de terceros).
- Confirmar que Doctoralia muestra los dos consultorios correctos.

---

## 5. Análisis UX y SEO (2026-12-09) → versión 1.8.1

### 5.1 Línea base medida (producción 1.8.0, Lighthouse 12.8.2 móvil)
Rendimiento 98 · Accesibilidad 99 · Buenas prácticas 100 · SEO 100. LCP 2.4 s, CLS 0, TBT 0 ms, FCP 1.1 s.
Avisos: `image-redundant-alt` (alt de la galería repetía el pie de foto) y ~19 KiB de imágenes más grandes de lo necesario.

### 5.2 Hallazgos

| # | Hallazgo | Impacto | Criterio |
|---|---|---|---|
| 1 | La agenda de Doctoralia estaba en la 7.ª sección (~6,000 px en escritorio, más en móvil). | Alto: el canal de reserva contratado casi no se veía. | Conversión: la acción principal debe estar a 1–2 pantallas y repetirse. |
| 2 | Header, menú móvil, barra fija móvil y CTA final solo ofrecían WhatsApp. | Alto | Coherencia de CTAs en toda la página. |
| 3 | El H1 era solo el nombre; «Nefrólogo en Xalapa» quedaba fuera del H1. | Medio (SEO local) | Google: encabezado principal descriptivo del tema y la ubicación. |
| 4 | La meta description de Inicio aún decía «Citas por WhatsApp» (extracto viejo en la BD). | Medio | Snippet coherente con la oferta actual. |
| 5 | Torre Hakim no tenía calle en el sitio ni en el schema; Doctoralia sí muestra «C. Jesús Reyes Heroles 36». | Medio (SEO local, NAP) | Google Business Profile, Doctoralia y sitio con el mismo nombre, dirección y teléfono. |
| 6 | Servicios: 12 tarjetas con texto largo en móvil (~3,000 px). | Medio | Escaneabilidad en móvil. |
| 7 | No había preguntas frecuentes prácticas. | Medio | Contenido útil centrado en el paciente (Helpful Content) y E-E-A-T. |
| 8 | Schema sin acción de reserva. | Bajo | Datos estructurados que reflejen cómo se agenda. |
| 9 | Alt repetido en la galería. | Bajo (a11y) | WCAG / Lighthouse. |

### 5.3 Cambios implementados en 1.8.1
- **Nuevo orden de Inicio:** Hero → Presentación del doctor → **Agenda en línea** → Procedimientos → Enfermedades → Formación y certificación → Galería → **Preguntas frecuentes** → Consultorios → Redes → CTA final.
- **Botón «Agendar cita»** (terracota, color de acento) en el header de escritorio, el menú móvil, la **barra fija móvil (dividida Agendar | WhatsApp)**, el hero (como CTA principal), la sección de enfermedades y el CTA final. En Inicio salta a `#agenda-en-linea`; en otras páginas va a Contacto `#agenda-en-linea`. Componente `developer_booking_button()`.
- **H1** = «Nefrólogo en Xalapa» + nombre del doctor (mismo aspecto visual).
- **Meta description** de Inicio usa siempre el texto del tema (WhatsApp o Doctoralia).
- **Dirección Torre Hakim**: «C. Jesús Reyes Heroles 36, Xalapa, Veracruz. Torre Hakim, Local 909» (tomada del perfil de Doctoralia del médico; confirmar código postal).
- **Servicios en móvil**: tarjetas sin extracto (<640 px), enlaces intactos para SEO interno.
- **FAQ** `template-parts/sections/faq.php`: cómo agendar, dónde, qué llevar, cómo verificar credenciales, urgencias. Solo logística, nada clínico. Se usa `<details>` nativo, sin JS y sin schema FAQPage (Google ya no muestra esos resultados para la mayoría de los sitios).
- **Schema Physician**: `potentialAction` ReserveAction → Doctoralia.
- **Galería**: `alt=""` porque el `<figcaption>` ya describe la imagen.
- Ancho del widget botón de Doctoralia (fix `18672db`, incluido).

### 5.4 Recomendaciones fuera del código (para el médico/usuario)
1. **Google Business Profile** de cada consultorio: verificar, usar exactamente el mismo NAP del sitio, enlazar `https://nefrologoedgar.com.mx`, horarios reales, fotos (las nuevas) y botón de reserva hacia Doctoralia.
2. **Reseñas**: Doctoralia muestra 15 opiniones de 5★. Invitar a pacientes a dejar reseña también en Google. No marcar reseñas de terceros con schema `AggregateRating` (Google lo considera auto-promocional).
3. **Horarios**: siguen sin publicarse. Si se confirman, agregarlos a schema `openingHoursSpecification` y al perfil de Google.
4. **Search Console**: revisar con sesión iniciada la indexación tras 1.8.x y solicitar reindexación de Inicio y Contacto.
5. **Contenido E-E-A-T**: biografía revisada por el médico, fecha de revisión médica en páginas de enfermedades y blog/FAQ clínico (Fase 2), siempre con aprobación médica.

### 5.4 bis Servidor
- Nginx sirve HTTP/1.1 (Lighthouse `uses-http2`). Activar `http2` en el `listen 443` aplica a todos los sitios del puerto (orza.mx, etc.); hacerlo en una ventana coordinada.

### 5.5 Pendientes con el médico (nuevos)
- Confirmar la respuesta «¿Qué debo llevar a mi primera consulta?».
- Confirmar el código postal de Torre Hakim.

## 6. Versión 1.8.3–1.8.4 (2026-12-09)

- **1.8.3** (`4c97d8c`): `inc/security.php` oculta la enumeración de usuarios para visitantes anónimos (`/wp-json/wp/v2/users`, `?author=N` → 404, autor en oEmbed). Se despliega dentro del endurecimiento del servidor.
- **1.8.4**: por preferencia del usuario, el orden de Inicio pasa a **Hero → Agenda en línea (Doctoralia) → Presentación del doctor** → Procedimientos → Enfermedades → Formación → Galería → FAQ → Consultorios → Redes → CTA.
  - Para no penalizar la carga inicial, el script de Doctoralia se inyecta solo cuando la sección está a ≤150 px de entrar en pantalla (antes 600 px) o al pulsar «Agendar cita».
  - El marco del calendario reserva 44rem de alto para que la página no salte cuando aparece el iframe (~740 px).
- [x] Endurecimiento del servidor (2026-12-09):
  - 1.8.3 publicada: `/wp-json/wp/v2/users` y `?author=1` → 404.
  - Respaldos automáticos diarios 03:30 (`/usr/local/sbin/med-landing-backup.sh`, timer `med-landing-backup.timer`, 14 copias en `backups/auto/`). **Falta copia externa.**
  - 8081 solo en `127.0.0.1` y reglas UFW eliminadas.
  - **3306 sin cambios:** pos-texano usa el MariaDB del host por la IP pública (desde la red Docker `texano_default` 172.19.0.0/16). Propuesta: `ufw allow from 172.19.0.0/16 to any port 3306 proto tcp`, quitar «Anywhere», fijar la subred en su compose y revisar el usuario `root@'%'`.
  - Plugins: Polylang 3.9.3, Rank Math 1.0.284, Site Kit 1.193.0, Fluent Forms 6.2.18 (inactivo); `hello` y `akismet` borrados.
  - HTTP/2 activo en los tres dominios (respaldo `/root/nginx-backup-20261209-pre-http2.tgz`).
  - Llave SSH `codex-med-landing-vps` (este equipo) en `authorized_keys` y fail2ban para sshd; contraseña root todavía activa.
  - Incidente: ~35 s de errores 500 (23:37:52–23:38:27) porque el `.env` de staging compartía `COMPOSE_PROJECT_NAME` con producción; corregido a `med_landing_170_stage`, base íntegra.
  - Observación: orza.mx ya respondía 502 antes del trabajo (sus servicios 3000/8000 no están corriendo); 3001/8001 siguen expuestos porque Docker se salta UFW.
- [x] 1.8.4 (`c36ebf7`) publicada por SSH directo (llave de este equipo); 5 rutas 200, orden verificado, logs limpios. Staging sigue en 1.8.2. Lighthouse: móvil 99/100/100/100 (LCP 2.0 s, CLS 0, Doctoralia no carga al inicio); escritorio 100/100/78/100 (LCP 0.8 s, CLS 0). El 78 de buenas prácticas en escritorio viene de las cookies de terceros del iframe de Doctoralia, visible desde la carga; no afecta Core Web Vitals.
