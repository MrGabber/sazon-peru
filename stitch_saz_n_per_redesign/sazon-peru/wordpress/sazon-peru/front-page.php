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
        <a href="#menu">Menu</a>
        <a href="#story">Our Story</a>
        <a href="#visit">Visit Us</a>
      </nav>
      <a class="button button-dark header-call" href="tel:+19786081871">Call to Order</a>
    </div>
  </header>
  <main id="main">
    <section class="hero" aria-labelledby="hero-title">
      <div class="wrap hero-inner">
        <div class="hero-content">
          <p class="eyebrow">Peruvian restaurant · Lawrence, MA</p>
          <h1 id="hero-title">A little taste<br>of <em>Perú.</em></h1>
          <p>From lime-bright ceviche to sizzling lomo saltado, pull up a chair for the Peruvian dishes we grew up with.</p>
          <div class="actions">
            <a class="button button-gold" href="#menu">Explore the Menu</a>
            <a class="button button-outline" href="https://www.google.com/maps/dir/?api=1&amp;destination=89+S+Broadway+Lawrence+MA+01843">Get Directions</a>
          </div>
          <a class="hours-link" href="#visit">See restaurant hours</a>
        </div>
        <figure class="hero-photo">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/peruvian-platter.webp' ) ); ?>" alt="Peruvian platter with rice, seafood, sliced onions, and lime" fetchpriority="high">
        </figure>
      </div>
    </section>
    <section class="wrap section" id="menu" aria-labelledby="menu-title">
      <div class="section-heading">
        <div>
          <p class="eyebrow">From the kitchen</p>
          <h2 id="menu-title">House favorites</h2>
        </div>
        <a class="button button-dark" href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">Browse the Menu</a>
      </div>
      <div class="dish-grid">
        <article class="dish">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/lomo-saltado.webp' ) ); ?>" alt="Lomo saltado with rice and fries" loading="lazy">
          <div><h3>Lomo Saltado</h3><p>Wok-seared beef with onions and tomatoes, served with fries and steamed rice.</p></div>
        </article>
        <article class="dish">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/peruvian-spread.webp' ) ); ?>" alt="Ceviche with red onion alongside fried seafood and rice" loading="lazy">
          <div><h3>Ceviche Clásico</h3><p>Fish marinated in lime with red onion, cilantro, and Peruvian chile.</p></div>
        </article>
        <article class="dish">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/seafood-dish.webp' ) ); ?>" alt="Peruvian seafood in a golden broth" loading="lazy">
          <div><h3>Ceviches &amp; Mariscos</h3><p>Explore coastal favorites like leche de tigre and jalea, a crisp fried seafood platter.</p></div>
        </article>
      </div>
    </section>
    <section class="story" id="story" aria-labelledby="story-title">
      <div class="wrap section split">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/storefront.webp' ) ); ?>" alt="The lit storefront of Sazón Perú on South Broadway" loading="lazy">
        <div>
          <p class="eyebrow">Our story</p>
          <h2 id="story-title">A family kitchen on South Broadway.</h2>
          <p>Since 2018, our family has shared the food we love with our neighbors in Lawrence. Come by for a plate of your favorite criollo dish or settle in around the table with family and friends.</p>
          <a class="text-link" href="<?php echo esc_url( sazon_page_url( 'gallery' ) ); ?>">See the photo gallery</a>
        </div>
      </div>
    </section>
    <section class="wrap section visit" id="visit" aria-labelledby="visit-title">
      <div>
        <p class="eyebrow">Visit us</p>
        <h2 id="visit-title">See you in Lawrence.</h2>
        <address>89 S Broadway<br>Lawrence, MA 01843</address>
        <a class="text-link" href="tel:+19786081871">(978) 608-1871</a>
        <div class="actions"><a class="button button-dark" href="https://www.google.com/maps/dir/?api=1&amp;destination=89+S+Broadway+Lawrence+MA+01843">Get Directions</a></div>
      </div>
      <div class="hours-card">
        <h3>Restaurant hours</h3>
        <dl>
          <?php foreach ( sazon_hours() as $day => $value ) : ?>
            <div><dt><?php echo esc_html( $day ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
          <?php endforeach; ?>
        </dl>
        <a class="text-link" href="tel:+19786081871">Call to confirm hours</a>
      </div>
    </section>
  </main>
  <footer class="footer">
    <div class="wrap footer-inner">
      <a class="wordmark" href="#top">Sazón <em>Perú</em></a>
      <p>Peruvian cooking in Lawrence, Massachusetts</p>
      <a href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">Menu</a>
    </div>
  </footer>
<?php wp_footer(); ?>
</body>
</html>
