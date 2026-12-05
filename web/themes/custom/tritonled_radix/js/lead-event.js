/**
 * @file
 * Skickar Lead till Meta-pixeln och generate_lead till GTM efter ett skickat
 * formulär. Körs bara om pixeln/GTM redan laddats efter samtycke i Klaro.
 */
(function (drupalSettings) {
  'use strict';

  var lead = drupalSettings.tritonledLead;
  if (!lead || !lead.form) {
    return;
  }

  var sentPixel = false;
  var sentGtm = false;
  var tries = 0;

  function send() {
    if (!sentPixel && typeof window.fbq === 'function') {
      window.fbq('track', 'Lead', {content_name: lead.form},
        lead.eventId ? {eventID: lead.eventId} : {});
      sentPixel = true;
    }
    if (!sentGtm && window.google_tag_manager) {
      window.dataLayer.push({event: 'generate_lead', form_id: lead.form});
      sentGtm = true;
    }
    // Klaro startar tjänsterna asynkront; vänta upp till 5 s.
    if ((!sentPixel || !sentGtm) && ++tries < 25) {
      window.setTimeout(send, 200);
    }
  }

  send();
})(drupalSettings);
