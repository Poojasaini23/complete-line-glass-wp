
<?php /* Template Name: Projects */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="container Projects-section">
    <div class="row Projects-section-description">
                                <div class="col-lg-8 col-md-10 mx-auto">
                                    <div class="Projects-section-for">
                                        <?php if (have_rows('projects_repeater')) : ?>
                                            <?php while (have_rows('projects_repeater')) : the_row(); ?>
                                                <div class="Projects-section-left-description">

                                                    <?php
                                                    $alt_text = get_sub_field('projects_repeater_image');

                                                    if (!empty($alt_text)) : ?>
                                                        <img aria-label="<?php echo esc_attr($alt_text['title']); ?>" src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['title']); ?>" />
                                                    <?php endif; ?>


                                                </div>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="Projects-section-nav">
                                        <?php if (have_rows('projects_repeater')) : ?>
                                            <?php while (have_rows('projects_repeater')) : the_row(); ?>
                                                <div class="Projects-section-right-description">

                                                    <?php
                                                    $alt_text = get_sub_field('projects_repeater_image');

                                                    if (!empty($alt_text)) : ?>
                                                        <img aria-label="<?php echo esc_attr($alt_text['title']); ?>" src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['title']); ?>" />
                                                    <?php endif; ?>

                                                </div>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>