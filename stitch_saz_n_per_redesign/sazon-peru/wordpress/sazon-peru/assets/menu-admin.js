const form = document.querySelector('#sazon-menu-form');
const template = document.querySelector('#sazon-dish-fields');
const categories = form.querySelectorAll('[data-menu-category]');

for (const category of categories) {
  const dishes = category.querySelector('[data-dishes]');
  const add = category.querySelector('[data-add]');

  add.addEventListener('click', () => {
    dishes.append(template.content.cloneNode(true));
    dishes.lastElementChild.querySelector('[data-field="name"]').focus();
  });

  dishes.addEventListener('click', event => {
    const button = event.target.closest('button');
    if (!button) return;
    const dish = button.closest('[data-dish]');

    if (button.hasAttribute('data-remove')) {
      const next = dish.nextElementSibling || dish.previousElementSibling;
      dish.remove();
      (next?.querySelector('[data-remove]') || add).focus();
    } else if (button.hasAttribute('data-move-up') && dish.previousElementSibling) {
      dish.previousElementSibling.before(dish);
      button.focus();
    } else if (button.hasAttribute('data-move-down') && dish.nextElementSibling) {
      dish.nextElementSibling.after(dish);
      button.focus();
    }
  });
}

form.addEventListener('submit', () => {
  const menu = {};
  for (const category of categories) {
    menu[category.dataset.menuCategory] = Array.from(category.querySelectorAll('[data-dish]'), dish =>
      Object.fromEntries(Array.from(dish.querySelectorAll('[data-field]'), field => [field.dataset.field, field.value]))
    );
  }
  form.elements.menu_data.value = JSON.stringify(menu);
});

form.hidden = false;
