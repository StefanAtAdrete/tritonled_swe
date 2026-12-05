<?php

namespace Drupal\tritonled_meta_capi;

use Drupal\Core\Site\Settings;
use GuzzleHttp\ClientInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Skickar händelser till Meta Conversions API.
 */
class MetaCapiClient {

  public function __construct(
    protected ClientInterface $httpClient,
    protected LoggerInterface $logger,
    protected RequestStack $requestStack,
  ) {}

  /**
   * Har besökaren godkänt meta_pixel i Klaro?
   *
   * Klaro sparar valen som JSON i cookien "klaro", t.ex. {"meta_pixel":true}.
   */
  public function hasConsent(): bool {
    $raw = $this->requestStack->getCurrentRequest()?->cookies->get('klaro');
    if (!$raw) {
      return FALSE;
    }
    $consents = json_decode(rawurldecode($raw), TRUE);
    return is_array($consents) && ($consents['meta_pixel'] ?? FALSE) === TRUE;
  }

  /**
   * Skickar en Lead-händelse. Fel loggas men stoppar aldrig formuläret.
   *
   * @param string $event_id
   *   Samma ID som pixeln får, för deduplicering.
   * @param array $contact
   *   Nycklarna email, phone och name (oformaterade).
   * @param string $form_id
   *   Webbformulärets ID, skickas som content_name.
   * @param string $source_url
   *   Sidan där formuläret skickades.
   */
  public function sendLead(string $event_id, array $contact, string $form_id, string $source_url): void {
    $pixel_id = (string) Settings::get('tritonled_meta_pixel_id', '');
    $token = (string) Settings::get('tritonled_meta_capi_token', '');
    if (!preg_match('/^\d{6,20}$/', $pixel_id) || $token === '') {
      return;
    }
    $request = $this->requestStack->getCurrentRequest();

    $user_data = array_filter([
      'client_ip_address' => $request?->getClientIp(),
      'client_user_agent' => $request?->headers->get('User-Agent'),
      'fbp' => $request?->cookies->get('_fbp'),
      'fbc' => $request?->cookies->get('_fbc'),
      'em' => $this->hash($this->normalizeEmail($contact['email'] ?? '')),
      'ph' => $this->hash($this->normalizePhone($contact['phone'] ?? '')),
    ]);
    [$first, $last] = $this->splitName($contact['name'] ?? '');
    if ($first !== '') {
      $user_data['fn'] = $this->hash($first);
    }
    if ($last !== '') {
      $user_data['ln'] = $this->hash($last);
    }

    $payload = [
      'data' => [[
        'event_name' => 'Lead',
        'event_time' => time(),
        'event_id' => $event_id,
        'event_source_url' => $source_url,
        'action_source' => 'website',
        'user_data' => $user_data,
        'custom_data' => ['content_name' => $form_id],
      ]],
    ];
    $test_code = (string) Settings::get('tritonled_meta_capi_test_code', '');
    if ($test_code !== '') {
      $payload['test_event_code'] = $test_code;
    }

    $version = (string) Settings::get('tritonled_meta_capi_api_version', 'v23.0');
    try {
      $this->httpClient->request('POST', "https://graph.facebook.com/$version/$pixel_id/events", [
        'query' => ['access_token' => $token],
        'json' => $payload,
        'timeout' => 4,
      ]);
    }
    catch (\Throwable $e) {
      // Logga utan token: Guzzle-meddelanden kan innehålla hela URL:en.
      $this->logger->error('Lead kunde inte skickas till Conversions API (@form): @class', [
        '@form' => $form_id,
        '@class' => get_class($e),
      ]);
    }
  }

  protected function hash(string $value): ?string {
    return $value === '' ? NULL : hash('sha256', $value);
  }

  protected function normalizeEmail(string $email): string {
    return mb_strtolower(trim($email));
  }

  /**
   * Endast siffror med landskod; svenska nummer med inledande 0 får 46.
   */
  protected function normalizePhone(string $phone): string {
    $digits = preg_replace('/\D+/', '', $phone);
    if (str_starts_with($digits, '00')) {
      return substr($digits, 2);
    }
    if (str_starts_with($digits, '0')) {
      return '46' . substr($digits, 1);
    }
    return $digits;
  }

  /**
   * Delar "Förnamn Efternamn" i gemener; sista ordet räknas som efternamn.
   */
  protected function splitName(string $name): array {
    $parts = preg_split('/\s+/u', mb_strtolower(trim($name)), -1, PREG_SPLIT_NO_EMPTY);
    if (!$parts) {
      return ['', ''];
    }
    $first = array_shift($parts);
    return [$first, $parts ? end($parts) : ''];
  }

}
