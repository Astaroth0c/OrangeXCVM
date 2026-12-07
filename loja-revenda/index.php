<?php

/**
 * OrangeLoja — Loja de Revenda secundária do OrangeXCVM.
 *
 * Front controller único: todas as rotas passam por ?r=<rota>.
 * Página estática e responsiva, 100% em português do Brasil.
 */

declare(strict_types=1);

// config.php (com senhas reais) é local e não vai para o git; se não existir,
// usa o exemplo para que a loja suba pedindo configuração.
if (is_file(__DIR__ . '/config.php')) {
    $GLOBALS['lojaConfig'] = require __DIR__ . '/config.php';
} else {
    $GLOBALS['lojaConfig'] = require __DIR__ . '/config.sample.php';
}

require_once __DIR__ . '/src/Db.php';
require_once __DIR__ . '/src/Auth.php';
require_once __DIR__ . '/src/PanelApi.php';
require_once __DIR__ . '/src/Store.php';
require_once __DIR__ . '/src/helpers.php';

use OrangeLoja\Auth;
use OrangeLoja\Db;
use OrangeLoja\Store;

Auth::boot();
$config = $GLOBALS['lojaConfig'];
$base = rtrim((string) $config['base_url'], '/');
$route = (string) ($_GET['r'] ?? 'home');
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

function view(string $name, array $vars = []): void
{
    // contexto de sessão disponível para todas as views (layout usa)
    $vars += ['reseller' => Auth::reseller(), 'admin' => Auth::admin()];
    extract($vars, EXTR_SKIP);
    require_once __DIR__ . '/views/_layout.php'; // loja_header()/loja_footer()
    require __DIR__ . '/views/' . $name . '.php';
    exit;
}

// ---------- Rotas públicas ----------

if ($route === 'home') {
    $reseller = Auth::reseller();
    view('home', [
        'title' => 'Catálogo',
        'products' => Store::products(true),
        'reseller' => $reseller,
        'storeName' => loja_setting('store_name', 'OrangeLoja'),
    ]);
}

if ($route === 'login' && !$isPost) {
    view('login', ['title' => 'Entrar', 'mode' => 'reseller']);
}

if ($route === 'login' && $isPost) {
    csrf_check();
    $ok = Auth::loginReseller(trim((string) $_POST['email']), (string) $_POST['password']);
    if ($ok) {
        redirect('?r=painel');
    }
    flash_set('error', 'E-mail ou senha incorretos (ou conta aguardando aprovação).');
    redirect('?r=login');
}

if ($route === 'cadastro' && !$isPost) {
    view('register', ['title' => 'Criar conta de revendedor']);
}

if ($route === 'cadastro' && $isPost) {
    csrf_check();
    $password = (string) $_POST['password'];
    if (strlen($password) < 8) {
        flash_set('error', 'A senha precisa ter pelo menos 8 caracteres.');
        redirect('?r=cadastro');
    }
    [$ok, $message] = Auth::registerReseller(
        trim((string) $_POST['name']),
        trim((string) $_POST['email']),
        $password,
        trim((string) ($_POST['phone'] ?? ''))
    );
    flash_set($ok ? 'success' : 'error', $message);
    redirect($ok ? '?r=login' : '?r=cadastro');
}

if ($route === 'sair') {
    Auth::logoutReseller();
    Auth::logoutAdmin();
    redirect('?r=home');
}

// ---------- Área do revendedor ----------

$reseller = Auth::reseller();

$needsReseller = [
    'painel', 'comprar', 'pedidos', 'carteira',
];
if (in_array($route, $needsReseller, true) && $reseller === null) {
    flash_set('error', 'Faça login como revendedor para acessar esta área.');
    redirect('?r=login');
}

if ($route === 'painel') {
    $orders = Store::orders((int) $reseller['id'], 20);
    view('reseller_dashboard', [
        'title' => 'Meu painel',
        'reseller' => $reseller,
        'orders' => $orders,
    ]);
}

if ($route === 'comprar' && !$isPost) {
    $product = Store::product((int) ($_GET['produto'] ?? 0));
    if ($product === null || !(int) $product['active']) {
        redirect('?r=home');
    }
    view('buy', ['title' => 'Comprar — ' . $product['name'], 'product' => $product, 'reseller' => $reseller]);
}

if ($route === 'comprar' && $isPost) {
    csrf_check();
    $username = trim((string) ($_POST['username'] ?? ''));
    if ($username !== '' && !preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
        flash_set('error', 'Usuário inválido: use 3-30 caracteres de letras, números, ponto, hífen ou underline.');
        redirect('?r=home');
    }
    [$ok, $result] = Store::createOrder((int) $reseller['id'], (int) $_POST['product_id'], $username);
    if (!$ok) {
        flash_set('error', (string) $result);
        redirect('?r=home');
    }
    redirect('?r=pedido&id=' . (int) $result);
}

if ($route === 'pedido') {
    $order = Store::order((int) ($_GET['id'] ?? 0));
    if ($order === null || (int) $order['reseller_id'] !== (int) $reseller['id']) {
        redirect('?r=painel');
    }
    view('order', ['title' => 'Pedido #' . $order['id'], 'order' => $order, 'reseller' => $reseller]);
}

if ($route === 'pedidos') {
    view('orders', ['title' => 'Meus pedidos', 'orders' => Store::orders((int) $reseller['id']), 'reseller' => $reseller]);
}

