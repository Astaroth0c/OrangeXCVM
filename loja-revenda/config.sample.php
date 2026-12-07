<?php

/**
 * OrangeLoja — configuração.
 * Copie este arquivo para config.php e preencha os dados do seu servidor.
 * O config.php não vai para o git (veja .htaccess / .gitignore).
 */

return [
    // Banco de dados MySQL/MariaDB (pode ser o mesmo servidor do painel, banco próprio)
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'orange_loja',
        'user' => 'orange_loja',
        'pass' => 'TROQUE_ESTA_SENHA',
        'charset' => 'utf8mb4',
    ],

    // Painel principal OrangeXCVM/XC_VM (API admin: /panel_api.php)
    // O token é criado no painel: Menu de perfil -> Tokens de API.
    // Conceda apenas as permissões de linha/dispositivo que a loja precisa.
    'panel' => [
        'url' => 'https://painel.exemplo.com',   // sem barra final
        'api_key' => '',                          // token de API do painel (opcional aqui; pode ficar em loja_settings)
    ],

    // URL pública da loja (para links e redirects)
    'base_url' => 'https://loja.exemplo.com',

    // Segurança da sessão
    'session_name' => 'orangel_loja',
    'login_attempts_limit' => 6,   // tentativas por janela
    'login_window_minutes' => 10,
];
