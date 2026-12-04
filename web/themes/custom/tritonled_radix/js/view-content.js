/**
 * @file
 * Skickar ViewContent till Meta-pixeln på produktsidor. Körs bara om pixeln
 * redan laddats efter samtycke i Klaro.
 */
(function (drupalSettings) {
  'use strict';

  var data = drupalSettings.tritonledViewContent;
  if (!data) {
    return;
  }

  var tries = 0;

  function send() {
    if (typeof window.fbq === 'function') {
      window.fbq('track', 'ViewContent', data);
      return;
    }
    // Klaro startar pixeln asynkront; vänta upp till 5 s.
    if (++tries < 25) {
      window.setTimeout(send, 200);
    }
  }

  send();
})(drupalSettings);
