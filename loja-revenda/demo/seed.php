<?php

/**
 * OrangeLoja — seed do modo demonstração (SQLite).
 *
 * Cria demo/demo.sqlite com produtos, um revendedor de exemplo e um admin:
 *   Revendedor: demo@loja.local  / senha: demo12345
 *   Admin:      admin@loja.local / senha: admin12345
 *
 * Uso: php demo/seed.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Rode pela linha de comando: php demo/seed.php');
}

$demoDir = __DIR__;
$GLOBALS['lojaConfig'] = [
    'db' => ['driver' => 'sqlite', 'path' => $demoDir . '/demo.sqlite'],
    'panel' => ['url' => 'http://127.0.0.1:8088', 'api_key' => 'token-teste'],
    'base_url' => 'http://127.0.0.1:8090',
    'session_name' => 'orangel_demo',
    'login_attempts_limit' => 10,
    'login_window_minutes' => 10,
];

require_once __DIR__ . '/../src/Db.php';

use OrangeLoja\Db;

// 1. esquema
Db::get()->exec(file_get_contents(__DIR__ . '/schema-sqlite.sql'));

// 2. limpa dados anteriores de demonstração
foreach (['loja_admins', 'loja_resellers', 'loja_products', 'loja_orders', 'loja_wallet_tx', 'loja_settings'] as $t) {
    Db::run("DELETE FROM `{$t}`");
}

// 3. admin + revendedor
Db::run('INSERT INTO loja_admins (name, email, password_hash) VALUES (?, ?, ?)', [
    'Administrador', 'admin@loja.local', password_hash('admin12345', PASSWORD_DEFAULT),
]);
Db::run('INSERT INTO loja_resellers (name, email, password_hash, phone, balance, status) VALUES (?, ?, ?, ?, ?, ?)', [
    'João Silva', 'demo@loja.local', password_hash('demo12345', PASSWORD_DEFAULT), '(11) 99999-0000', 150.00, 'active',
]);
Db::run('INSERT INTO loja_wallet_tx (reseller_id, amount, type, description, admin_id) VALUES (1, 150.00, ?, ?, 1)', [
    'credit', 'Crédito inicial de demonstração',
]);

// 4. produtos de exemplo
$products = [
    ['Linha IPTV Mensal', 'Acesso completo com todos os canais, filmes e séries por 30 dias.', 'line', 25.00, 1, 2, '1,2', 0],
    ['Linha IPTV Anual Premium', '12 meses com 3 conexões simultâneas e suporte prioritário.', 'line', 250.00, 12, 3, '1,2,3', 0],
    ['Teste 24 horas', 'Conheça o sistema com uma linha de teste gratuita por 1 dia.', 'trial_line', 0.00, 1, 1, '1', 1],
    ['Dispositivo MAG', 'Ativação de receptor MAG por endereço MAC — 12 meses.', 'mag', 40.00, 12, 1, '1,2', 0],
];
foreach ($products as $i => $p) {
    Db::run(
        'INSERT INTO loja_products (name, description, type, price, duration_months, max_connections, bouquet_ids, trial_days, active, sort) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?)',
        [$p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6], $p[7], ($i + 1) * 10]
    );
}

// 5. configurações da loja de demonstração
$settings = [
    'panel_url' => 'http://127.0.0.1:8088',
    'panel_api_key' => 'token-teste',
    'pix_key' => 'demo@orangexcvm.local',
    'pix_name' => 'OrangeLoja Demonstração',
    'store_name' => 'OrangeLoja',
    'auto_fulfill' => '1',
    'require_approval' => '0',
];
foreach ($settings as $k => $v) {
    Db::run('INSERT INTO loja_settings (k, v) VALUES (?, ?)', [$k, $v]);
}

echo "Demo criado em demo/demo.sqlite\n";
echo "  Revendedor: demo@loja.local  / demo12345 (saldo R\$ 150,00)\n";
echo "  Admin:      admin@loja.local / admin12345\n";
echo "  Painel fake (para cumprir pedidos): http://127.0.0.1:8088\n";
