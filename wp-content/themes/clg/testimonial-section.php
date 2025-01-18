<?php $fea = get_field("testimonials_option_button");
if ($fea == "Show") { ?>

<div class="testimonial-section">
    <div class="container">
        <div class="row testimonial-section-title">
            <div class="col-md-12">
                <div class="testimonial-section-small-title"> <?php the_field("testimonials_title"); ?></div>
                <h2><?php the_field("testimonials_heading"); ?></h2>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row testimonial-section-repeater">
            <?php if (have_rows('testimonials_repeater')) : ?>
            <?php while (have_rows('testimonials_repeater')) : the_row(); ?>
            <div class="col-md-4 testimonial-section-description">
                <div class="testimonial-section-content">
                    <img src="<?php the_sub_field("testimonials_repeater_image");?>" alt="" />
                    <?php the_sub_field("testimonials_repeater_content");?>

                    <div class="testimonial-section-desc">
                        <img src="<?php the_sub_field("testimonials_repeater_person_image");?>" alt="" />
                        <div class="testimonial-section-person">
                            <h3> <?php the_sub_field("testimonials_repeater_person_name");?></h3>
                            <?php the_sub_field("testimonials_repeater_person_position");?>
                        </div>
                    </div>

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



<?php $fea = get_field("gallery_section_option_button");
if ($fea == "Show") { ?>

<div class="container Projects-section">
    <div class="row Projects-section-description">
        <div class="col-lg-8 col-md-10 mx-auto">
            <div class="Projects-section-for">
                <?php if (have_rows('gallery_section_repeater')) : ?>
                <?php while (have_rows('gallery_section_repeater')) : the_row(); ?>
                <div class="Projects-section-left-description">

                    <?php
                                                    $alt_text = get_sub_field('gallery_section_repeater_image');

                                                    if (!empty($alt_text)) : ?>
                    <img aria-label="<?php echo esc_attr($alt_text['title']); ?>"
                        src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['title']); ?>" />
                    <?php endif; ?>


                </div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
            <div class="Projects-section-nav">
                <?php if (have_rows('gallery_section_repeater')) : ?>
                <?php while (have_rows('gallery_section_repeater')) : the_row(); ?>
                <div class="Projects-section-right-description">

                    <?php
                                                    $alt_text = get_sub_field('gallery_section_repeater_image');

                                                    if (!empty($alt_text)) : ?>
                    <img aria-label="<?php echo esc_attr($alt_text['title']); ?>"
                        src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['title']); ?>" />
                    <?php endif; ?>

                </div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php }
if ($fea == "Hide") { ?>
<?php } ?>



<?php $fea = get_field("faq_option_button");
if ($fea == "Show") { ?>

<section>
    <div class="container">
        <div class="faq ul-list-img row">
            <div class="col-md-12">
                <?php $cn2 = get_field("faq_title", "option");
                    if (!empty($cn2)) { ?>
                <h2><?php echo $cn2; ?> </h2>
                <?php } ?>

                <?php $cn2 = get_field("faq_content", "option");
                    if (!empty($cn2)) { ?>
                <?php echo $cn2; ?>
                <?php } ?>

                <div class="accordionExample" id="accordion">
                    <?php if (have_rows('faq_repeater', "option")) : ?>
                    <?php $cn = 0;
                            while (have_rows('faq_repeater', "option")) : the_row(); ?>
                    <div class="card">
                        <div class="card-header p-0" id="heading<?php echo $cn; ?>">
                            <h4 class="mb-0">
                                <ul class="ul-list-img">
                                    <button class="btn btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse<?php echo $cn; ?>"
                                        aria-expanded="false" aria-controls="collapse<?php echo $cn; ?>" title="">
                                        <li><?php the_sub_field('question', "option"); ?></li>
                                    </button>
                                </ul>
                            </h4>
                        </div>
                        <div id="collapse<?php echo $cn ?>" class="collapse" aria-labelledby="heading<?php echo $cn; ?>"
                            data-parent="#accordion">
                            <div class="card-body faq-content">
                                <?php the_sub_field('answer', "option"); ?>
                            </div>
                        </div>
                    </div>
                    <?php $cn++;
                            endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php }
if ($fea == "Hide") { ?>
<?php } ?>



<?php $fea = get_field("footer_bottom_option_button");
if ($fea == "Show") { ?>

<div class="footer-top-section" style="background-image: url('<?php the_field("footer_bottom_background_image");?>');">
    <img src="<?php the_field("footer_bottom_background_image");?>" alt="" style="width: 100%; visibility: hidden;" />
    <div class="footer-top-description">
        <div class="container">
            <div class="row footer-top-content">
                <diV class="col-md-6 footer-top-desc">
                    <h2><?php the_field("footer_bottom_title");?></h2>
                    <?php the_field("footer_bottom_content");?>
                    <?php $link = get_field('footer_bottom_button');
                    if ($link) :
                    $link_url = $link['url'];
                    $link_title = $link['title'];
                    $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>
                    <div class="home-button">
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <?php echo esc_html($link_title); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </diV>
            </div>
        </div>
    </div>
</div>

<?php }
if ($fea == "Hide") { ?>
<?php } ?>