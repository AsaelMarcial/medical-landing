<?php
/**
 * Online booking section: Doctoralia calendar plus WhatsApp alternative.
 */
if (!developer_get_doctoralia_url()) {
    return;
}
$heading_tag = !empty($args['heading']) && 'h1' === $args['heading'] ? 'h1' : 'h2';
?>
<section id="agenda-en-linea" class="section-padding bg-white booking-section" aria-labelledby="agenda-en-linea-title">
    <div class="container-custom">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-5 lg:items-start">
            <div class="lg:col-span-2">
                <p class="eyebrow"><?php echo esc_html(developer_text('Agenda en línea', 'Online booking')); ?></p>
                <<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- whitelisted tag. ?> id="agenda-en-linea-title" class="text-3xl md:text-4xl font-bold mb-4"><?php echo esc_html(developer_text('Elige día y hora para tu consulta', 'Choose a day and time for your visit')); ?></<?php echo $heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                <p class="text-lg text-text-muted mb-6"><?php echo esc_html(developer_text('Reserva directamente en la agenda del Dr. Edgar E. Hernández en Doctoralia y recibe la confirmación en tu correo o teléfono.', 'Book directly in Dr. Edgar E. Hernández’s Doctoralia calendar and receive confirmation by email or phone.')); ?></p>
                <div class="rounded-2xl bg-surface p-5 mb-6">
                    <p class="font-semibold text-primary mb-2"><?php echo esc_html(developer_text('¿Prefieres hablar con nosotros?', 'Prefer to talk to us?')); ?></p>
                    <p class="text-base text-text-muted mb-4"><?php echo esc_html(developer_text('También puedes solicitar tu cita o resolver dudas por WhatsApp.', 'You can also request your appointment or ask questions via WhatsApp.')); ?></p>
                    <?php developer_whatsapp_button(['placement' => 'booking']); ?>
                </div>
                <p class="text-sm text-text-muted"><?php echo esc_html(developer_text('La agenda en línea es un servicio de Doctoralia; sus términos y aviso de privacidad aplican a los datos que registres ahí. No es un medio de atención de urgencias.', 'Online booking is provided by Doctoralia; its terms and privacy notice apply to the data you enter there. It is not a channel for emergencies.')); ?></p>
            </div>
            <div class="lg:col-span-3">
                <div class="booking-widget-frame">
                    <?php developer_doctoralia_widget('calendar', $args['placement'] ?? 'booking-section'); ?>
                </div>
            </div>
        </div>
    </div>
</section>
