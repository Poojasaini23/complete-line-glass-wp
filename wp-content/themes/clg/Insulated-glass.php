<?php /* Template Name: Insulated Glass */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="Insulated-glass-product-section d-md-block d-none">
    <div class="container">
        <div class="row Insulated-glass-product-description">
            <div class="col-md-11 mx-auto Insulated-glass-product-title">
                <div class="Insulated-glass-product-heading"><?php the_field("insulated_glass_product_title");?></div>
                <h2><?php the_field("insulated_glass_title");?></h2>
                <?php the_field("insulated_glass_content");?>
            </div>
            <div class="col-lg-7 col-md-6 Insulated-glass-product-left">
                <?php $alt_text = get_field('insulated_glass_left_image'); if (!empty($alt_text)) : ?>
                <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                    title="<?php echo esc_attr($alt_text['title']); ?>"
                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                <?php endif; ?>

                <h3><?php the_field("insulated_glass_left_title");?></h3>
                <?php the_field("insulated_glass_left_content");?>
            </div>
            <div class="col-lg-5 col-md-6 Insulated-glass-product-right">
                <?php if (!empty(get_field('insulated_glass_right_title'))) : ?>
                    <h3><?php the_field("insulated_glass_right_title");?></h3>
                <?php endif; ?>
                <?php if (have_rows('insulated_glass_right_repeater')) :  $i = 1;  ?>
                <?php while (have_rows('insulated_glass_right_repeater')) : the_row(); ?>
                <div class="Insulated-glass-product-right-description">
                    <div class="Insulated-glass-product-right-description-number"><?php echo $i; ?></div>
                    <h4><?php the_sub_field("insulated_glass_right_repeater_title");?></h4>
                </div>
                <?php $i++; endwhile; ?>
                <?php endif; ?>

                <div class="Insulated-glass-product-right-content">
                    <?php $alt_text = get_field('igcc_certification_image'); if (!empty($alt_text)) : ?>
                    <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                    <?php endif; ?>
                    <div class="Insulated-glass-product-right-contents">
                        <h3><?php the_field("igcc_certification_title");?></h3>
                        <?php the_field("igcc_certification_content");?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="Insulated-glass-product-section d-md-none d-block">
    <div class="container">
        <div class="row Insulated-glass-product-description">
            <div class="col-12 Insulated-glass-product-right">
                <div class="Insulated-glass-product-title">
                    <div class="Insulated-glass-product-heading"><?php the_field("insulated_glass_product_title");?>
                    </div>
                    <h2><?php the_field("insulated_glass_title");?></h2>
                    <?php the_field("insulated_glass_content");?>
                </div>
                <div class="Insulated-glass-product-left">
                    <?php $alt_text = get_field('insulated_glass_left_image'); if (!empty($alt_text)) : ?>
                    <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                    <?php endif; ?>
                </div>
                <div class="Insulated-glass-product-rights">
                    <h3><?php the_field("insulated_glass_right_title");?></h3>
                    <?php if (have_rows('insulated_glass_right_repeater')) :  $i = 1;  ?>
                    <?php while (have_rows('insulated_glass_right_repeater')) : the_row(); ?>
                    <div class="Insulated-glass-product-right-description">
                        <div class="Insulated-glass-product-right-description-number"><?php echo $i; ?></div>
                        <h4><?php the_sub_field("insulated_glass_right_repeater_title");?></h4>
                    </div>
                    <?php $i++; endwhile; ?>
                    <?php endif; ?>
                </div>
                <div class="Insulated-glass-product-left Insulated-glass-product-right">
                    <h3><?php the_field("insulated_glass_left_title");?></h3>
                    <?php the_field("insulated_glass_left_content");?>
                </div>
                <div class="Insulated-glass-product-right">
                    <div class="Insulated-glass-product-right-content">
                        <?php $alt_text = get_field('igcc_certification_image'); if (!empty($alt_text)) : ?>
                        <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                            title="<?php echo esc_attr($alt_text['title']); ?>"
                            alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                        <?php endif; ?>
                        <div class="Insulated-glass-product-right-contents">
                            <h3><?php the_field("igcc_certification_title");?></h3>
                            <?php the_field("igcc_certification_content");?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>