const dialog = document.querySelector('#gallery-dialog');
const fullImage = dialog.querySelector('img');
const caption = dialog.querySelector('figcaption');

document.querySelectorAll('[data-lightbox-caption]').forEach(button => {
  button.addEventListener('click', () => {
    const image = button.querySelector('img');
    fullImage.src = image.currentSrc || image.src;
    fullImage.alt = image.alt;
    caption.textContent = button.dataset.lightboxCaption;
    dialog.showModal();
  });
});
