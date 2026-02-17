<?php
/**
 * Template Part: Team Profiles – alternating image left/right, name, title, bio
 *
 * @package LancasterPAExecutorServices
 */

$profiles = get_field('team_profiles');
?>

<?php if ($profiles && is_array($profiles)) : ?>
<section class="section section--team-profiles">
    <div class="container">
        <?php foreach ($profiles as $index => $profile) :
            $image_left = ($index % 2) === 0;
            $modifier = $image_left ? 'team-profile--image-left' : 'team-profile--image-right';
        ?>
            <div class="team-profile <?php echo esc_attr($modifier); ?>">
                <div class="team-profile__image">
                    <?php if (!empty($profile['photo']['url'])) : ?>
                        <img src="<?php echo esc_url($profile['photo']['url']); ?>" alt="<?php echo esc_attr($profile['name'] ?? ''); ?>">
                    <?php else : ?>
                        <div class="team-profile__placeholder">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="team-profile__content reveal-divider-on-hover">
                    <?php if (!empty($profile['name'])) : ?>
                        <h3 class="team-profile__name heading-divider"><?php echo esc_html($profile['name']); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($profile['title'])) : ?>
                        <p class="team-profile__title"><?php echo esc_html($profile['title']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($profile['biography'])) : ?>
                        <div class="team-profile__bio-wrap">
                            <div class="team-profile__bio wysiwyg-content"><?php echo wp_kses_post($profile['biography']); ?></div>
                            <button type="button" class="team-profile__read-more" aria-expanded="false">Read more</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
