<?php

/**
 * OrangeLoja — CLI de administração.
 *
 * Criar um admin da loja:
 *   php cli/admin.php criar "Seu Nome" seu@email.com "SenhaForte123"
 *
 * Listar admins:
 *   php cli/admin.php listar
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit('Este script roda apenas pela linha de comando.');
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../src/Db.php';

$cmd = $argv[1] ?? '';

if ($cmd === 'criar') {
    if (count($argv) < 5) {
        fwrite(STDERR, "Uso: php cli/admin.php criar \"Nome\" email@exemplo.com \"Senha\"\n");
        exit(1);
    }
    [, , $name, $email, $password] = $argv;
    if (strlen($password) < 8) {
        fwrite(STDERR, "Erro: a senha precisa ter pelo menos 8 caracteres.\n");
        exit(1);
    }
    if (OrangeLoja\Db::one('SELECT id FROM loja_admins WHERE email = ?', [$email])) {
        fwrite(STDERR, "Erro: já existe um admin com este e-mail.\n");
        exit(1);
    }
    OrangeLoja\Db::run(
        'INSERT INTO loja_admins (name, email, password_hash) VALUES (?, ?, ?)',
        [$name, $email, password_hash($password, PASSWORD_DEFAULT)]
    );
    echo "Admin criado com sucesso: {$email}\n";
    echo "Acesse a loja em ?r=admin_login para administrar.\n";
    exit(0);
}

if ($cmd === 'listar') {
    foreach (OrangeLoja\Db::all('SELECT id, name, email, created_at FROM loja_admins ORDER BY id') as $a) {
        printf("#%d %s <%s> criado em %s\n", (int) $a['id'], $a['name'], $a['email'], $a['created_at']);
    }
    exit(0);
}

fwrite(STDERR, "Comandos: criar | listar\n");
exit(1);
