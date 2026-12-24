document.querySelectorAll('.status-form').forEach(form => {
  form.querySelector('button').hidden = true;
  form.querySelector('select').addEventListener('change', () => form.submit());
});

document.querySelectorAll('[data-confirm]').forEach(button => {
  button.addEventListener('click', event => {
    if (!confirm(button.dataset.confirm)) event.preventDefault();
  });
});
