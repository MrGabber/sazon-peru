<?php
/*
Template Name: Sazón Story
*/
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>



<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&amp;family=DM+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>


<link href="<?php echo esc_url( get_theme_file_uri( 'assets/design.css' ) ); ?>" rel="stylesheet"/><link href="<?php echo esc_url( get_theme_file_uri( 'assets/site.css' ) ); ?>" rel="stylesheet"/><script defer="" src="<?php echo esc_url( get_theme_file_uri( 'assets/site.js' ) ); ?>"></script><meta content="Meet the family kitchen behind Sazón Perú." name="description"/><?php wp_head(); ?>
</head>
<body class="bg-surface text-on-surface font-body flex flex-col" data-page="story">
<?php wp_body_open(); ?>
<div aria-hidden="true" class="w-full h-1.5 bg-primary"></div>
<!-- Shared Desktop Header -->
<header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-8 h-20 flex items-center justify-between gap-6">
<a class="flex items-center gap-3 rounded-sm" href="<?php echo esc_url( sazon_page_url( 'index' ) ); ?>">
<svg aria-hidden="true" class="w-9 h-9 text-primary shrink-0" fill="none" viewbox="0 0 36 36">
<rect height="32" rx="4" stroke="currentColor" stroke-width="1.5" width="32" x="2" y="2"></rect>
<path d="M18 7L26 18L18 29L10 18L18 7Z" stroke="#BC6545" stroke-width="1.5"></path>
<circle cx="18" cy="18" fill="currentColor" r="3"></circle>
</svg>
<div class="flex flex-col">
<span class="font-headline text-headline-sm text-on-surface leading-none">Sazón Perú</span>
<span class="font-body text-label-sm uppercase text-terracotta-deep">Est. 2018 • Lawrence, MA</span>
</div>
</a>
<nav aria-label="Primary navigation" class="hidden lg:flex items-center gap-8">
<a class="font-body text-label-lg text-on-surface-muted hover:text-on-surface" data-i18n-en="Home" data-i18n-es="Inicio" href="<?php echo esc_url( sazon_page_url( 'index' ) ); ?>">Home</a>
<a class="font-body text-label-lg text-on-surface-muted hover:text-on-surface" data-i18n-en="Menu" data-i18n-es="Menú" href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">Menu</a>
<a aria-current="page" class="font-body text-label-lg text-primary border-b-2 border-primary pb-1" data-i18n-en="Our Story" data-i18n-es="Nuestra historia" href="<?php echo esc_url( sazon_page_url( 'story' ) ); ?>">Our Story</a>
<a class="font-body text-label-lg text-on-surface-muted hover:text-on-surface" data-i18n-en="Gallery" data-i18n-es="Galería" href="<?php echo esc_url( sazon_page_url( 'gallery' ) ); ?>">Gallery</a>
<a class="font-body text-label-lg text-on-surface-muted hover:text-on-surface" data-i18n-en="Visit Us" data-i18n-es="Visítanos" href="<?php echo esc_url( sazon_page_url( 'visit' ) ); ?>">Visit Us</a>
</nav>
<div class="flex items-center gap-3 shrink-0">
<button aria-label="Show Spanish dish descriptions and selected headings" aria-pressed="false" class="inline-flex items-center gap-1.5 rounded-full border border-outline bg-surface-container-low px-3.5 py-2 text-label-md font-body text-on-surface hover:bg-surface-container shrink-0" id="lang-toggle" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-primary" data-icon="translate"></span>
<span id="lang-label">EN / ES</span>
</button>
<a class="inline-flex items-center justify-center rounded bg-primary text-on-primary px-6 py-3 text-label-lg font-body hover:bg-on-primary-container shrink-0 desktop-order" href="tel:+19786081871">
<span data-i18n-en="Call to Order" data-i18n-es="Llamar para pedir">Call to Order</span>
</a>
<button aria-controls="site-navigation" aria-haspopup="dialog" aria-label="Open navigation menu" class="w-11 h-11 rounded border border-outline-variant bg-surface-container-low inline-flex items-center justify-center text-on-surface" id="m-menu-open" type="button">
<span aria-hidden="true" class="material-symbols-outlined" data-icon="menu"></span>
</button></div>
</div>
</header><dialog aria-label="Site navigation" class="p-6 bg-surface-dark text-on-surface-dark" id="site-navigation">
<div class="flex items-center justify-between border-b border-on-surface-dark/20 pb-4">
<span class="font-headline text-headline-md text-on-surface-dark">Sazón Perú</span>
<button aria-label="Close navigation menu" class="w-11 h-11 rounded-full bg-surface text-on-surface inline-flex items-center justify-center" id="m-menu-close" type="button">
<span aria-hidden="true" class="material-symbols-outlined" data-icon="close"></span>
</button>
</div>
<nav class="flex flex-col gap-5 py-6">
<a class="font-headline text-headline-lg-mobile" href="<?php echo esc_url( sazon_page_url( 'index' ) ); ?>">Home</a>
<a class="font-headline text-headline-lg-mobile" href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">Digital Menu</a>
<a aria-current="page" class="font-headline text-headline-lg-mobile text-muted-gold" href="<?php echo esc_url( sazon_page_url( 'story' ) ); ?>">Our Story</a>
<a class="font-headline text-headline-lg-mobile" href="<?php echo esc_url( sazon_page_url( 'gallery' ) ); ?>">Photo Gallery</a>
<a class="font-headline text-headline-lg-mobile" href="<?php echo esc_url( sazon_page_url( 'visit' ) ); ?>">Visit Us</a>
</nav>
<div class="border-t border-on-surface-dark/20 pt-4 flex flex-col gap-2 text-body-sm text-on-surface-dark-muted">
<span>89 S Broadway, Lawrence, MA 01843</span>
<a class="text-on-surface-dark font-semibold tabular-nums" href="tel:+19786081871">(978) 608-1871</a>
</div>
</dialog>
<main class="flex-1" id="top">
<!-- Story Hero -->
<section class="max-w-7xl mx-auto px-8 py-20 grid grid-cols-12 gap-12 items-center">
<div class="col-span-12 lg:col-span-6 flex flex-col gap-5">
<span class="font-body text-label-md uppercase text-terracotta-deep">Established 2018 • Lawrence, MA</span>
<h1 class="font-headline text-display-xl text-on-surface text-balance">From Our Family to Your Table.</h1>
<p class="font-body text-body-lg text-on-surface-muted text-pretty max-w-prose">
          Sazón Perú was founded in 2018 with a straightforward promise: to bring authentic, homemade Peruvian cuisine and genuine family warmth to South Broadway in Lawrence.
        </p>
