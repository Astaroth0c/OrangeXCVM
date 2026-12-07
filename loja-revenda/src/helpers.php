<?php

/**
 * OrangeLoja — helpers de template, sessão e segurança.
 */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . rtrim((string) ($GLOBALS['lojaConfig']['base_url'] ?? ''), '/') . '/' . ltrim($path, '/'));
    exit;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['loja_flash'][] = ['type' => $type, 'message' => $message];
}

function flash_get(): array
{
    $items = $_SESSION['loja_flash'] ?? [];
    unset($_SESSION['loja_flash']);
    return $items;
}

function csrf_token(): string
{
    if (empty($_SESSION['loja_csrf'])) {
        $_SESSION['loja_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['loja_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $posted = $_POST['csrf'] ?? '';
    if (!is_string($posted) || $posted === '' || !hash_equals($_SESSION['loja_csrf'] ?? '', $posted)) {
        http_response_code(419);
        exit('Token de segurança inválido (CSRF). Recarregue a página e tente de novo.');
    }
}

function money(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function order_status(string $status): string
{
    return [
        'pending_payment' => 'Aguardando pagamento',
        'paid' => 'Pago — em processamento',
        'fulfilled' => 'Concluído',
        'failed' => 'Falhou (estornado)',
        'cancelled' => 'Cancelado',
    ][$status] ?? $status;
}

function loja_setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (\OrangeLoja\Db::all('SELECT k, v FROM loja_settings') as $row) {
            $cache[$row['k']] = (string) $row['v'];
        }
    }
    return $cache[$key] ?? $default;
}

function loja_set_setting(string $key, string $value): void
{
    \OrangeLoja\Db::run(
        'INSERT INTO loja_settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)',
        [$key, $value]
    );
}

/**
 * Cliente da API do painel com URL/token resolvidos do config ou do banco.
 */
function panel_api(): \OrangeLoja\PanelApi
{
    static $api = null;
    if ($api === null) {
        $url = loja_setting('panel_url', (string) ($GLOBALS['lojaConfig']['panel']['url'] ?? ''));
        $key = loja_setting('panel_api_key', (string) ($GLOBALS['lojaConfig']['panel']['api_key'] ?? ''));
        $api = new \OrangeLoja\PanelApi(rtrim($url, '/'), $key);
    }
    return $api;
}
