<?php
/**
 * Template Part: About Team Section
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('team_title') ?: 'Our Team';
$team_members = get_field('team_members');
?>

<?php if ($team_members) : ?>
<section class="section section--team">
    <div class="container">
        <div class="section__header">
            <h2 class="section__title"><?php echo esc_html($title); ?></h2>
        </div>

        <div class="team-grid">
            <?php foreach ($team_members as $member) : ?>
                <div class="team-card">
                    <div class="team-card__image">
                        <?php if (!empty($member['photo'])) : ?>
                            <img src="<?php echo esc_url($member['photo']['url']); ?>" alt="<?php echo esc_attr($member['name']); ?>">
                        <?php else : ?>
                            <div class="team-card__placeholder">
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="team-card__content">
                        <h3 class="team-card__name"><?php echo esc_html($member['name']); ?></h3>
                        <?php if (!empty($member['role'])) : ?>
                            <p class="team-card__role"><?php echo esc_html($member['role']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($member['bio'])) : ?>
                            <p class="team-card__bio"><?php echo esc_html($member['bio']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