<p class="font-body text-body-md text-on-surface-muted text-pretty max-w-prose">
          We are a family-owned neighborhood restaurant—not a formal dining room—where over 50 traditional Peruvian dishes are cooked fresh each day so every guest feels at home.
        </p>
</div>
<div class="col-span-12 lg:col-span-6">
<img alt="Sazón Perú storefront" class="w-full aspect-[4/3] object-cover rounded border border-outline-variant" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/storefront.webp' ) ); ?>"/>
</div>
</section>
<!-- Three Pillars -->
<section class="bg-surface-container-low border-y border-outline-variant py-20">
<div class="max-w-7xl mx-auto px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
<div class="bg-surface rounded border border-outline-variant p-8 flex flex-col gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-headline-lg text-primary" data-icon="skillet"></span>
<h2 class="font-headline text-headline-sm text-on-surface">Homemade Tradition</h2>
<p class="font-body text-body-md text-on-surface-muted text-pretty">
            More than 50 classic Peruvian dishes—from bright coastal Ceviche to comforting Ají de Gallina and Lomo Saltado—prepared with care.
          </p>
</div>
<div class="bg-surface rounded border border-outline-variant p-8 flex flex-col gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-headline-lg text-primary" data-icon="family_restroom"></span>
<h2 class="font-headline text-headline-sm text-on-surface">Family Hospitality</h2>
<p class="font-body text-body-md text-on-surface-muted text-pretty">
            Family-owned and operated in Lawrence since 2018, welcoming neighbors, families, and visitors from across the Merrimack Valley.
          </p>
</div>
<div class="bg-surface rounded border border-outline-variant p-8 flex flex-col gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-headline-lg text-primary" data-icon="deck"></span>
<h2 class="font-headline text-headline-sm text-on-surface">Indoor &amp; Outdoor Dining</h2>
<p class="font-body text-body-md text-on-surface-muted text-pretty">
            Enjoy a relaxed meal inside our warm dining room or gather outside on our patio during warmer New England days.
          </p>
</div>
</div>
</section>
<!-- Cultural Roots -->
<section class="bg-surface-dark text-on-surface-dark py-20">
<div class="max-w-7xl mx-auto px-8 grid grid-cols-12 gap-12 items-center">
<div class="col-span-12 lg:col-span-6">
<img alt="Peruvian seafood dish" class="w-full aspect-[4/3] object-cover rounded border border-on-surface-dark/20" loading="lazy" src="<?php echo esc_url( get_theme_file_uri( 'assets/seafood-dish.webp' ) ); ?>"/>
</div>
<div class="col-span-12 lg:col-span-6 bg-surface-dark flex flex-col gap-5">
<span class="font-body text-label-md uppercase text-muted-gold">Culinary Heritage</span>
<h2 class="font-headline text-display-lg text-on-surface-dark text-balance">A Little Piece of Peru in Massachusetts.</h2>
<p class="font-body text-body-lg text-on-surface-dark-muted text-pretty max-w-prose">
            Peruvian cooking is built on bold ingredients—ají amarillo, fresh lime, cilantro, garlic, and slow-simmered sauces—balanced with patience and pride.
          </p>
