<?php
/* Template Name: homepage */

?>

<?php
get_header();
?>


<div id="page_home">
    <section id="hero">
        <img class="logo" src="<?php echo get_template_directory_uri(); ?>/assets/icons/print-bank-logo.svg" alt="The Print Bank Logo" aria-label="The Print Bank">
    </section>

    <?php
    $heading = get_field('atpb_heading');
    $text = get_field('atpb_text');


    if ($heading || $text) : ?>
        <section id="about-print-bank">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 offset-lg-1">
                        <?php if ($heading) : ?>
                            <h2><?php echo $heading; ?></h2>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-7">
                        <?php if ($text) :
                            echo $text; /* <p> tags returned in field */
                        endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section id="services">
        <div id="services-text" class="container-fluid">
            <div class="row">
                <span class="col-12 heading-2">Business Cards // Flyers // Posters // Postcards // Gift Tags // Stickers // Letterheads // Notebooks // Planners // Greeting Cards // Banners // Bookmarks // Signs // Compliment Slips // Vouchers // Menus // Roller Banners // Folders // Exhibition Stands</span>
            </div>
        </div>
        <div id="services-images" class="container-fluid">
            <div class="row">
                <div class="col-lg-4 img-col">
                    <div class="img-wrap">
                        <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/Image-1.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-4 img-col">
                    <div class="img-wrap">
                        <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/Image-2.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-4 img-col">
                    <div class="img-wrap">
                        <img class="img-fluid" src="<?php echo get_template_directory_uri(); ?>/assets/images/Image-3.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>