<!-- footer -->
<?php wp_footer(); ?>


<?php get_template_part("testimonial-section");?>


<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 footer-left-section">
                <a class="footer-navbar-brand" href="<?php echo get_home_url(); ?>">
                    <img src="<?php the_field("footer_logo", "options"); ?>" alt="" />
                </a>
                
                <div class="socia-site-icons row">
                    <?php $Case = get_field('social_media_repeater', "options");
                    if (is_array($Case)) {
                        foreach ($Case as $Case_list) {
                    ?>
                            <div class="social-icon-app">
                                <a target="_blank" href="<?php echo $Case_list['social_media_repeater_url']; ?>"> 
                                    <?php echo $Case_list['social_media_repeater_text']; ?>
                                </a>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
                <div class="footer-copyright-content">
                    <?php the_field("copyright_content", "option"); ?>
                </div>
            </div>
            <div class="col-xl-5 col-md-4 footer-right-section">
                <h2><?php the_field("quick_link_title", "options");?></h2>
                <div class="row footer-menu">
                    <div class="col-xl-5 footer-left-menu">
                        <?php
                            $defaults = array(
                                'menu' => 'footer menu',
                                'menu_class' => 'nav navbar-nav'
                            );
                            wp_nav_menu($defaults);
                        ?>
                    </div>
                    <div class="col-xl-7 footer-right-menu">
                        <?php
                            $defaults = array(
                                'menu' => 'footer menu 1',
                                'menu_class' => 'nav navbar-nav'
                            );
                            wp_nav_menu($defaults);
                        ?>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-4 footer-contact-section">
               <h2><?php the_field("contact_title", "options");?></h2>
               <?php the_field("contact_content", "option"); ?>
            </div>

        </div>
    </div>

<script>

document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('.submenu-toggle');

    toggles.forEach(toggle => {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();

            const currentSubmenu = this.parentElement.querySelector('.sub-menu');
            const allSubmenus = document.querySelectorAll('.sub-menu');

            // Close all other submenus
            allSubmenus.forEach(submenu => {
                if (submenu !== currentSubmenu) {
                    submenu.classList.remove('show');
                    submenu.previousElementSibling
                        ?.querySelector('.submenu-toggle i')
                        .classList.replace('bi-chevron-up', 'bi-chevron-down');
                }
            });

            // Toggle current submenu
            if (currentSubmenu) {
                const isVisible = currentSubmenu.classList.contains('show');
                currentSubmenu.classList.toggle('show', !isVisible);
                this.querySelector('i').classList.toggle('bi-chevron-down', isVisible);
                this.querySelector('i').classList.toggle('bi-chevron-up', !isVisible);
            }
        });
    });
});

</script>

</footer>
</body>

</html>