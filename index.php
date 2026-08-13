<?php
get_header();
?>

<section style="padding: 4rem 0; background: white;">
    <div class="container">
        <h1 class="section-title"><?php single_post_title(); ?></h1>
        
        <div style="max-width: 800px; margin: 3rem auto;">
            <?php
            if (have_posts()) {
                while (have_posts()) {
                    the_post();
                    the_content();
                }
            }
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
