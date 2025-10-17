<?php
require_once __DIR__ . '/../../bootstrap_env.php';
// site/api/payments/streetpay/postback.php
// Recebe notificações da Street Payments sobre mudanças de status
header('Content-Type: application/json');

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true) ?: [];

// Verificação de assinatura (ajustar nome do header conforme docs oficiais)
$headers = function_exists('getallheaders') ? getallheaders() : [];
$signature = $headers['X-Signature'] ?? $headers['X-Webhook-Signature'] ?? null;
$config = require __DIR__ . '/config.php';
$secret = $config['webhook_secret'] ?? '';

$valid = true;
if ($secret && $signature) {
  $calc = hash_hmac('sha256', $raw, $secret);
  $valid = hash_equals($calc, $signature);
}

if (!$valid) {
  http_response_code(400);
  echo json_encode(['error' => 'invalid signature']);
  exit;
}

// Log simples (opcional)
$logDir = __DIR__ . '/logs';
if (!is_dir($logDir)) { @mkdir($logDir, 0777, true); }
@file_put_contents($logDir . '/postbacks.log', date('c') . ' ' . $raw . "\n", FILE_APPEND);

// Atualização de status em sandbox (sem banco)
if (session_status() === PHP_SESSION_NONE) session_start();
$saleId = $payload['id'] ?? $payload['sale_id'] ?? null;
$status = $payload['status'] ?? $payload['payment']['status'] ?? null;
if ($saleId && $status) {
  $_SESSION['streetpay_sales'][$saleId] = [
    'updated_at' => time(),
    'status' => $status,
  ];
}

echo json_encode(['received' => true]);
