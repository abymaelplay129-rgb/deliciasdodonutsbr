<?php
require_once __DIR__ . '/../../bootstrap_env.php';
header('Content-Type: application/json');

function mask_value($v){
  if ($v === null || $v === '') return '';
  $len = strlen($v);
  if ($len <= 6) return str_repeat('*', $len);
  return substr($v, 0, 2) . str_repeat('*', max(0, $len-6)) . substr($v, -4);
}

try {
  $config = require __DIR__ . '/config.php';
  $base = rtrim($config['base_url'] ?? '', '/');
  if (!$base) throw new Exception('Missing base_url');

  $authHeader = $config['auth_header'] ?? 'Authorization';
  $scheme = $config['auth_scheme'] ?? 'Bearer';
  $apiKey = $config['api_key'] ?? '';
  $merchantId = $config['merchant_id'] ?? '';
  $tenantId = $config['tenant_id'] ?? '';
  $companyId = $config['company_id'] ?? '';

  $candidates = array_unique([
    $config['transactions_path'] ?? '/v1/transactions',
    '/v1/transactions',
    '/transactions',
    '/sales',
  ]);

  $results = [];

  foreach ($candidates as $path){
    foreach (['HEAD','GET'] as $method){
      $url = $base . $path;
      $ch = curl_init($url);
      $headers = [
        'Accept: application/json',
      ];
      $authValue = $apiKey;
      if ($scheme !== '') { $authValue = $scheme . ' ' . $authValue; }
      $headers[] = $authHeader . ': ' . $authValue;
      if ($merchantId) { $headers[] = 'X-Merchant-Id: ' . $merchantId; }
      if ($tenantId) { $headers[] = 'X-Tenant-Id: ' . $tenantId; }
      if ($companyId) { $headers[] = 'X-Company-Id: ' . $companyId; }

      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_HEADER, true);
      if ($method === 'HEAD') curl_setopt($ch, CURLOPT_NOBODY, true);

      $resp = curl_exec($ch);
      if ($resp === false) {
        $err = curl_error($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        $results[] = [
          'path' => $path,
          'method' => $method,
          'status' => $status ?: 0,
          'error' => $err,
        ];
        continue;
      }
      $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
      $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
      curl_close($ch);

      $rawHeaders = substr($resp, 0, $headerSize);
      $body = substr($resp, $headerSize);
      $allow = null; $contentType = null; $wwwAuth = null;
      foreach (explode("\r\n", $rawHeaders) as $h){
        if (stripos($h, 'Allow:') === 0){ $allow = trim(substr($h, 6)); }
        if (stripos($h, 'Content-Type:') === 0){ $contentType = trim(substr($h, 13)); }
        if (stripos($h, 'WWW-Authenticate:') === 0){ $wwwAuth = trim(substr($h, 17)); }
      }

      $results[] = [
        'path' => $path,
        'method' => $method,
        'status' => $status,
        'allow' => $allow,
        'contentType' => $contentType,
        'wwwAuthenticate' => $wwwAuth,
        'bodySnippet' => substr($body, 0, 200),
      ];
    }
  }

  echo json_encode([
    'env' => [
      'enabled' => ($config['enabled'] ?? false),
      'base_url' => $base,
      'auth_header' => $authHeader,
      'auth_scheme' => $scheme,
      'api_key_masked' => mask_value($apiKey),
      'merchant_id_present' => (bool)$merchantId,
      'tenant_id_present' => (bool)$tenantId,
      'company_id_present' => (bool)$companyId,
      'transactions_path' => $config['transactions_path'] ?? '/v1/transactions',
      'transaction_by_id_path' => $config['transaction_by_id_path'] ?? '/v1/transactions/%s',
    ],
    'tests' => $results,
  ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
