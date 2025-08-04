<?php /* Template Name: Product */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="product-section">
    <div class="container">
        <div class="row product-section-description">
            <div class="col-md-6 product-section-left">
                <h2><?php the_field("fgam_title");?></h2>
                <?php the_field("fgam_content");?>  
                
                <?php if (have_rows('fgam_repeater')) : ?>
                <?php while (have_rows('fgam_repeater')) : the_row(); ?>
                <div class="product-section-left-description">
                    <h4><?php the_sub_field("fgam_repeater_title");?></h4>
                    <?php the_sub_field("fgam_repeater_content");?>
                </div>
                <?php endwhile; ?>
                <?php endif; ?>
                
            </div>
            <div class="col-md-6 product-section-right">
                <?php $alt_text = get_field('fgam_image'); if (!empty($alt_text)) : ?>
                    <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                    title="<?php echo esc_attr($alt_text['title']); ?>"
                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                <?php endif; ?> 
            </div>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>