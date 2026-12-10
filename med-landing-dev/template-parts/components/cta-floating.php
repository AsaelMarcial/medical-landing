<?php if (developer_get_whatsapp_number()) : ?>
<div data-floating-cta hidden class="fixed bottom-6 right-6 z-30 hidden lg:block">
    <?php developer_whatsapp_button(['placement' => 'floating', 'class' => 'shadow-lg rounded-full']); ?>
</div>
<div class="mobile-cta-bar fixed bottom-0 left-0 right-0 z-30 bg-white border-t border-primary/10 px-3 pt-2 lg:hidden">
    <div class="<?php echo developer_get_doctoralia_url() ? 'grid grid-cols-2 gap-2' : ''; ?>">
        <?php developer_booking_button(['placement' => 'mobile-bar', 'class' => 'w-full px-3 text-base', 'label' => developer_text('Agendar cita', 'Book now')]); ?>
        <?php developer_whatsapp_button(['placement' => 'mobile-bar', 'class' => 'w-full px-3 text-base', 'label' => 'WhatsApp']); ?>
    </div>
</div>
<?php endif; ?>
