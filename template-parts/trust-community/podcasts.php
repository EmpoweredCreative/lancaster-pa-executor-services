<?php
/**
 * Template Part: Trust & Community Podcasts – heading + podcast links
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('podcasts_heading');
$podcasts = get_field('podcasts');
$has_podcast_content = false;
if ($podcasts && is_array($podcasts)) {
    foreach ($podcasts as $item) {
        if (!empty($item['url']) || !empty($item['embed_code'])) {
            $has_podcast_content = true;
            break;
        }
    }
}
?>

<?php if ($heading || $has_podcast_content) : ?>
<section class="section section--trust-podcasts reveal-divider-on-hover">
    <div class="container">
        <?php if ($heading) : ?>
            <h2 class="trust-podcasts__title heading-divider"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>
        <?php if ($podcasts && is_array($podcasts)) : ?>
            <div class="trust-podcasts__list">
                <?php foreach ($podcasts as $item) :
                    $has_embed = !empty($item['embed_code']);
                    $has_url = !empty($item['url']);
                    if (!$has_embed && !$has_url) continue;
                    $title = !empty($item['title']) ? $item['title'] : ($has_url ? $item['url'] : '');
                ?>
                    <div class="trust-podcasts__item">
                        <?php if ($has_embed) : ?>
                            <div class="trust-podcasts__embed">
                                <?php
                                $allowed = array(
                                    'iframe' => array(
                                        'src' => true, 'width' => true, 'height' => true,
                                        'frameborder' => true, 'allow' => true, 'allowfullscreen' => true,
                                        'loading' => true, 'style' => true, 'title' => true,
                                        'class' => true,
                                    ),
                                );
                                echo wp_kses($item['embed_code'], $allowed);
                                ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($has_url) : ?>
                            <a href="<?php echo esc_url($item['url']); ?>" class="trust-podcasts__link" target="_blank" rel="noopener noreferrer">
                                <?php echo esc_html($title); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
