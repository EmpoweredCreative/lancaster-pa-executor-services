<?php
/**
 * Template Part: Trust & Community Videos – heading with divider, 2-col YouTube grid
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('videos_heading');
$videos = get_field('videos');
?>

<?php if ($heading || ($videos && is_array($videos))) : ?>
<section class="section section--trust-videos reveal-divider-on-hover">
    <div class="container">
        <?php if ($heading) : ?>
            <h2 class="trust-videos__title heading-divider"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>
        <?php if ($videos && is_array($videos)) : ?>
            <div class="trust-videos__grid">
                <?php foreach ($videos as $item) : ?>
                    <?php if (!empty($item['video_url'])) :
                        $embed = wp_oembed_get(esc_url($item['video_url']));
                        if ($embed) : ?>
                        <div class="trust-videos__item">
                            <div class="trust-videos__embed">
                                <?php echo $embed; ?>
                            </div>
                        </div>
                        <?php endif;
                    endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
