<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/restaurant.css' ) ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<main class="wrap">
    <p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Sazón Perú home</a></p>
    <?php if ( is_404() ) : ?>
        <h1>Page not found</h1>
    <?php else : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
