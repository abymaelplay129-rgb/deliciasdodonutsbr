<?php
require_once __DIR__ . '/../../bootstrap_env.php';
// site/api/payments/streetpay/create_sale.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

try {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
  }

  $raw = file_get_contents('php://input');
  $body = json_decode($raw, true) ?: [];
  $items = $body['items'] ?? [];
  $customer = $body['customer'] ?? [];

  if (!is_array($items) || count($items) === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Items are required']);
    exit;
  }

  // Calculate total
  $total = 0.0;
  foreach ($items as $it) {
    $p = isset($it['price']) ? (float)$it['price'] : 0.0;
    $q = isset($it['qty']) ? (int)$it['qty'] : 1;
    $total += ($p * $q);
  }

  // Load config & client
  $config = require __DIR__ . '/config.php';
  require_once __DIR__ . '/StreetPayClient.php';

  // Build payload aligned to example
  $host = isset($_SERVER['HTTP_HOST']) ? ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : '';
  $externalRef = 'pedido-' . date('YmdHis') . '-' . substr(sha1(mt_rand()),0,6);
  $clientIp = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;

  $payload = [
    'paymentMethod' => 'pix',
    'amount' => (int)round($total * 100), // cents
    'currency' => 'BRL',
    'postbackUrl' => $host . '/site/api/payments/streetpay/postback.php',
    'externalRef' => $externalRef,
    'ip' => $clientIp,
    'metadata' => json_encode(['cartCount' => count($items)]),
    'items' => array_map(function($it){
      return [
        'title' => $it['name'] ?? 'Item',
        'unitPrice' => (int)round(((float)($it['price'] ?? 0))*100),
        'quantity' => (int)($it['qty'] ?? 1),
        'tangible' => true,
      ];
    }, $items),
    'customer' => [
      'name' => $customer['name'] ?? 'Cliente',
      'email' => $customer['email'] ?? null,
      'phone' => $customer['phone'] ?? null,
      'document' => [
        'type' => 'cpf',
        'number' => preg_replace('/\D+/', '', (string)($customer['document'] ?? '')),
      ],
    ],
  ];

  // Sandbox if not configured
  $configured = ($config['enabled'] ?? false) && !empty($config['base_url']) && !empty($config['api_key']);

  if (!$configured) {
    // Simulação para desenvolvimento
    if (session_status() === PHP_SESSION_NONE) session_start();
    $saleId = 'test_' . time();
    $_SESSION['streetpay_sales'][$saleId] = [ 'created_at' => time(), 'status' => 'pending', 'amount' => $payload['amount'] ];

    echo json_encode([
      'success' => true,
      'sandbox' => true,
      'sale_id' => $saleId,
      'amount' => $payload['amount'],
      'copy_paste' => '00020126580014BR.GOV.BCB.PIX0136pix@exemplo.com.br52040000530398654041.005802BR5925Casa do Donuts6009Sao Paulo62070503***6304ABCD',
      'qr_code_base64' => null,
      'expires_at' => time() + 900,
    ]);
    exit;
  }

  $client = new StreetPayClient($config);
  $resp = $client->createSalePix($payload);

  // Normalize response (supports wrapper under data)
  $data = isset($resp['data']) && is_array($resp['data']) ? $resp['data'] : $resp;
  $saleId = $data['id'] ?? $resp['id'] ?? null;
  $amountResp = $data['amount'] ?? $resp['amount'] ?? $payload['amount'];
  $pix = $data['pix'] ?? $resp['pix'] ?? [];
  // Some APIs return the EMV payload as qrcode text
  $qrcode = $pix['qrcode'] ?? $data['qrcode'] ?? $resp['qrcode'] ?? null;
  $copyPaste = $qrcode; // use qrcode as copia e cola string
  $qrBase64 = $pix['qr_code_base64'] ?? null;
  $expires = $data['expirationDate'] ?? $resp['expires_at'] ?? null;

  echo json_encode([
    'success' => true,
    'sandbox' => false,
    'sale_id' => $saleId,
    'amount' => (int)$amountResp,
    'copy_paste' => $copyPaste,
    'qr_code_base64' => $qrBase64,
    'expires_at' => $expires,
    'raw' => $resp,
  ]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
