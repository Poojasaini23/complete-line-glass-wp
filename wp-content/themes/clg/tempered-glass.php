<?php /* Template Name: Tempered Glass */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="tempered-glass-section">
    <div class="tempered-glass-header-banner" style="background-image: url('<?php the_field("tempered_glass_header_banner");?>');">
        <div class="tempered-glass-description">
            <div class="container">
                <div class="row Insulated-glass-product-description tempered-glass-desc">
                    <div class="col-md-11 mx-auto Insulated-glass-product-title tempered-glass-title">
                        <h2><?php the_field("tempered_glass_title");?></h2>
                        <?php the_field("tempered_glass_content");?>
                    </div>
                    <div class="col-lg-7 Insulated-glass-product-left tempered-glass-left">
                        <?php $alt_text = get_field('tempered_glass_left_image'); if (!empty($alt_text)) : ?>
                            <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                            title="<?php echo esc_attr($alt_text['title']); ?>"
                            alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                        <?php endif; ?> 
                    </div>
                    <div class="col-lg-5 Insulated-glass-product-right tempered-glass-right">
                        <?php if (have_rows('tempered_glass_right_repeater')) :  $i = 1;  ?>
                        <?php while (have_rows('tempered_glass_right_repeater')) : the_row(); ?>
                        <div class="Insulated-glass-product-right-description">
                            <img src="<?php the_sub_field("tempered_glass_right_repeater_icon");?>" alt=""/>
                            <div class="tempered-glass-right-content">
                                <h4><?php the_sub_field("tempered_glass_right_repeater_title");?></h4>
                                <?php the_sub_field("tempered_glass_right_repeater_content");?>
                            </div>
                        </div>
                        <?php $i++; endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>