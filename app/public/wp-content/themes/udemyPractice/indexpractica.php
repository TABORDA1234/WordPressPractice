<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<!--dejar que se inserten meta datos -->
    <?php wp_head(); ?>
</head>
<body <?php body_class('example'); ?>>
<!--insertan datos al principio-->
    <?php body_class_open(); ?>
    <p>Hello</p>
    <!--dejar que se inserten scripts -->
    <?php wp_footer(); ?>
</body>
</html>