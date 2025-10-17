<?php
class StreetPayClient {
  private string $baseUrl;
  private string $apiKey;
  private string $publicKey;
  private ?string $merchantId;
  private ?string $tenantId;
  private ?string $companyId;
  private string $authHeader;
  private string $authScheme;
  private string $transactionsPath;
  private string $transactionByIdPath;
  private bool $debug = false;

  public function __construct(array $config){
    $this->baseUrl = rtrim($config['base_url'] ?? '', '/');
    $this->apiKey = $config['api_key'] ?? '';
    $this->publicKey = $config['public_key'] ?? '';
    $this->merchantId = $config['merchant_id'] ?? null;
    $this->tenantId = $config['tenant_id'] ?? null;
    $this->companyId = $config['company_id'] ?? null;
    $this->authHeader = $config['auth_header'] ?? 'Authorization';
    $this->authScheme = $config['auth_scheme'] ?? 'Basic';
    $this->transactionsPath = $config['transactions_path'] ?? '/v1/transactions';
    $this->transactionByIdPath = $config['transaction_by_id_path'] ?? '/v1/transactions/%s';
    $this->debug = (bool)($config['debug'] ?? false);
  }

  private function request(string $method, string $path, array $body = null){
    if (!$this->baseUrl || !$this->apiKey || !$this->publicKey) {
      throw new Exception('StreetPay not configured');
    }
    $url = $this->baseUrl . $path;
    $ch = curl_init($url);
    
    // Autenticação Basic: base64(publicKey:secretKey)
    $credentials = $this->publicKey . ':' . $this->apiKey;
    $authValue = base64_encode($credentials);
    if ($this->authScheme !== '') { $authValue = $this->authScheme . ' ' . $authValue; }
    $headers = [
      'Content-Type: application/json',
      'Accept: application/json',
      $this->authHeader . ': ' . $authValue,
    ];
    if ($this->merchantId) $headers[] = 'X-Merchant-Id: ' . $this->merchantId;
    if ($this->tenantId) $headers[] = 'X-Tenant-Id: ' . $this->tenantId;
    if ($this->companyId) $headers[] = 'X-Company-Id: ' . $this->companyId;

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_HEADER, true);

    if ($body !== null) {
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    // Debug: log request
    $logDir = __DIR__ . '/logs';
    if ($this->debug && !is_dir($logDir)) @mkdir($logDir, 0777, true);
    $logPath = $logDir . '/streetpay_http.log';
    $maskedHeaders = [];
    if ($this->debug){
      foreach ($headers as $h){
        if (stripos($h, $this->authHeader . ':') === 0){
          $parts = explode(':', $h, 2);
          $val = trim($parts[1] ?? '');
          $masked = strlen($val) > 10 ? substr($val, 0, 3) . '***' . substr($val, -4) : '***';
          $maskedHeaders[] = $this->authHeader . ': ' . $masked;
        } else {
          $maskedHeaders[] = $h;
        }
      }
      $reqLog = [
        'ts' => date('c'),
        'request' => [
          'method' => strtoupper($method),
          'url' => $url,
          'headers' => $maskedHeaders,
          'body' => $body,
        ],
      ];
      @file_put_contents($logPath, json_encode($reqLog, JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND);
    }

    $resp = curl_exec($ch);
    if ($resp === false) {
      $err = curl_error($ch);
      curl_close($ch);
      throw new Exception('HTTP error: ' . $err);
    }
    $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);

    $rawHeaders = substr($resp, 0, $headerSize);
    $body = substr($resp, $headerSize);

    $data = json_decode($body, true);
    if ($status >= 400) {
      $snippet = is_string($body) ? substr($body, 0, 500) : '';
      // Try to extract Allow header (useful on 405)
      $allow = null;
      foreach (explode("\r\n", $rawHeaders) as $h){
        if (stripos($h, 'Allow:') === 0){ $allow = trim(substr($h, 6)); break; }
      }
      $extra = $allow ? (" | Allow: " . $allow) : '';
      if ($this->debug){
        $resLog = [
          'ts' => date('c'),
          'response' => [
            'status' => $status,
            'allow' => $allow,
            'headers' => substr($rawHeaders, 0, 800),
            'bodySnippet' => substr($body, 0, 800),
          ],
        ];
        @file_put_contents($logPath, json_encode($resLog, JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND);
      }
      throw new Exception('StreetPay API error (' . $status . '): ' . $snippet . $extra);
    }
    if ($this->debug){
      $okLog = [
        'ts' => date('c'),
        'response' => [
          'status' => $status,
          'headers' => substr($rawHeaders, 0, 800),
          'bodySnippet' => substr($body, 0, 800),
        ],
      ];
      @file_put_contents($logPath, json_encode($okLog, JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND);
    }
    return $data ?? [];
  }

  // Ajuste o path conforme a documentação oficial
  public function createSalePix(array $payload){
    $paths = array_unique([
      $this->transactionsPath,
      '/transactions',
      '/sales',
    ]);
    $last = null;
    foreach ($paths as $p){
      try { return $this->request('POST', $p, $payload); }
      catch (Exception $e){
        $msg = $e->getMessage();
        if (strpos($msg, '(404)') !== false || strpos($msg, '(405)') !== false) {
          $last = $e; // try next path
          continue;
        }
        throw $e; // other errors bubble up
      }
    }
    if ($last) throw $last;
    throw new Exception('StreetPay: no valid endpoint for create transaction');
  }

  public function getSale(string $saleId){
    $candidates = array_unique([
      sprintf($this->transactionByIdPath, urlencode($saleId)),
      '/transactions/' . urlencode($saleId),
      '/sales/' . urlencode($saleId),
    ]);
    $last = null;
    foreach ($candidates as $p){
      try { return $this->request('GET', $p); }
      catch (Exception $e){
        $msg = $e->getMessage();
        if (strpos($msg, '(404)') !== false || strpos($msg, '(405)') !== false) {
          $last = $e; continue;
        }
        throw $e;
      }
    }
    if ($last) throw $last;
    throw new Exception('StreetPay: no valid endpoint for get transaction');
  }
}
