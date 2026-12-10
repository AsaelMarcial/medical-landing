<?php
/** Template Name: Contacto */
get_header();
?>
<main id="main-content">
    <section class="section-padding bg-white">
        <div class="container-custom max-w-3xl text-center">
            <p class="eyebrow"><?php echo esc_html(developer_text('Contacto y citas', 'Contact and appointments')); ?></p>
            <h1 class="text-3xl md:text-5xl font-bold mb-5"><?php echo esc_html(developer_text('Agenda tu consulta', 'Book your appointment')); ?></h1>
            <p class="text-lg text-text-muted mb-6"><?php echo esc_html(developer_text('Reserva en línea con Doctoralia o escríbenos por WhatsApp para consultar disponibilidad en Torre Hakim o Policlinica Óptima, en Xalapa.', 'Book online through Doctoralia or message us on WhatsApp to check availability at Torre Hakim or Policlinica Óptima in Xalapa.')); ?></p>
            <div class="flex flex-wrap justify-center gap-3">
                <?php developer_whatsapp_button(['placement' => 'contact']); ?>
                <?php if (developer_get_doctoralia_url()) : ?>
                    <a href="#agenda-en-linea" class="btn-outline" data-doctoralia-cta data-cta-placement="contact"><?php echo esc_html(developer_text('Ver agenda en línea', 'See online calendar')); ?></a>
                <?php endif; ?>
            </div>
            <p class="mt-4 text-base text-text-muted">WhatsApp: <?php echo esc_html(developer_get_phone_number()); ?></p>
            <p class="mt-5 text-sm text-text-muted"><?php echo esc_html(developer_text('Las reservas en Doctoralia se confirman en la plataforma. Por WhatsApp, enviar un mensaje no equivale a una cita confirmada.', 'Doctoralia bookings are confirmed on the platform. On WhatsApp, sending a message does not mean your appointment is confirmed.')); ?></p>
        </div>
    </section>
    <?php get_template_part('template-parts/sections/booking', null, ['placement' => 'contact-booking']); ?>
    <?php get_template_part('template-parts/sections/locations'); ?>
    <?php get_template_part('template-parts/sections/social'); ?>
</main>
<?php get_footer(); ?>
