<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<?php $fea = get_field("about_option_button");
if ($fea == "Show") { ?>
<div class="home-about-section">
    <div class="container">
        <div class="row home-about-section-title">
            <div class="col-md-12">
                <h2><?php the_field("about_title");?></h2>
                <?php the_field("about_content");?>
            </div>
        </div>
        <div class="row home-about-section-repeater">
            <?php if (have_rows('about_repeater')) : ?>
            <?php while (have_rows('about_repeater')) : the_row(); ?>
                <div class="col-md-4 home-about-section-description">
                    <div class="home-about-section-content">
                        <h3><?php the_sub_field("about_repeater_title");?></h3>
                        <?php the_sub_field("about_repeater_content");?>
                    </div>
                </div>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php }
if ($fea == "Hide") { ?>
<?php } ?>



<?php $fea = get_field("our_products_option_button");
if ($fea == "Show") { ?>

<div class="home-product-section">
    <div class="container">
        <div class="row home-product-title">
            <div class="col-md-12">
                <div class="home-product-title-description">
                    <h2><?php the_field("our_products_title");?></h2> 
                    <div class="tj-section-3-tab">
                        <?php if (have_rows('our_products_repeater')) : $i = 1; ?>
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <?php while (have_rows('our_products_repeater')) : the_row();
                                $header = get_sub_field('our_products_repeater_title');?>
    
                            <li class="nav-item">
                                <a class="nav-link <?php if ($i == 1) echo 'active'; ?>"
                                    id="<?php echo sanitize_title($header); ?>-tab" data-toggle="tab" 
                                    href="#<?php echo sanitize_title($header); ?>" role="tab"
                                    aria-controls="<?php echo sanitize_title($header); ?>"
                                    aria-selected="true"><?php echo $header; ?>
                                </a>
                            </li>
     
                            <?php $i++; endwhile; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="member-section-1-right-description">
            <div class="tab-content" id="myTabContent">
            <?php $i = 1; while (have_rows('our_products_repeater')) : the_row(); $header = get_sub_field('our_products_repeater_title');?>
                <div class="tab-pane <?php if ($i == 1) echo ' active'; ?>" id="<?php echo sanitize_title($header); ?>" role="tabpanel" aria-labelledby="<?php echo sanitize_title($header); ?>-tab">
                    <div class="row home-product-description">
                        <div class="col-md-6 home-product-left">
                            <?php $alt_text = get_sub_field('our_products_repeater_image'); if (!empty($alt_text)) : ?>
                            <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                            title="<?php echo esc_attr($alt_text['title']); ?>"
                            alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>        
                                   
                        </div>  
                        <div class="col-md-6 home-product-right">
                            <div class="home-product-right-description">
                                <h3><?php the_sub_field("our_products_repeater_title");?></h3>
                                <?php the_sub_field("our_products_repeater_content");?>
                            </div>    
                        </div>
                    </div>        
                </div>
            <?php $i++; endwhile; ?>
            </div>
            <?php else :  endif; ?>
        </div>
    </div>
</div>

<?php } if ($fea == "Hide") {} ?>



<?php $fea = get_field("why_choose_option_button");
if ($fea == "Show") { ?>

<div class="home-choose-section">
    <div class="container-fluid">
        <div class="row home-choose-section-description">
            <div class="col-md-6 home-choose-section-left">
                <?php $alt_text = get_field('why_choose_image'); if (!empty($alt_text)) : ?>
                <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>" alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                <?php endif; ?> 
            </div>
            <div class="col-md-6 home-choose-section-right">
                <div class="home-choose-section-right-description">
                    <h2><?php the_field("why_choose_title");?></h2>
                    <?php if (have_rows('why_choose_repeater')) : ?>
                    <?php while (have_rows('why_choose_repeater')) : the_row(); ?>
                        <div class="home-choose-section-right-desc">
                            <img src="<?php the_sub_field("why_choose_repeater_icon");?>" alt=""/>
                            <div class="home-choose-section-right-desc-content">
                                <h3><?php the_sub_field("why_choose_repeater_title");?></h3>
                                <?php the_sub_field("why_choose_repeater_content");?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php } if ($fea == "Hide") {} ?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>