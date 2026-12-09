// Demo only: prevent navigation and do not send or store personal information.
document.getElementById('contact-form').addEventListener('submit', function (event) {
  event.preventDefault();
  document.getElementById('contact-result').textContent = 'Demo submitted successfully. No message was sent.';
  this.reset();
});
