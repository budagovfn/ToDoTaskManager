// Small enhancements only: every page also works without JavaScript.

// The status is saved as soon as another value is chosen
document.querySelectorAll('.status-form').forEach(form => {
  form.querySelector('button').hidden = true;
  form.querySelector('select').addEventListener('change', () => form.submit());
});

// Ask before deleting
document.querySelectorAll('[data-confirm]').forEach(button => {
  button.addEventListener('click', event => {
    if (!confirm(button.dataset.confirm)) event.preventDefault();
  });
});
