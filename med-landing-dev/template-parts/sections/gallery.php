<?php
/**
 * Clinical practice gallery. Static grid, lazy images, no slider or extra JS.
 */
$items = developer_get_gallery_items();
if (!$items) {
    return;
}
$lang = 'en' === developer_get_current_language() ? 'en' : 'es';
?>
<section id="practica-clinica" class="section-padding bg-surface" aria-labelledby="practica-clinica-title">
    <div class="container-custom">
        <div class="max-w-2xl mb-10">
            <p class="eyebrow"><?php echo esc_html(developer_text('Práctica clínica', 'Clinical practice')); ?></p>
            <h2 id="practica-clinica-title" class="text-3xl md:text-4xl font-bold mb-4"><?php echo esc_html(developer_text('Nefrología en la práctica diaria', 'Nephrology in daily practice')); ?></h2>
            <p class="text-lg text-text-muted"><?php echo esc_html(developer_text('Procedimientos, estudio de biopsias y formación continua que forman parte del trabajo del Dr. Edgar E. Hernández.', 'Procedures, biopsy review and continuing education that are part of Dr. Edgar E. Hernández’s work.')); ?></p>
        </div>
        <ul class="gallery-grid" role="list">
            <?php foreach ($items as $item) : ?>
                <li>
                    <figure class="gallery-item">
                        <img
                            src="<?php echo esc_url(developer_get_gallery_image_url($item['file'], 800)); ?>"
                            srcset="<?php echo esc_url(developer_get_gallery_image_url($item['file'], 400)); ?> 400w, <?php echo esc_url(developer_get_gallery_image_url($item['file'], 800)); ?> 800w"
                            sizes="(min-width: 1024px) 18rem, (min-width: 640px) 45vw, 50vw"
                            alt="<?php echo esc_attr($item[$lang]); ?>"
                            width="800"
                            height="1000"
                            loading="lazy"
                            decoding="async"
                        >
                        <figcaption><?php echo esc_html($item[$lang]); ?></figcaption>
                    </figure>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