<div class="pt-2 flex flex-wrap gap-4">
<a class="inline-flex items-center justify-center rounded bg-primary text-on-primary px-6 py-3 text-label-lg font-body hover:bg-on-primary-container" href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">Explore Our Menu</a>
<a class="inline-flex items-center justify-center rounded border border-on-surface-dark text-on-surface-dark px-6 py-3 text-label-lg font-body hover:bg-on-surface-dark/10" href="<?php echo esc_url( sazon_page_url( 'visit' ) ); ?>">Visit Us</a>
</div>
</div>
</div>
</section>
</main>
<!-- Shared Dark Charcoal Footer -->
<footer class="bg-surface-dark text-on-surface-dark border-t border-on-surface-dark/10">
<div class="max-w-7xl mx-auto px-8 py-16 grid grid-cols-12 gap-10">
<div class="col-span-12 md:col-span-4 flex flex-col gap-4">
<div class="flex items-center gap-3">
<svg aria-hidden="true" class="w-8 h-8 text-muted-gold shrink-0" fill="none" viewbox="0 0 36 36">
<rect height="32" rx="4" stroke="currentColor" stroke-width="1.5" width="32" x="2" y="2"></rect>
<path d="M18 7L26 18L18 29L10 18L18 7Z" stroke="#BC6545" stroke-width="1.5"></path>
<circle cx="18" cy="18" fill="currentColor" r="3"></circle>
</svg>
<span class="font-headline text-headline-sm text-on-surface-dark">Sazón Perú</span>
</div>
<p class="font-body text-body-md text-on-surface-dark-muted max-w-xs text-pretty">
          Authentic Peruvian cuisine. Made with tradition. Served with love.
        </p>
</div>
<div class="col-span-6 md:col-span-2 flex flex-col gap-3">
<h3 class="font-body text-label-md uppercase text-muted-gold">Explore</h3>
<ul class="flex flex-col gap-2 font-body text-body-sm text-on-surface-dark-muted">
<li><a class="hover:text-on-surface-dark" href="<?php echo esc_url( sazon_page_url( 'index' ) ); ?>">Home</a></li>
<li><a class="hover:text-on-surface-dark" href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">Menu</a></li>
<li><a class="hover:text-on-surface-dark" href="<?php echo esc_url( sazon_page_url( 'story' ) ); ?>">Our Story</a></li>
<li><a class="hover:text-on-surface-dark" href="<?php echo esc_url( sazon_page_url( 'gallery' ) ); ?>">Gallery</a></li>
<li><a class="hover:text-on-surface-dark" href="<?php echo esc_url( sazon_page_url( 'visit' ) ); ?>">Visit Us</a></li>
</ul>
</div>
<div class="col-span-6 md:col-span-3 flex flex-col gap-3">
<h3 class="font-body text-label-md uppercase text-muted-gold">Contact</h3>
<p class="font-body text-body-sm text-on-surface-dark-muted">89 S Broadway<br/>Lawrence, MA 01843</p>
<a class="font-body text-body-sm text-on-surface-dark hover:text-muted-gold tabular-nums" href="tel:+19786081871">(978) 608-1871</a>
</div>
<div class="col-span-12 md:col-span-3 flex flex-col gap-3">
<h3 class="font-body text-label-md uppercase text-muted-gold">Hours &amp; Social</h3>
<p class="font-body text-body-sm text-on-surface-dark-muted"><a href="<?php echo esc_url( home_url( '/' ) . '#visit' ); ?>">See restaurant hours</a>.</p>

</div>
</div>
<div class="border-t border-on-surface-dark/10">
<div class="max-w-7xl mx-auto px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-body-sm text-on-surface-dark-muted">
<span>© Sazón Perú — Family-Owned Since 2018</span>
<span>Lawrence, Massachusetts</span>
</div>
</div>
</footer>
<nav aria-label="Quick mobile actions" class="fixed bottom-0 inset-x-0 z-40 bg-surface border-t border-outline-variant px-4 py-2.5 grid grid-cols-3 gap-2 quick-actions">
<a class="flex flex-col items-center justify-center gap-0.5 rounded bg-primary text-on-primary py-2 text-label-md font-body" href="<?php echo esc_url( sazon_page_url( 'menu' ) ); ?>">
<span aria-hidden="true" class="material-symbols-outlined text-title-md" data-icon="restaurant_menu"></span>
<span>Menu</span>
</a>
<a class="flex flex-col items-center justify-center gap-0.5 rounded bg-surface-container-low border border-outline text-on-surface py-2 text-label-md font-body" href="https://maps.google.com/?q=89+S+Broadway+Lawrence+MA+01843" rel="noopener noreferrer" target="_blank">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-primary" data-icon="directions"></span>
<span>Directions</span>
</a>
<a class="flex flex-col items-center justify-center gap-0.5 rounded bg-surface-container-low border border-outline text-on-surface py-2 text-label-md font-body" href="tel:+19786081871">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-primary" data-icon="call"></span>
<span>Call</span>
</a>
</nav><?php wp_footer(); ?>
</body></html>
