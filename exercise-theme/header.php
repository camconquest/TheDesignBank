<!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template V1</title>
    <meta name="description" content="">

    <?php wp_head(); ?>
</head>

<body <?php body_class() ?>>
    <header id="header">
        <div class="container-fluid">
            <div class="row">
                <nav class="col">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'header_nav'
                    ));
                    ?>
                </nav>
            </div>
        </div>
    </header>