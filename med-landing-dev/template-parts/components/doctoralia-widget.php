<?php
/**
 * Doctoralia booking widget. Without JavaScript (or before the lazy script
 * loads) it is a normal link to the doctor's Doctoralia profile.
 *
 * Args: type (calendar|button), placement.
 */
$profile_url = developer_get_doctoralia_url();
if (!$profile_url) {
    return;
}

$type = (isset($args['type']) && 'button' === $args['type']) ? 'button' : 'calendar';
$placement = isset($args['placement']) ? sanitize_key($args['placement']) : 'content';
$widget_id = wp_unique_id('zl-url-');
$label = developer_text('Reservar cita en Doctoralia', 'Book an appointment on Doctoralia');
?>
<div class="doctoralia-widget doctoralia-widget-<?php echo esc_attr($type); ?>" data-doctoralia-widget data-cta-placement="<?php echo esc_attr($placement); ?>">
    <a
        id="<?php echo esc_attr($widget_id); ?>"
        class="zl-url btn-doctoralia"
        href="<?php echo esc_url($profile_url); ?>"
        target="_blank"
        rel="nofollow noopener"
        data-doctoralia-cta
        data-cta-placement="<?php echo esc_attr($placement); ?>"
        data-zlw-doctor="<?php echo esc_attr(developer_get_doctoralia_slug()); ?>"
        data-zlw-type="<?php echo esc_attr('button' === $type ? 'big' : 'big_with_calendar'); ?>"
        data-zlw-opinion="false"
        data-zlw-hide-branding="true"
        data-zlw-saas-only="true"
        data-zlw-a11y-title="<?php echo esc_attr(developer_text('Widget de reserva de citas médicas', 'Medical appointment booking widget')); ?>"
    >
        <svg width="22" height="22" class="shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M16 2.5v4M8 2.5v4M3 9.5h18M8 14h3M8 17h6"/></svg>
        <span><?php echo esc_html($label); ?></span>
    </a>
</div>
