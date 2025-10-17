<?php
return [
  'enabled' => getenv('STREETPAY_ENABLED') === 'true',
  'base_url' => getenv('STREETPAY_BASE_URL') ?: '',
  'api_key' => getenv('STREETPAY_API_KEY') ?: '',
  'public_key' => getenv('STREETPAY_PUBLIC_KEY') ?: '',
  'merchant_id' => getenv('STREETPAY_MERCHANT_ID') ?: '',
  'webhook_secret' => getenv('STREETPAY_WEBHOOK_SECRET') ?: '',
  // opcionais
  'tenant_id' => getenv('STREETPAY_TENANT_ID') ?: '',
  'company_id' => getenv('STREETPAY_COMPANY_ID') ?: '',
  'auth_header' => getenv('STREETPAY_AUTH_HEADER') ?: 'Authorization',
  'auth_scheme' => getenv('STREETPAY_AUTH_SCHEME') !== false ? getenv('STREETPAY_AUTH_SCHEME') : 'Basic',
  'transactions_path' => getenv('STREETPAY_TRANSACTIONS_PATH') ?: '/v1/transactions',
  'transaction_by_id_path' => getenv('STREETPAY_TRANSACTION_BY_ID_PATH') ?: '/v1/transactions/%s',
  'debug' => getenv('STREETPAY_DEBUG') === 'true',
];
