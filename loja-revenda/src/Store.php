<?php

namespace OrangeLoja;

/**
 * Núcleo da loja: produtos, pedidos, carteira e cumprimento via API do painel.
 */
class Store
{
    // ---------- Catálogo ----------

    public static function products(bool $onlyActive = true): array
    {
        $sql = 'SELECT * FROM loja_products' . ($onlyActive ? ' WHERE active = 1' : '') . ' ORDER BY sort, id';
        return Db::all($sql);
    }

    public static function product(int $id): ?array
    {
        return Db::one('SELECT * FROM loja_products WHERE id = ?', [$id]);
    }

    public static function saveProduct(array $data, ?int $id = null): int
    {
        $fields = [
            'name', 'description', 'type', 'price', 'panel_credits', 'duration_months',
            'max_connections', 'bouquet_ids', 'server_id', 'trial_days', 'extra_payload', 'active', 'sort',
        ];
        $values = [];
        foreach ($fields as $f) {
            $values[$f] = $data[$f] ?? null;
        }
        $values['price'] = round((float) $values['price'], 2);
        $values['active'] = (int) (!empty($values['active']));

        if ($id === null) {
            $cols = implode(', ', array_keys($values));
            $ph = implode(', ', array_fill(0, count($values), '?'));
            Db::run("INSERT INTO loja_products ({$cols}) VALUES ({$ph})", array_values($values));
            return Db::lastId();
        }
        $set = implode(', ', array_map(fn($f) => "`{$f}` = ?", array_keys($values)));
        $params = array_values($values);
        $params[] = $id;
        Db::run("UPDATE loja_products SET {$set} WHERE id = ?", $params);
        return $id;
    }

    // ---------- Carteira ----------

