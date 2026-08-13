<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    
    <header>
        <div class="container">
            <div class="header-content">
                <a href="<?php echo home_url(); ?>" class="logo">
                    <?php bloginfo('name'); ?>
                </a>
                <nav>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'fallback_cb' => function() {
                            ?>
                            <ul>
                                <li><a href="<?php echo home_url(); ?>">Αρχική</a></li>
                                <li><a href="<?php echo home_url('/services'); ?>">Υπηρεσίες</a></li>
                                <li><a href="<?php echo home_url('/biography'); ?>">Βιογραφικό</a></li>
                                <li><a href="<?php echo home_url('/office'); ?>">Γραφείο</a></li>
                                <li><a href="<?php echo home_url('/contact'); ?>">Επικοινωνία</a></li>
                            </ul>
                            <?php
                        }
                    ));
                    ?>
                </nav>
            </div>
        </div>
    </header>
