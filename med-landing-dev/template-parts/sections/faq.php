<?php
/**
 * Practical (non-clinical) FAQ. Native <details>, no JavaScript.
 * Clinical answers must not be added here without the physician's approval.
 */
$credentials = developer_get_professional_credentials();
$locations = developer_get_locations();
$location_names = implode(developer_text(' y ', ' and '), array_map(static function ($location) {
    return $location['venue'] . ' (' . $location['office'] . ')';
}, $locations));
$phone = developer_get_phone_number();

$faqs = [
    [
        'q' => developer_text('¿Cómo agendo una cita?', 'How do I book an appointment?'),
        'a' => developer_get_doctoralia_url()
            ? sprintf(developer_text('Puedes reservar en línea en la agenda de Doctoralia, eligiendo consultorio, día y hora, o escribir por WhatsApp al %s.', 'You can book online in the Doctoralia calendar, choosing location, day and time, or message us on WhatsApp at %s.'), $phone)
            : sprintf(developer_text('Escribe por WhatsApp al %s para consultar disponibilidad.', 'Message us on WhatsApp at %s to check availability.'), $phone),
    ],
    [
        'q' => developer_text('¿Dónde están los consultorios?', 'Where are the consultation offices?'),
        'a' => sprintf(developer_text('El Dr. Edgar E. Hernández atiende en Xalapa, Veracruz, en %s.', 'Dr. Edgar E. Hernández sees patients in Xalapa, Veracruz, at %s.'), $location_names),
    ],
    [
        'q' => developer_text('¿Qué debo llevar a mi primera consulta?', 'What should I bring to my first visit?'),
        'a' => developer_text('Si cuentas con ellos, lleva tus estudios de laboratorio e imagen más recientes, la lista de medicamentos que tomas y los informes médicos previos relacionados con tu riñón.', 'If you have them, bring your most recent lab and imaging results, the list of medicines you take and any previous medical reports related to your kidneys.'),
    ],
    [
        'q' => developer_text('¿Cómo puedo verificar sus credenciales?', 'How can I verify his credentials?'),
        'a' => sprintf(developer_text('Su cédula profesional (%1$s) y de especialidad (%2$s) pueden consultarse en el Registro Nacional de Profesionistas de la SEP, y su certificación en el Consejo Mexicano de Nefrología.', 'His professional license (%1$s) and specialty license (%2$s) can be checked in the SEP National Registry of Professionals, and his certification with the Mexican Council of Nephrology.'), $credentials['professional_license'], $credentials['specialty_license']),
    ],
    [
        'q' => developer_text('¿Atiende urgencias por este medio?', 'Can I use this site for emergencies?'),
        'a' => developer_text('No. Este sitio, WhatsApp y la agenda en línea no son medios de atención de urgencias. Ante síntomas graves acude al servicio de urgencias más cercano o llama al 911.', 'No. This site, WhatsApp and online booking are not emergency channels. For severe symptoms go to the nearest emergency department or call 911.'),
    ],
];
?>
<section id="preguntas-frecuentes" class="section-padding bg-white" aria-labelledby="preguntas-frecuentes-title">
    <div class="container-custom max-w-3xl">
        <p class="eyebrow"><?php echo esc_html(developer_text('Preguntas frecuentes', 'Frequently asked questions')); ?></p>
        <h2 id="preguntas-frecuentes-title" class="text-3xl md:text-4xl font-bold mb-8"><?php echo esc_html(developer_text('Antes de tu consulta', 'Before your visit')); ?></h2>
        <div class="faq-list">
            <?php foreach ($faqs as $faq) : ?>
                <details class="faq-item">
                    <summary><?php echo esc_html($faq['q']); ?></summary>
                    <p><?php echo esc_html($faq['a']); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
