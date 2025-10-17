<?php
require_once __DIR__ . '/../../bootstrap_env.php';
// site/api/payments/streetpay/get_sale.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

try {
  if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
  }

  $saleId = $_GET['id'] ?? '';
  if (!$saleId) {
    http_response_code(400);
    echo json_encode(['error' => 'id is required']);
    exit;
  }

  $config = require __DIR__ . '/config.php';
  $configured = ($config['enabled'] ?? false) && !empty($config['base_url']) && !empty($config['api_key']);

  if (!$configured) {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $sales = $_SESSION['streetpay_sales'] ?? [];
    $sale = $sales[$saleId] ?? null;
    if (!$sale) {
      echo json_encode(['success' => true, 'sandbox' => true, 'status' => 'not_found']);
      exit;
    }
    // Simular pagamento após 12s
    if ($sale['status'] !== 'paid' && (time() - ($sale['created_at'] ?? time())) >= 12) {
      $sale['status'] = 'paid';
      $_SESSION['streetpay_sales'][$saleId] = $sale;
    }
    echo json_encode(['success' => true, 'sandbox' => true, 'status' => $sale['status']]);
    exit;
  }

  require_once __DIR__ . '/StreetPayClient.php';
  $client = new StreetPayClient($config);
  $resp = $client->getSale($saleId);
  // Normalizar status conforme resposta real
  $status = $resp['status'] ?? $resp['payment']['status'] ?? 'unknown';
  echo json_encode(['success' => true, 'sandbox' => false, 'status' => $status, 'raw' => $resp]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
