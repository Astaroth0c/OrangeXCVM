<?php

namespace OrangeLoja;

/**
 * Autenticação e sessão da loja (admins e revendedores).
 */
class Auth
{
    public static function boot(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $cfg = (array) $GLOBALS['lojaConfig'];
            session_name($cfg['session_name'] ?? 'orangel_loja');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => (($_SERVER['HTTPS'] ?? '') === 'on') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
            ]);
            session_start();
        }
    }

    // ---------- Revendedor ----------

    public static function reseller(): ?array
    {
        if (empty($_SESSION['loja_reseller_id'])) {
            return null;
        }
        $row = Db::one('SELECT * FROM loja_resellers WHERE id = ? AND status = ?', [
            (int) $_SESSION['loja_reseller_id'], 'active',
        ]);
        return $row ?: null;
    }

    public static function loginReseller(string $email, string $password): bool
    {
        return self::attempt('loja_resellers', $email, $password, function (array $row): bool {
            if ($row['status'] !== 'active') {
                return false;
            }
            $_SESSION['loja_reseller_id'] = (int) $row['id'];
            return true;
        });
    }

    public static function registerReseller(string $name, string $email, string $password, string $phone = ''): array
    {
        if (Db::one('SELECT id FROM loja_resellers WHERE email = ?', [$email])) {
            return [false, 'Este e-mail já está cadastrado.'];
        }
        $requireApproval = loja_setting('require_approval', '0') === '1';
        Db::run(
            'INSERT INTO loja_resellers (name, email, password_hash, phone, status) VALUES (?, ?, ?, ?, ?)',
            [$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $requireApproval ? 'pending' : 'active']
        );
        return [true, $requireApproval
            ? 'Cadastro recebido! Aguarde a aprovação do administrador.'
            : 'Conta criada com sucesso! Faça login para começar.'];
    }

    public static function logoutReseller(): void
    {
        unset($_SESSION['loja_reseller_id']);
    }

    // ---------- Admin da loja ----------

    public static function admin(): ?array
    {
        if (empty($_SESSION['loja_admin_id'])) {
            return null;
        }
        $row = Db::one('SELECT * FROM loja_admins WHERE id = ?', [(int) $_SESSION['loja_admin_id']]);
        return $row ?: null;
    }

    public static function loginAdmin(string $email, string $password): bool
    {
        return self::attempt('loja_admins', $email, $password, function (array $row): bool {
            $_SESSION['loja_admin_id'] = (int) $row['id'];
            return true;
        });
    }

    public static function logoutAdmin(): void
    {
        unset($_SESSION['loja_admin_id']);
    }

    // ---------- Comum ----------

    private static function attempt(string $table, string $email, string $password, callable $onSuccess): bool
    {
        $now = time();
        $window = (int) ($GLOBALS['lojaConfig']['login_window_minutes'] ?? 10) * 60;
        $_SESSION['loja_login_fails'] = $_SESSION['loja_login_fails'] ?? [];
        $_SESSION['loja_login_fails'] = array_values(array_filter(
            $_SESSION['loja_login_fails'],
            fn($ts) => ($now - $ts) < $window
        ));

        $limit = (int) ($GLOBALS['lojaConfig']['login_attempts_limit'] ?? 6);
        if (count($_SESSION['loja_login_fails']) >= $limit) {
            return false; // muitas tentativas: bloqueia silenciosamente por segurança
        }

        $row = Db::one("SELECT * FROM `{$table}` WHERE email = ? LIMIT 1", [$email]);
        $ok = $row && password_verify($password, $row['password_hash']);
        if (!$ok) {
            $_SESSION['loja_login_fails'][] = $now;
            // resposta com tempo constante aproximado
            password_verify($password, '$2y$10$abcdefghijklmnopqrstuv01234567890123456789012345678901');
            return false;
        }
        session_regenerate_id(true);
        return $onSuccess($row);
    }
}
