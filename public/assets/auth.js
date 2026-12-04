(function () {
  var form = document.getElementById('registerForm');
  if (!form) return;

  var policy = document.getElementById('privacy_policy');
  var submit = document.getElementById('registerSubmit');
  if (!policy || !submit) return;

  function sync() {
    submit.disabled = !policy.checked;
  }

  policy.addEventListener('change', sync);
  sync();
})();