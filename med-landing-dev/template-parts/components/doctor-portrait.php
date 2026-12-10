<?php
/**
 * Professional portrait with branded fallback.
 *
 * Args: loading (lazy|eager), class, variant (portada|semblanza), sizes.
 */

$image_loading = isset($args['loading']) ? $args['loading'] : 'lazy';
$image_classes = !empty($args['class'])
    ? $args['class']
    : 'aspect-[4/5] w-full rounded-2xl object-cover shadow-xl';
$variant = !empty($args['variant']) ? $args['variant'] : 'portada';
$sizes = !empty($args['sizes']) ? $args['sizes'] : '(min-width: 1024px) 32rem, (min-width: 768px) 28rem, 90vw';
$files = developer_get_doctor_photo_files($variant);
$width = max($files['widths']);
$height = (int) round($width * $files['height_ratio']);
?>

<?php if (developer_has_doctor_photo($variant)) : ?>
    <picture class="block h-full w-full">
        <?php if (file_exists(developer_get_doctor_photo_path('large', 'webp', $variant))) : ?>
            <source
                type="image/webp"
                srcset="<?php echo developer_get_doctor_photo_srcset('webp', $variant); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URLs escaped in helper. ?>"
                sizes="<?php echo esc_attr($sizes); ?>"
            >
        <?php endif; ?>
        <img
            src="<?php echo esc_url(developer_get_doctor_photo_url('large', 'jpg', $variant)); ?>"
            srcset="<?php echo developer_get_doctor_photo_srcset('jpg', $variant); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URLs escaped in helper. ?>"
            sizes="<?php echo esc_attr($sizes); ?>"
            alt="<?php echo esc_attr(sprintf(__('Retrato profesional de %s', 'med-landing-dev'), developer_get_doctor_name())); ?>"
            class="<?php echo esc_attr($image_classes); ?>"
            width="<?php echo esc_attr($width); ?>"
            height="<?php echo esc_attr($height); ?>"
            loading="<?php echo esc_attr($image_loading); ?>"
            decoding="<?php echo 'eager' === $image_loading ? 'sync' : 'async'; ?>"
            fetchpriority="<?php echo 'eager' === $image_loading ? 'high' : 'auto'; ?>"
        >
    </picture>
<?php else : ?>
    <?php get_template_part('template-parts/components/brand-portrait', null, ['loading' => $image_loading]); ?>
<?php endif; ?>