    public static function walletCredit(int $resellerId, float $amount, string $description, ?int $adminId = null): void
    {
        $pdo = Db::get();
        $pdo->beginTransaction();
        try {
            Db::run(
                'UPDATE loja_resellers SET balance = balance + ? WHERE id = ?',
                [round($amount, 2), $resellerId]
            );
            Db::run(
                'INSERT INTO loja_wallet_tx (reseller_id, amount, type, description, admin_id) VALUES (?, ?, ?, ?, ?)',
                [$resellerId, round($amount, 2), 'credit', $description, $adminId]
            );
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function walletDebit(int $resellerId, float $amount, string $description): bool
    {
        $pdo = Db::get();
        $pdo->beginTransaction();
        try {
            // FOR UPDATE é exclusivo do MySQL; no SQLite o BEGIN IMMEDIATE já serializa
            $forUpdate = Db::driver() === 'mysql' ? ' FOR UPDATE' : '';
            $row = Db::one("SELECT balance FROM loja_resellers WHERE id = ?{$forUpdate}", [$resellerId]);
            if ($row === null || (float) $row['balance'] < $amount) {
                $pdo->rollBack();
                return false;
            }
            Db::run('UPDATE loja_resellers SET balance = balance - ? WHERE id = ?', [$amount, $resellerId]);
            Db::run(
                'INSERT INTO loja_wallet_tx (reseller_id, amount, type, description) VALUES (?, ?, ?, ?)',
                [$resellerId, -$amount, 'purchase', $description]
            );
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function walletHistory(int $resellerId, int $limit = 50): array
    {
        return Db::all(
            'SELECT * FROM loja_wallet_tx WHERE reseller_id = ? ORDER BY id DESC LIMIT ' . (int) $limit,
            [$resellerId]
        );
    }

    // ---------- Pedidos ----------

    public static function createOrder(int $resellerId, int $productId, string $username = ''): array
    {
        $product = self::product($productId);
        if ($product === null || !(int) $product['active']) {
            return [false, 'Produto indisponível.'];
        }
        $price = (float) $product['price'];
        $autoFulfill = loja_setting('auto_fulfill', '1') === '1';

        $status = $autoFulfill ? 'paid' : 'pending_payment';
        $username = trim($username);
        $password = self::randomPassword();

        Db::run(
            'INSERT INTO loja_orders (reseller_id, product_id, status, amount, username, password) VALUES (?, ?, ?, ?, ?, ?)',
            [$resellerId, $productId, $status, $price, $username, $password]
        );
        $orderId = Db::lastId();

        if ($status === 'paid') {
            self::chargeAndFulfill($orderId);
        }
        return [true, $orderId];
    }

    /**
     * Confirma o pagamento de um pedido pendente (admin), debita e cumpre.
     */
    public static function confirmPayment(int $orderId, ?int $adminId = null): array
    {
        $order = Db::one('SELECT * FROM loja_orders WHERE id = ?', [$orderId]);
        if ($order === null) {
            return [false, 'Pedido não encontrado.'];
        }
        if ($order['status'] !== 'pending_payment') {
            return [false, 'Este pedido não está aguardando pagamento.'];
        }
        Db::run("UPDATE loja_orders SET status = 'paid' WHERE id = ?", [$orderId]);
        return self::chargeAndFulfill($orderId, $adminId);
    }

    private static function chargeAndFulfill(int $orderId, ?int $adminId = null): array
    {
        $order = Db::one('SELECT * FROM loja_orders WHERE id = ?', [$orderId]);
        $product = self::product((int) $order['product_id']);
        if ($order === null || $product === null) {
            return [false, 'Pedido/produto inexistente.'];
        }

        $price = (float) $order['amount'];
        if ($price > 0 && !self::walletDebit((int) $order['reseller_id'], $price, 'Pedido #' . $orderId . ' — ' . $product['name'])) {
            Db::run("UPDATE loja_orders SET status = 'pending_payment', error_message = 'Saldo insuficiente' WHERE id = ?", [$orderId]);
            return [false, 'Saldo insuficiente na carteira do revendedor.'];
        }

        $res = panel_api()->fulfill($product, $order);
        $resultJson = json_encode($res['result'], JSON_UNESCAPED_UNICODE);

        if ($res['ok']) {
            Db::run(
                "UPDATE loja_orders SET status = 'fulfilled', panel_line_id = ?, panel_result = ?, fulfilled_at = ?, username = ?, password = ? WHERE id = ?",
                [$res['line_id'], $resultJson, date('Y-m-d H:i:s'), $res['username'], $res['password'], $orderId]
            );
            return [true, 'Pedido #' . $orderId . ' cumprido com sucesso no painel.'];
        }

        Db::run(
            "UPDATE loja_orders SET status = 'failed', panel_result = ?, error_message = ? WHERE id = ?",
            [$resultJson, 'Falha na API do painel', $orderId]
        );
        if ($price > 0) {
            // devolve o valor debitado
            self::walletCredit((int) $order['reseller_id'], $price, 'Estorno do pedido #' . $orderId . ' (falha)', $adminId);
        }
        return [false, 'O painel recusou a criação — o valor foi estornado à carteira.'];
    }

    public static function order(int $id): ?array
    {
        return Db::one(
            'SELECT o.*, p.name AS product_name, p.type AS product_type, r.name AS reseller_name
             FROM loja_orders o
             JOIN loja_products p ON p.id = o.product_id
             JOIN loja_resellers r ON r.id = o.reseller_id
             WHERE o.id = ?',
            [$id]
        );
    }

    public static function orders(?int $resellerId = null, int $limit = 100): array
    {
        if ($resellerId !== null) {
            return Db::all(
                'SELECT o.*, p.name AS product_name FROM loja_orders o
                 JOIN loja_products p ON p.id = o.product_id
                 WHERE o.reseller_id = ? ORDER BY o.id DESC LIMIT ' . (int) $limit,
                [$resellerId]
            );
        }
        return Db::all(
            'SELECT o.*, p.name AS product_name, r.name AS reseller_name FROM loja_orders o
             JOIN loja_products p ON p.id = o.product_id
             JOIN loja_resellers r ON r.id = o.reseller_id
             ORDER BY o.id DESC LIMIT ' . (int) $limit
        );
    }

    private static function randomPassword(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $out = '';
        $max = strlen($alphabet) - 1;
        for ($i = 0; $i < 10; $i++) {
            $out .= $alphabet[random_int(0, $max)];
        }
        return $out;
    }
}