if ($route === 'carteira') {
    view('wallet', [
        'title' => 'Minha carteira',
        'reseller' => $reseller,
        'history' => Store::walletHistory((int) $reseller['id']),
        'pixKey' => loja_setting('pix_key'),
        'pixName' => loja_setting('pix_name'),
    ]);
}

// ---------- Área do admin da loja ----------

$admin = Auth::admin();

$needsAdmin = ['admin', 'admin_produtos', 'admin_salvar_produto', 'admin_revendedores', 'admin_pedidos', 'admin_confirmar', 'admin_creditar', 'admin_config'];
if (in_array($route, $needsAdmin, true) && $admin === null) {
    flash_set('error', 'Área restrita ao administrador da loja.');
    redirect('?r=admin_login');
}

if ($route === 'admin_login' && !$isPost) {
    view('admin_login', ['title' => 'Admin da loja — entrar']);
}

if ($route === 'admin_login' && $isPost) {
    csrf_check();
    if (Auth::loginAdmin(trim((string) $_POST['email']), (string) $_POST['password'])) {
        redirect('?r=admin');
    }
    flash_set('error', 'Credenciais inválidas.');
    redirect('?r=admin_login');
}

if ($route === 'admin') {
    $api = panel_api();
    $ping = $api->isConfigured() ? $api->ping() : null;
    view('admin_dashboard', [
        'title' => 'Admin da loja',
        'admin' => $admin,
        'stats' => [
            'resellers' => Db::one('SELECT COUNT(*) c FROM loja_resellers')['c'] ?? 0,
            'orders' => Db::one('SELECT COUNT(*) c FROM loja_orders')['c'] ?? 0,
            'revenue' => Db::one("SELECT COALESCE(SUM(amount),0) s FROM loja_orders WHERE status = 'fulfilled'")['s'] ?? 0,
        ],
        'panelPing' => $ping,
    ]);
}

if ($route === 'admin_produtos') {
    view('admin_products', ['title' => 'Produtos', 'admin' => $admin, 'products' => Store::products(false)]);
}

if ($route === 'admin_salvar_produto' && $isPost) {
    csrf_check();
    $id = (int) ($_POST['id'] ?? 0) ?: null;
    Store::saveProduct($_POST, $id);
    flash_set('success', 'Produto salvo.');
    redirect('?r=admin_produtos');
}

if ($route === 'admin_revendedores') {
    view('admin_resellers', [
        'title' => 'Revendedores',
        'admin' => $admin,
        'resellers' => Db::all('SELECT * FROM loja_resellers ORDER BY id DESC'),
    ]);
}

if ($route === 'admin_creditar' && $isPost) {
    csrf_check();
    $resellerId = (int) $_POST['reseller_id'];
    $amount = round((float) str_replace(',', '.', (string) $_POST['amount']), 2);
    if ($amount <= 0) {
        flash_set('error', 'Valor inválido.');
        redirect('?r=admin_revendedores');
    }
    Store::walletCredit($resellerId, $amount, 'Crédito manual do administrador', (int) $admin['id']);
    flash_set('success', 'Carteira creditada em ' . money($amount) . '.');
    redirect('?r=admin_revendedores');
}

if ($route === 'admin_status_revendedor' && $isPost) {
    csrf_check();
    Db::run('UPDATE loja_resellers SET status = ? WHERE id = ?', [(string) $_POST['status'], (int) $_POST['reseller_id']]);
    flash_set('success', 'Situação atualizada.');
    redirect('?r=admin_revendedores');
}

if ($route === 'admin_pedidos') {
    view('admin_orders', ['title' => 'Pedidos', 'admin' => $admin, 'orders' => Store::orders(null)]);
}

if ($route === 'admin_confirmar' && $isPost) {
    csrf_check();
    [$ok, $message] = Store::confirmPayment((int) $_POST['order_id'], (int) $admin['id']);
    flash_set($ok ? 'success' : 'error', $message);
    redirect('?r=admin_pedidos');
}

if ($route === 'admin_config' && !$isPost) {
    view('admin_settings', [
        'title' => 'Configurações da loja',
        'admin' => $admin,
        'settings' => [
            'panel_url' => loja_setting('panel_url'),
            'pix_key' => loja_setting('pix_key'),
            'pix_name' => loja_setting('pix_name'),
            'store_name' => loja_setting('store_name', 'OrangeLoja'),
            'auto_fulfill' => loja_setting('auto_fulfill', '1'),
            'require_approval' => loja_setting('require_approval', '0'),
        ],
    ]);
}

if ($route === 'admin_config' && $isPost) {
    csrf_check();
    foreach (['panel_url', 'pix_key', 'pix_name', 'store_name'] as $k) {
        loja_set_setting($k, trim((string) ($_POST[$k] ?? '')));
    }
    loja_set_setting('auto_fulfill', !empty($_POST['auto_fulfill']) ? '1' : '0');
    loja_set_setting('require_approval', !empty($_POST['require_approval']) ? '1' : '0');
    if (trim((string) ($_POST['panel_api_key'] ?? '')) !== '') {
        loja_set_setting('panel_api_key', trim((string) $_POST['panel_api_key']));
    }
    flash_set('success', 'Configurações salvas.');
    redirect('?r=admin_config');
}

http_response_code(404);
view('404', ['title' => 'Página não encontrada']);
