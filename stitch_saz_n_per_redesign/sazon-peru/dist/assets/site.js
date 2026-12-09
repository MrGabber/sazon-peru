const drawer = document.querySelector('#site-navigation');
document.querySelector('#m-menu-open')?.addEventListener('click', () => drawer.showModal());
document.querySelector('#m-menu-close')?.addEventListener('click', () => drawer.close());

const languageToggle = document.querySelector('#lang-toggle');
let spanish = false;
try {
  spanish = localStorage.getItem('sazon-language') === 'es';
} catch {
  // The language switch still works when browser storage is unavailable.
}

function renderLanguage() {
  if (!languageToggle) return;
  if (document.body.hasAttribute('data-page')) {
    document.documentElement.lang = 'en';
  } else {
    document.documentElement.lang = spanish ? 'es' : 'en';
  }
  languageToggle.setAttribute('aria-pressed', String(spanish));
  languageToggle.setAttribute('aria-label', spanish ? 'Show English text' : 'Show Spanish text');
  document.querySelector('#lang-label').textContent = spanish ? 'ES / EN' : 'EN / ES';
  document.querySelectorAll('[data-i18n-es]').forEach(element => {
    element.textContent = spanish ? element.dataset.i18nEs : element.dataset.i18nEn;
    element.lang = spanish ? 'es' : 'en';
  });
}

renderLanguage();
languageToggle?.addEventListener('click', () => {
  spanish = !spanish;
  renderLanguage();
  try {
    localStorage.setItem('sazon-language', spanish ? 'es' : 'en');
  } catch {
    // The current page still reflects the selection.
  }
  filterMenu();
});

const search = document.querySelector('#menu-search');
const menuTabs = [...document.querySelectorAll('[data-cat]')];
const menuSections = [...document.querySelectorAll('.menu-section')];
let category = 'all';

function searchable(text) {
  return text.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase();
}

function filterMenu() {
  if (!search) return;
  const query = searchable(search.value.trim());
  let found = false;
  menuSections.forEach(section => {
    const selected = category === 'all' || section.dataset.category === category;
    const dishes = [...section.querySelectorAll('.menu-item')];
    dishes.forEach(dish => {
      dish.hidden = !searchable(dish.textContent).includes(query);
    });
    const matches = dishes.some(dish => !dish.hidden);
    section.hidden = !selected || !matches;
    found ||= !section.hidden;
  });
  document.querySelector('#menu-empty').hidden = found;
}

function bindFilters(buttons, key, apply) {
  buttons.forEach(button => {
    button.setAttribute('aria-pressed', String(button.dataset[key] === 'all'));
    button.addEventListener('click', () => {
      buttons.forEach(option => option.setAttribute('aria-pressed', String(option === button)));
      apply(button.dataset[key]);
    });
  });
}

search?.addEventListener('input', filterMenu);
bindFilters(menuTabs, 'cat', selected => {
  category = selected;
  filterMenu();
});
filterMenu();

const galleryItems = [...document.querySelectorAll('.gal-item')];
bindFilters([...document.querySelectorAll('.gal-tab')], 'filter', selected => {
  galleryItems.forEach(item => {
    item.hidden = selected !== 'all' && item.dataset.group !== selected;
  });
});

const lightbox = document.querySelector('#lightbox');
if (lightbox) {
  const fullImage = lightbox.querySelector('img');
  const caption = lightbox.querySelector('figcaption');
  lightbox.querySelector('button').addEventListener('click', () => lightbox.close());
  lightbox.addEventListener('click', event => {
    if (event.target === lightbox) lightbox.close();
  });
  document.querySelectorAll('[data-lightbox-src]').forEach(button => {
    button.addEventListener('click', () => {
      const image = button.querySelector('img');
      fullImage.src = image.currentSrc || image.src;
      fullImage.alt = image.alt;
      caption.textContent = button.dataset.lightboxCaption;
      lightbox.showModal();
    });
  });
}

document.querySelectorAll('[data-optional-photo]').forEach(image => {
  const removeFailedImage = () => {
    const tile = image.closest('[data-lightbox-src]');
    if (tile) tile.remove();
    else image.remove();
  };
  image.addEventListener('error', removeFailedImage, { once: true });
  if (image.complete && !image.naturalWidth) removeFailedImage();
});

const mapToggle = document.querySelector('.map-toggle');
mapToggle?.addEventListener('click', () => {
  const map = document.getElementById(mapToggle.getAttribute('aria-controls'));
  if (!map.firstElementChild) {
    const frame = document.createElement('iframe');
    frame.title = 'Map to Sazón Perú';
    frame.src = map.dataset.mapUrl;
    map.append(frame);
  }
  map.hidden = !map.hidden;
  mapToggle.setAttribute('aria-expanded', String(!map.hidden));
  mapToggle.textContent = map.hidden ? 'Show map' : 'Hide map';
});
