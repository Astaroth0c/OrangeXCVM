<?php

namespace OrangeLoja;

/**
 * Cliente da API admin do painel OrangeXCVM/XC_VM (/panel_api.php).
 *
 * Autenticação por `api_key` (token criado no painel: perfil -> Tokens de API).
 * Cada chamada faz POST/GET com query: api_key, action, ...parâmetros.
 */
class PanelApi
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct(string $baseUrl, string $apiKey)
    {
        $this->baseUrl = $baseUrl;
        $this->apiKey = $apiKey;
    }

    public function isConfigured(): bool
    {
        return $this->baseUrl !== '' && $this->apiKey !== '';
    }

    /**
     * Chama uma ação da API admin e devolve o array decodificado.
     *
     * @param string $action Ação da API (ex.: create_line, edit_line, user_info)
     * @param array<string, mixed> $params Parâmetros da ação
     * @return array<string, mixed>
     */
    public function call(string $action, array $params = []): array
    {
        if (!$this->isConfigured()) {
            return ['status' => 'STATUS_STORE_NOT_CONFIGURED', 'error' => 'Painel não configurado na loja.'];
        }

        $query = array_merge(['api_key' => $this->apiKey, 'action' => $action], $params);
        $url = $this->baseUrl . '/panel_api.php?' . http_build_query($query);

        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $raw = curl_exec($curl);
        $errno = curl_errno($curl);
        $httpCode = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        curl_close($curl);

        if ($errno !== 0) {
            return ['status' => 'STATUS_NETWORK_ERROR', 'error' => 'Falha de rede ao falar com o painel (cURL #' . $errno . ').'];
        }
        if ($httpCode !== 200) {
            return ['status' => 'STATUS_HTTP_' . $httpCode, 'error' => 'O painel respondeu HTTP ' . $httpCode . '.'];
        }
        $data = json_decode((string) $raw, true);
        if (!is_array($data)) {
            return ['status' => 'STATUS_BAD_RESPONSE', 'error' => 'Resposta inválida do painel.'];
        }
        return $data;
    }

    /**
     * Testa a conexão (ação user_info).
     */
    public function ping(): array
    {
        return $this->call('user_info');
    }

    /**
     * Cumpre um pedido na API do painel conforme o produto.
     *
     * @param array $product Linha de loja_products
     * @param array $order   Linha de loja_orders
     * @return array ['ok' => bool, 'result' => mixed, 'username' => ?, 'password' => ?, 'line_id' => ?]
     */
    public function fulfill(array $product, array $order): array
    {
        $username = $order['username'] ?: self::randomToken(8);
        $password = $order['password'] ?: self::randomToken(10);

        $expiry = time();
        if ((string) $product['type'] === 'trial_line') {
            $expiry += max(1, (int) $product['trial_days']) * 86400;
        } else {
            $expiry += max(1, (int) $product['duration_months']) * 30 * 86400;
        }

        $payload = [
            'username' => $username,
            'password' => $password,
            'max_connections' => max(1, (int) $product['max_connections']),
            'exp_date' => $expiry,
            'admin_enabled' => 1,
        ];

        if (!empty($product['bouquet_ids'])) {
            $bouquets = array_values(array_filter(array_map('intval', explode(',', (string) $product['bouquet_ids']))));
            if ($bouquets !== []) {
                $payload['bouquet'] = json_encode($bouquets);
            }
        }
        if (!empty($product['server_id'])) {
            $payload['server_id'] = (int) $product['server_id'];
        }

        // Payload extra configurável por produto (JSON no campo extra_payload)
        if (!empty($product['extra_payload'])) {
            $extra = json_decode((string) $product['extra_payload'], true);
            if (is_array($extra)) {
                $payload += $extra;
            }
        }

        switch ($product['type']) {
            case 'mag':
            case 'enigma':
                $action = $product['type'] === 'mag' ? 'create_mag' : 'create_enigma';
                $payload['mac'] = $order['username']; // para dispositivos, username guarda o MAC
                unset($payload['max_connections']);
                $result = $this->call($action, $payload);
                break;
            default: // line | trial_line
                $result = $this->call('create_line', $payload);
        }

        $ok = isset($result['status']) && str_starts_with((string) $result['status'], 'STATUS_SUCCESS');
        $lineId = $result['data']['id'] ?? ($result['data']['insert_id'] ?? null);

        return [
            'ok' => $ok,
            'result' => $result,
            'username' => $username,
            'password' => $password,
            'line_id' => $lineId !== null ? (int) $lineId : null,
        ];
    }

    private static function randomToken(int $length): string
    {
        $alphabet = 'abcdefghijkmnpqrstuvwxyz23456789';
        $out = '';
        $max = strlen($alphabet) - 1;
        for ($i = 0; $i < $length; $i++) {
            $out .= $alphabet[random_int(0, $max)];
        }
        return $out;
    }
}
