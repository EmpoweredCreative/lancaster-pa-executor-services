<?php
/**
 * Template Part: Home Team Preview Section
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('team_preview_title') ?: 'Meet the Team';
$subtitle = get_field('team_preview_subtitle');
$members = get_field('team_preview_members');
$team_page = get_permalink(get_page_by_path('meet-the-team'));
if (!$team_page) {
    $team_page = get_permalink(get_page_by_path('about'));
}
if (!$team_page) {
    $team_page = '#';
}
?>

<section class="section section--team reveal-divider-on-hover">
    <div class="container">
        <div class="section__header">
            <h2 class="section__title heading-divider"><?php echo esc_html($title); ?></h2>
        </div>

        <div class="team-preview-grid">
            <?php if ($members && is_array($members)) : ?>
                <?php foreach (array_slice($members, 0, 3) as $member) : ?>
                    <div class="team-preview-card">
                        <?php if (!empty($member['photo']['url'])) : ?>
                            <div class="team-preview-card__image">
                                <img src="<?php echo esc_url($member['photo']['url']); ?>" alt="<?php echo esc_attr($member['name'] ?? ''); ?>">
                            </div>
                        <?php else : ?>
                            <div class="team-preview-card__placeholder">
                                <span><?php echo esc_html(substr($member['name'] ?? 'T', 0, 1)); ?></span>
                            </div>
                        <?php endif; ?>
                        <h3 class="team-preview-card__name"><?php echo esc_html($member['name'] ?? 'Team Member'); ?></h3>
                        <?php if (!empty($member['role'])) : ?>
                            <p class="team-preview-card__role"><?php echo esc_html($member['role']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="team-preview-card">
                    <div class="team-preview-card__placeholder"><span>J</span></div>
                    <h3 class="team-preview-card__name">Jane Smith</h3>
                    <p class="team-preview-card__role">Principal</p>
                </div>
                <div class="team-preview-card">
                    <div class="team-preview-card__placeholder"><span>M</span></div>
                    <h3 class="team-preview-card__name">Michael Jones</h3>
                    <p class="team-preview-card__role">Estate Administrator</p>
                </div>
                <div class="team-preview-card">
                    <div class="team-preview-card__placeholder"><span>S</span></div>
                    <h3 class="team-preview-card__name">Sarah Williams</h3>
                    <p class="team-preview-card__role">Client Services</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="section__footer">
            <a href="<?php echo esc_url($team_page); ?>" class="btn btn--primary">
                Meet the Team
            </a>
        </div>
    </div>
</section>
