<section class="section-padding bg-primary text-white">
    <div class="container-custom text-center max-w-3xl">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4"><?php echo esc_html(developer_text('Agenda tu valoración en Xalapa', 'Book your assessment in Xalapa')); ?></h2>
        <p class="text-white/90 mb-6"><?php echo esc_html(developer_text('Reserva en línea en la agenda de Doctoralia o escríbenos por WhatsApp para elegir tu consultorio.', 'Book online in the Doctoralia calendar or message us on WhatsApp to choose your consultation location.')); ?></p>
        <div class="flex flex-wrap justify-center gap-3">
            <?php developer_booking_button(['placement' => 'closing', 'class' => 'cta-on-dark']); ?>
            <?php developer_whatsapp_button(['placement' => 'closing', 'class' => 'cta-on-dark']); ?>
        </div>
    </div>
</section>
