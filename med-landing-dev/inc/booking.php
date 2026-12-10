<?php
/**
 * Online booking (Doctoralia) and clinical practice gallery.
 *
 * Doctoralia widgets are rendered as plain profile links. The Docplanner script
 * (platform.docplanner.com/js/widget.js) is injected by navigation.js only when a
 * widget approaches the viewport, so it never blocks the first render.
 */

function developer_get_doctoralia_slug() {
    $slug = trim((string) get_theme_mod('doctoralia_slug', 'edgar-e-hernandez-enriquez'));

    return sanitize_title($slug);
}

function developer_get_doctoralia_url() {
    $slug = developer_get_doctoralia_slug();

    return $slug ? 'https://www.doctoralia.com.mx/perfil/' . $slug : '';
}

/**
 * Render a Doctoralia widget.
 *
 * @param string $type      'calendar' (big_with_calendar) or 'button' (big).
 * @param string $placement Analytics placement label.
 */
function developer_doctoralia_widget($type = 'calendar', $placement = 'content') {
    get_template_part('template-parts/components/doctoralia-widget', null, [
        'type'      => $type,
        'placement' => $placement,
    ]);
}

function developer_get_gallery_items() {
    $items = [
        ['file' => 'acceso-vascular', 'es' => 'Colocación de acceso vascular para hemodiálisis', 'en' => 'Vascular access placement for hemodialysis'],
        ['file' => 'procedimiento-ultrasonido', 'es' => 'Procedimiento guiado por ultrasonido', 'en' => 'Ultrasound-guided procedure'],
        ['file' => 'terapia-reemplazo-renal', 'es' => 'Terapia de reemplazo renal continua en hospitalización', 'en' => 'Continuous kidney replacement therapy in hospital care'],
        ['file' => 'biopsia-microscopio', 'es' => 'Revisión de biopsia renal al microscopio', 'en' => 'Reviewing a kidney biopsy under the microscope'],
        ['file' => 'histologia-glomerulo', 'es' => 'Glomérulo renal al microscopio', 'en' => 'Kidney glomerulus under the microscope'],
        ['file' => 'histologia-renal', 'es' => 'Estudio histológico del riñón', 'en' => 'Histological study of the kidney'],
        ['file' => 'ultrasonido-portatil', 'es' => 'Ultrasonido portátil en el punto de atención', 'en' => 'Portable point-of-care ultrasound'],
        ['file' => 'formacion-continua', 'es' => 'Formación médica continua en terapias de reemplazo renal', 'en' => 'Continuing medical education in kidney replacement therapy'],
    ];

    return array_values(array_filter($items, static function ($item) {
        return file_exists(DEVELOPER_THEME_DIR . '/assets/images/gallery/' . $item['file'] . '-800.webp');
    }));
}

function developer_get_gallery_image_url($file, $width = 800) {
    return DEVELOPER_THEME_URI . '/assets/images/gallery/' . $file . '-' . (int) $width . '.webp';
}

add_action('customize_register', static function ($wp_customize) {
    $wp_customize->add_setting('doctoralia_slug', [
        'default'           => 'edgar-e-hernandez-enriquez',
        'sanitize_callback' => 'sanitize_title',
    ]);
    $wp_customize->add_control('doctoralia_slug', [
        'label'       => __('Perfil de Doctoralia (slug)', 'med-landing-dev'),
        'description' => __('Parte final de la URL del perfil: doctoralia.com.mx/perfil/<slug>. Vacío oculta los widgets.', 'med-landing-dev'),
        'section'     => 'developer_contact',
        'type'        => 'text',
    ]);
}, 20);
