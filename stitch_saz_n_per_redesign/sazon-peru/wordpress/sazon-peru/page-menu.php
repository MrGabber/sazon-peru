<?php
/*
Template Name: Sazón Menu
*/
?>
<!doctype html>
<html lang="en">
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
        <a href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>" aria-current="page">Menu</a>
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
        <h1 data-i18n-en="The menu" data-i18n-es="El menú">The menu</h1>
        <p data-i18n-en="Explore our Peruvian house favorites." data-i18n-es="Descubre los platos peruanos favoritos de la casa.">Explore our Peruvian house favorites.</p>
      </div>
    </section>
    <div class="wrap section menu-content">
      <div class="menu-toolbar">
        <label for="menu-search" data-i18n-en="Find a dish" data-i18n-es="Busca un plato">Find a dish</label>
        <div class="search-row">
          <input type="search" id="menu-search" placeholder="Ceviche, lomo, chaufa…">
          <button type="button" id="lang-toggle" class="button button-dark" aria-pressed="false"><span id="lang-label">EN / ES</span></button>
        </div>
        <div class="menu-filters" aria-label="Filter by category">
          <button type="button" data-cat="all" aria-pressed="true" data-i18n-en="All dishes" data-i18n-es="Todos los platos">All dishes</button>
          <?php foreach ( sazon_categories() as $category => $label ) : ?>
            <button type="button" data-cat="<?php echo esc_attr( $category ); ?>"><?php echo esc_html( $label ); ?></button>
          <?php endforeach; ?>
        </div>
      </div>
      <p id="menu-empty" role="status" hidden data-i18n-en="No dishes found. Try another search or category." data-i18n-es="No se encontraron platos. Prueba otra búsqueda o categoría.">No dishes found. Try another search or category.</p>
      <?php $menu = sazon_menu(); ?>
      <?php foreach ( sazon_categories() as $category => $label ) : ?>
        <section class="menu-section" data-category="<?php echo esc_attr( $category ); ?>">
          <h2><?php echo esc_html( $label ); ?></h2>
          <div class="menu-grid">
            <?php foreach ( $menu[$category] as $dish ) : ?>
              <article class="menu-item">
                <h3><?php echo esc_html( $dish['name'] ); ?></h3>
                <?php if ( $dish['en'] !== '' ) : ?>
                  <p lang="en"<?php if ( $dish['es'] !== '' ) : ?> class="menu-translation"<?php endif; ?>><?php echo esc_html( $dish['en'] ); ?></p>
                <?php endif; ?>
                <?php if ( $dish['es'] !== '' ) : ?>
                  <p lang="es"<?php if ( $dish['en'] !== '' ) : ?> class="menu-translation"<?php endif; ?>><?php echo esc_html( $dish['es'] ); ?></p>
                <?php endif; ?>
                <?php if ( $dish['price'] !== '' ) : ?>
                  <p><?php echo esc_html( $dish['price'] ); ?></p>
                <?php endif; ?>
              </article>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endforeach; ?>
      <aside class="hours-card menu-callout">
        <div>
          <h3 data-i18n-en="Ask about today’s selection" data-i18n-es="Pregunta por la selección de hoy">Ask about today’s selection</h3>
          <p data-i18n-en="Call for current prices, specials, and takeout orders." data-i18n-es="Llama para consultar precios, especiales y pedidos para llevar.">Call for current prices, specials, and takeout orders.</p>
        </div>
        <a class="button button-dark" href="tel:+19786081871">(978) 608-1871</a>
      </aside>
    </div>
  </main>
  <footer class="footer">
    <div class="wrap footer-inner">
      <a class="wordmark" href="#top">Sazón <em>Perú</em></a>
      <p>Peruvian cooking in Lawrence, Massachusetts</p>
      <a href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">Menu</a>
    </div>
  </footer>
    <script defer src="<?php echo esc_url( get_theme_file_uri( 'assets/site.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
