<?php
/*
Template Name: Sazón Gallery
*/
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Explore Sazón Perú’s Peruvian menu, find our hours, and visit us at 89 S Broadway in Lawrence, Massachusetts.">
  <meta name="theme-color" content="#391821">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&amp;display=swap">
  <link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/restaurant.css' ) ); ?>">
<?php wp_head(); ?>
</head>
<body>
<?php wp_body_open(); ?>
  <a class="skip" href="#main">Skip to content</a>
  <div class="contact-bar">
    <div class="wrap contact-inner">
      <a href="https://www.google.com/maps/dir/?api=1&amp;destination=89+S+Broadway+Lawrence+MA+01843">89 S Broadway, Lawrence, MA</a>
      <a href="tel:+19786081871">(978) 608-1871</a>
    </div>
  </div>
  <header class="masthead" id="top">
    <div class="wrap header-inner">
      <a class="wordmark" href="<?php echo esc_url( sazon_page_url( 'index' ) ); ?>">Sazón <em>Perú</em></a>
      <nav aria-label="Main navigation">
        <a href="<?php echo esc_url( sazon_page_url( 'index' ) . '#menu' ); ?>">Menu</a>
        <a href="<?php echo esc_url( sazon_page_url( 'index' ) . '#story' ); ?>">Our Story</a>
        <a href="<?php echo esc_url( sazon_page_url( 'index' ) . '#visit' ); ?>">Visit Us</a>
      </nav>
      <a class="button button-dark header-call" href="tel:+19786081871">Call to Order</a>
    </div>
  </header>
  <main id="main">
    <section class="hero menu-hero">
      <div class="wrap">
        <p class="eyebrow">Sazón Perú · Lawrence, MA</p>
        <h1>Photo gallery</h1>
      </div>
    </section>
    <div class="wrap section">
      <div class="dish-grid">
        <button class="gallery-tile" type="button" data-lightbox-caption="Peruvian seafood platter">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/peruvian-platter.webp' ) ); ?>" alt="Peruvian seafood platter" loading="lazy">
        </button>
        <button class="gallery-tile" type="button" data-lightbox-caption="Lomo saltado with rice and fries">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/lomo-saltado.webp' ) ); ?>" alt="Lomo saltado with rice and fries" loading="lazy">
        </button>
        <button class="gallery-tile" type="button" data-lightbox-caption="Ceviche and fried seafood">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/peruvian-spread.webp' ) ); ?>" alt="Ceviche and fried seafood" loading="lazy">
        </button>
        <button class="gallery-tile" type="button" data-lightbox-caption="Seafood in a golden broth">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/seafood-dish.webp' ) ); ?>" alt="Seafood in a golden broth" loading="lazy">
        </button>
        <button class="gallery-tile" type="button" data-lightbox-caption="Sazón Perú on South Broadway">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/storefront.webp' ) ); ?>" alt="Sazón Perú on South Broadway" loading="lazy">
        </button>
      </div>
    </div>
    <dialog id="gallery-dialog" aria-label="Enlarged photo">
      <form method="dialog"><button class="button button-dark">Close</button></form>
      <figure><img alt=""><figcaption></figcaption></figure>
    </dialog>
  </main>
  <footer class="footer">
    <div class="wrap footer-inner">
      <a class="wordmark" href="#top">Sazón <em>Perú</em></a>
      <p>Peruvian cooking in Lawrence, Massachusetts</p>
      <a href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">Menu</a>
    </div>
  </footer>
  <script defer src="<?php echo esc_url( get_theme_file_uri( 'assets/gallery.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
