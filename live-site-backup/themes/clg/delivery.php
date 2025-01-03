<?php /* Template Name: Delivery */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="tempered-glass-section delivery-service-section">
    <div class="tempered-glass-header-banner"
        style="background-image: url('<?php the_field("delivery_services_background_image");?>');">
        <div class="tempered-glass-description  delivery-service-section-description">
            <div class="container">
                <div class="row Insulated-glass-product-description tempered-glass-desc  delivery-service-section-desc">
                    <div class="col-md-11 mx-auto Insulated-glass-product-title tempered-glass-title">
                        <h2><?php the_field("delivery_services_title");?></h2>
                        <?php the_field("delivery_services_content");?>
                    </div>
                    <?php if (have_rows('delivery_services_repeater')) :  $i = 1;  ?>
                    <?php while (have_rows('delivery_services_repeater')) : the_row(); ?>
                    <div class="col-md-4 delivery-service-section-repeater">
                        <div
                            class="Insulated-glass-product-right-description delivery-service-section-repeater-description">
                            <img src="<?php the_sub_field("delivery_services_repeater_image");?>" alt="" />
                            <div class="tempered-glass-right-content">
                                <h4><?php the_sub_field("delivery_services_repeater_title");?></h4>
                                <?php the_sub_field("delivery_services_repeater_content");?>
                            </div>
                        </div>
                    </div>
                    <?php $i++; endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="delivery-section-reach">
    <div class="container">
        <div class="row delivery-section-reach-descriptin">
            <div class="col-md-12 Insulated-glass-product-title">
                <h2><?php the_field("delivery_reach_title");?></h2>

                <?php $alt_text = get_field('delivery_reach_image'); if (!empty($alt_text)) : ?>
                <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                    title="<?php echo esc_attr($alt_text['title']); ?>"
                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>



<div class="product-section delivery-service-section-working">
    <div class="container">
        <div class="row product-section-description delivery-service-section-working-description">
            <div class="col-md-6 product-section-left delivery-service-section-working-left">
                <h2><?php the_field("contact_information_working_hours_title");?></h2>
                <?php the_field("contact_information_working_hours_content");?>

                <?php if (have_rows('contact_information_working_hours_repeater')) : ?>
                <?php while (have_rows('contact_information_working_hours_repeater')) : the_row(); ?>
                <div class="product-section-left-description">
                    <h4><?php the_sub_field("contact_information_working_hours_repeater_title");?></h4>
                    <?php the_sub_field("contact_information_working_hours_repeater_content");?>
                </div>
                <?php endwhile; ?>
                <?php endif; ?>

            </div>
            <div class="col-md-6 product-section-right delivery-service-section-working-right">
                <?php $alt_text = get_field('contact_information_working_hours_image'); if (!empty($alt_text)) : ?>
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