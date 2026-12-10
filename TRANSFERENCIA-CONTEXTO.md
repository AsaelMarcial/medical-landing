# Paquete de traspaso del proyecto — Medical Landing

**Preparado:** 2026-12-09 (America/Mexico_City)  
**Propósito:** permitir que otro chat, desarrollador o IA entienda el producto, su historia, decisiones, código, operación y pendientes sin depender de esta conversación.  
**Repositorio:** [github.com/AsaelMarcial/medical-landing](https://github.com/AsaelMarcial/medical-landing)  
**Sitio público:** [nefrologoedgar.com.mx](https://nefrologoedgar.com.mx)

> Este documento resume el estado con prioridad a las decisiones recientes. `CONTEXTO-PROYECTO.md` conserva una bitácora histórica extensa y debe leerse junto con esta guía. Sus notas antiguas pueden describir etapas superadas; para decisiones actuales manda el bloque de publicación 1.7.0/1.7.1, las reglas vigentes de `AGENTS.md` y esta guía. No se reconstruyeron conversaciones no disponibles en el repositorio.

## 1. En una frase

Sitio bilingüe premium en WordPress para el nefrólogo Dr. Edgar Eduardo Hernández Enríquez, con dos consultorios en Xalapa, que construye confianza y posicionamiento local y convierte consultas exclusivamente a conversaciones de WhatsApp.

## 2. Idea, objetivos y evolución del alcance

El concepto inicial fue una landing médica personalizada, rápida, accesible y profesional, hecha como tema WordPress propio y sin Elementor/page builders. Debía presentar al médico y sus credenciales, explicar servicios de nefrología, orientar sobre ubicaciones y facilitar citas. Se definió SEO local, español e inglés mediante Polylang y una estructura ampliable a blog, FAQ y testimonios.

El plan inicial contemplaba formulario (Fluent Forms), WhatsApp y teléfono, y mencionaba Xalapa y Boca del Río. El producto evolucionó. **La decisión vigente de 1.7.0 es WhatsApp exclusivamente, dos sedes ambas en Xalapa; Boca del Río se retiró y su URL histórica redirige 301 a Xalapa.** Fluent Forms se retira del flujo sin borrar datos. La identidad y el contenido médico se afinaron con materiales reales y revisión editorial. La optimización de rendimiento eliminó fuentes y dependencias frontend remotas donde fue posible.

El repositorio es deliberadamente el tema distribuible y su documentación, no un respaldo de WordPress. La instalación productiva, base de datos, plugins, uploads, configuración de servidor y respaldos viven fuera del repositorio.

## 3. Identidad y datos autorizados

- Marca: **Dr. Edgar E. Hernández — Nefrología**.
- Nombre público completo para texto/schema: **Dr. Edgar Eduardo Hernández Enríquez**.
- Especialidad: Nefrología.
- Cédula profesional `11751221`; especialidad `14852016`; certificación CMN `2025-2030`; COFEPRIS `2530092002A00059`.
- WhatsApp vigente: `+52 229 446 6698`, normalizado como `522294466698`.
- Sedes confirmadas: Torre Hakim, Local 909; Policlinica Óptima, Edificio D, detrás del estacionamiento, Consultorio 205 D.
- Direcciones, enlaces de mapa y detalles del tema: `med-landing-dev/inc/helpers.php` y Customizer. Verificar ahí antes de actualizar.
- No inventar años de experiencia, pacientes, horarios, servicios, disponibilidad, promesas clínicas ni sedes para procedimientos. Los textos ampliados de catéteres/biopsia siguen sujetos a revisión: `docs/REVISION-CLINICA-170.md`.

## 4. Estado conocido (últimas evidencias registradas)

- Último código publicado documentado: **1.7.1**, commit `209678b`, rama `codex/whatsapp-xalapa-170`; el archivo maestro registra QA y publicación el 22/09/2026. **No asumir que producción sigue en ese commit**: comprobar GitHub, servidor y web antes de desplegar.
- Rama local al crear este paquete: `codex/whatsapp-xalapa-170`.
- WordPress productivo reportado: 7.1.1; PHP 8.2.32; Debian 12; Docker y Nginx. Es evidencia del 22/09, no inspección nueva.
- Dominio canónico: `https://nefrologoedgar.com.mx`; `www` y HTTP redirigían al canónico. ES/EN fueron revisados.
- Código fuente `med-landing-dev/`; destino `wp-content/themes/med-landing-dev/`.
- Git remoto documentado: GitHub indicado arriba.
- SEO: auditoría pública del 20/10/2026 reportó sitemap de Rank Math con 54 URLs, todas 200, canonical propio, hreflang ES/EN recíproco y sin noindex; redirecciones históricas correctas y 404 intencionales con noindex. Search Console autenticado no se pudo revisar en esa fecha; última evidencia autenticada anterior: 07/10. HTTP 200 no demuestra indexación.
- Site Kit/Analytics 4/Search Console: hay datos históricos contradictorios de septiembre/octubre; confirmar panel actual. Sitemap fue enviado y hubo solicitudes de indexación, que no garantizan indexación.
- La migración bilingüe 1.7.0 se hizo explícitamente por WP-CLI. Fluent Forms conserva datos, pero no forma parte de las citas.
- Incidente VPS 24/09/2026: host de 1.8 GiB RAM sin swap sufrió OOM asociado a Java/Lavalink y degradación de red. Se recuperó y se añadió swap persistente de 2 GiB, `vm.swappiness=10`. No tocar otros proyectos del VPS.
- Certificado Let’s Encrypt tenía vencimiento observado 2026-12-08 y renovación automática activa. **Comprobar estado actual**.

## 5. Plan y cómo se construyó

1. Se definieron conversión, SEO local, diseño premium, accesibilidad y fases en `Plan.md`.
2. Se inventarió información clínica, operativa, gráfica y legal pendiente en `INFORMACION-A-SOLICITAR.md`.
3. Se integró identidad visual. Originales autoritativos en `med-landing-dev/graficos/`; derivados optimizados sin editar originales; fotografía y WebP en `assets/images/doctor/`.
4. Se implementó tema custom con plantillas y componentes PHP, contenido ES/EN y catálogo de servicios. Polylang gestiona idiomas; el tema genera schema médico; Rank Math gestiona metadatos/canonical/robots/sitemap.
5. Se iteraron UX responsive, accesibilidad, credenciales, sedes, contacto, SEO, rendimiento y legales. 1.7.0/1.7.1 incorporaron WhatsApp único, dos sedes Xalapa, migración bilingüe, mapas lazy y verificación de credenciales.
6. La migración 1.7.0 usa comando WP-CLI explícito con dry-run/huella/snapshot/protección de cambios; no muta contenido en visitas web. Ver `docs/DESPLIEGUE-170.md` y `med-landing-dev/inc/migration-170.php`.
7. Se probó en staging aislado y se desplegó a WordPress en VPS. No desplegar sin confirmar estado y respaldo reciente.
8. Seguimiento SEO público de octubre revisó sitemap, canonicals, hreflang, redirecciones y 404. Search Console quedó por reconfirmar autenticadamente.

## 6. Arquitectura y configuración técnica

- CMS: WordPress existente; no incluye Core, DB, plugins, uploads ni configuración Docker/Nginx.
- Tema PHP/HTML semántico en `med-landing-dev/`; CPT `servicio`; CPT `testimonio` reservado a fase futura.
- CSS: TailwindCSS v4. Fuente `assets/css/src/main.css`; salida `assets/css/tailwind-output.css`; `style.css` incorpora encabezado WP y CSS final.
- Build desde `med-landing-dev`: `npm run dev` (watch), `npm run build` (producción). `package.json` declara `@tailwindcss/cli ^4.1.0`; versión observada en builds 4.3.0. Lockfile incluido; `node_modules/` excluido del ZIP.
- JS: `assets/js/navigation.js` gestiona menú móvil, teclado/foco, header y CTA flotante sin jQuery directo. `animations.js` es progresivo/opcional. Ver `inc/enqueue.php` para lo cargado realmente.
- Idiomas: español principal e inglés mediante Polylang. Un fallback no equivale a traducción terminada.
- SEO: Rank Math para metadatos/canonical/robots/sitemap; Polylang para hreflang; schema en `inc/schema-markup.php`.
- Citas: WhatsApp; sin formulario de cita. Conservar datos históricos de Fluent Forms.
- LiteSpeed Cache solo producción; Cloudflare previsto, confirmar estado real. Nginx tenía proxy/cache según bitácora.
- Calidad: mobile first, WCAG AA, touch targets >=48px, sin page builder ni dependencia nueva de jQuery, evitar sliders/autoplay. Lighthouse 90+ como meta; puntajes anteriores no representan medición actual.

## 7. Diseño

Paleta: primary `#344729`, secondary `#4A5942`, accent `#7C2804`, gold `#C8B070`, blanco `#FFFFFF`, surface `#F7F7F7`, texto `#243126`, muted `#5F6B5A`. CTA WhatsApp reciente: fondo `#344729`, hover `#4A5942`; las menciones antiguas al verde WhatsApp son históricas. Tipografía de sistema; serif Georgia/Times opcional para display. Evitar Google Fonts por rendimiento.

## 8. Mapa de documentos y assets incluidos

- `AGENTS.md`: reglas, decisiones vigentes y protocolo documental.
- `CONTEXTO-PROYECTO.md`: maestro vivo y bitácora extensa; distinguir por fecha.
- `Plan.md`: plan y fases.
- `INFORMACION-A-SOLICITAR.md`: checklist de información y validaciones.
- `AUDITORIA-UX-Y-MULTILENGUAJE.md`: auditoría UX/idioma.
- `docs/DESPLIEGUE-170.md`: publicación, migración, reversión.
- `docs/REVISION-CLINICA-170.md`: textos que requieren revisión médica.
- `docs/PROPUESTA-COMERCIAL-DR-EDGAR-HERNANDEZ.md` y PDF: propuesta comercial; limitar distribución externa.
- `med-landing-dev/graficos/`: PDF de identidad y PNG originales; no modificar.
- `med-landing-dev/assets/images/brand/`, `assets/images/doctor/`: derivados web, logos, retrato y logo CMN.
- `med-landing-dev/inc/`: setup, helpers, CPT, carga de assets, schema, SEO, experiencia y migración.
- `med-landing-dev/template-parts/`, `templates/`, `page-*.php`: componentes y plantillas.
- `med-landing-dev/languages/`: traducciones y generador.
- `med-landing-dev/scripts/`: verificaciones y utilidades.
- `med-landing-dev/assets/css/`, `assets/js/`: CSS fuente/salida y JS.
- `package.json` y `package-lock.json`: build.
- No se incluye `.git` (historial completo) ni `node_modules`. Tampoco WordPress Core, DB, uploads externos, plugins instalados ni backup de producción.

## 9. Accesos y seguridad

- Repositorio: [github.com/AsaelMarcial/medical-landing](https://github.com/AsaelMarcial/medical-landing). Rama observada `codex/whatsapp-xalapa-170`. Permisos se otorgan desde GitHub del propietario; no hay token incluido.
- Producción pública: [https://nefrologoedgar.com.mx](https://nefrologoedgar.com.mx).
- VPS documentada: IP `74.208.222.71`, proveedor IONOS, Docker/Nginx. Confirmar que esos datos sigan vigentes.
- Proyecto VPS `/opt/med-landing-dev/`; clon `/opt/med-landing-dev/repo`; archivo privado de accesos/despliegue reportado en `/opt/med-landing-dev/DEPLOYMENT.md`, permisos `600`. **No está en el ZIP.** Pedir acceso al propietario por canal seguro.
- En septiembre no había clave pública en `/root/.ssh/authorized_keys`; quedó pendiente rotar contraseña compartida y restaurar acceso por clave. No reutilizar credenciales antiguas.
- Riesgos de septiembre: puertos `8081/tcp` y `3306/tcp` abiertos; MariaDB escuchaba en todas las interfaces. Una restricción requiere coordinar con otros proyectos del VPS.
- **No se incluyen contraseñas, llaves privadas, tokens, cookies, credenciales DB ni códigos MFA.** No añadirlos a documentación, repositorio, ZIP o chat. Rotar contraseñas previas compartidas y usar gestor/secret manager/canal seguro.

## 10. Pendientes para continuar

1. Comprobar rama, GitHub, producción, versión WordPress/PHP/tema y TLS; las auditorías son de septiembre/octubre.
2. Obtener aprobación del médico para textos ES/EN en `docs/REVISION-CLINICA-170.md`; no activar ampliaciones sin ella.
3. Revisar Search Console y estado del sitemap autenticadamente; diferenciar descubrimiento, rastreo e indexación.
4. Rotar credenciales compartidas, recuperar acceso SSH por llave y revisar puertos expuestos coordinando con otros servicios.
5. Verificar traducciones/relaciones Polylang, Rank Math, schema y rutas históricas.
6. Verificar renovación TLS (vencimiento registrado 8/12/2026).
7. No inventar horarios/datos faltantes: solicitar fuente al usuario/médico.
8. Después de cada cambio, actualizar Markdown afectado y agregar entrada acumulativa a la bitácora.

## 11. Buenas prácticas para la IA que retome

1. Leer `AGENTS.md`, esta guía y luego el bloque reciente de `CONTEXTO-PROYECTO.md`.
2. Revisar `git status`, rama y commit; preservar cambios ajenos.
3. Trabajar el tema solo en `med-landing-dev/`; no suponer que hay WordPress local.
4. Tratar la cronología como evidencia fechada y separar planes antiguos de decisiones actuales.
5. No tocar servidor, firewall, contenedores, DB o aplicaciones vecinas sin comprobar entorno, alcance y respaldo.
6. Ejecutar migraciones solo con WP-CLI explícito, dry run/huella/snapshot y guía documentada; nunca desde una petición web.
7. Antes de desplegar, confirmar WordPress/PHP, Multisite, plugins, backup y método autorizado.
8. No editar originales de `graficos/`; crear derivados en `assets/images/`.
9. Mantener ES/EN coherentes; no publicar claims clínicos sin aprobación.
10. Registrar cambios en Markdown y bitácora con fecha, objetivo, archivos, decisiones, validaciones y pendientes.
11. Mantener secretos fuera de documentación y paquetes compartibles.

## 12. Conflictos históricos a resolver con fecha

Hay referencias antiguas en `CONTEXTO-PROYECTO.md`, `Plan.md` y `AGENTS.md` a Boca del Río, formulario/teléfono, Alpine/GSAP/CDN y al destino WordPress aún no configurado. Para el producto, prevalecen las decisiones recientes 1.7.0/1.7.1 y las reglas actuales de `AGENTS.md`: dos sedes Xalapa, WhatsApp exclusivo y migración explícita. Para estado operativo, comprobar en vivo; no asumir que una auditoría pasada sigue vigente. El usuario actual siempre tiene prioridad.

## 13. Contenido del ZIP

Copia del repositorio a la fecha: documentos, tema, fuentes y salidas CSS, JavaScript, traducciones, gráficos originales, derivados, retrato y PDFs. Se excluyen `.git`, `node_modules` y secretos/archivos privados del servidor.
