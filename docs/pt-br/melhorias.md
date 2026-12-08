# Roadmap de Melhorias — OrangeXCVM

Prioridades: **P0** = fazer primeiro (impacto alto, esforço baixo) · **P1** = próximo ciclo · **P2** = estrutural/longo prazo.
Esforço estimado em dias de trabalho de um desenvolvedor (d).

---

## 1. Tradução e experiência pt-BR

| # | Melhoria | Prioridade | Esforço | Descrição |
| --- | --- | --- | --- | --- |
| 1.1 | **Revisão humana das 3.119 traduções** | P0 | 2 d | As traduções foram geradas por LLM e revisadas por amostragem. Um pass humano por página crítica (linhas, streams, cobrança) elimina qualquer termo estranho. O gerenciador de Traduções do painel (perfil → Traduções) permite corrigir direto na UI. |
| 1.2 | **Topbar com rótulos i18n** | P0 | 1 d | Os dropdowns de ação do Topbar (`src/Core/Util/Topbar.php`, ex. "Mass Delete", "Export as CSV") ficam hardcoded em inglês na base XC_VM. Migrar para chaves `topbar_*` no `en.ini`/`pt-BR.ini`. |
| 1.3 | **E-mails e tickets em pt-BR** | P1 | 1 d | Templates de e-mail/ticket enviados pelo painel: revisar e traduzir os textos fixos. |
| 1.4 | **Docs pt-BR completas** | P2 | 5 d | Espelhar `docs/en/` (6,6 MB) em `docs/pt-br/` com MkDocs (o projeto já tem `mkdocs.yml`). Começar por guias de operação (servidores, streams, EPG). |
| 1.5 | **Sync upstream automatizado** | P1 | 1 d | Script `make sync-upstream` que aplica o diff do novo XC_VM e re-executa o pipeline de tradução só para as chaves novas (o gerenciador de Traduções já lista "somente ausentes"). |

## 2. Tooltips (já entregue — evoluções)

| # | Melhoria | Prioridade | Esforço | Descrição |
| --- | --- | --- | --- | --- |
| 2.1 | **Tooltips em 100% dos controles das páginas** | P1 | 3 d | Hoje: 200 explicações (menus, ações, tiles). Expandir o dicionário para os campos de formulário de settings e das páginas de linhas/streams (chave por `name=` do input). |
| 2.2 | **Tooltips por chave nas tabelas** | P2 | 1 d | Injetar `data-xc-tip` nos cabeçalhos de tabela via patch nos views de listagem. |
| 2.3 | **Editor visual de tooltips** | P2 | 2 d | Página admin que lê/escreve o `xcvm-tooltips-data.js` (ou move para `config/lang/`) para o dono editar explicações sem código. |

## 3. OrangeLoja (loja de revenda)

| # | Melhoria | Prioridade | Esforço | Descrição |
| --- | --- | --- | --- | --- |
| 3.1 | **Gateway PIX automático** | P0 | 3 d | Integração com PSP (Mercado Pago, Efí, Pagar.me): webhook de pagamento credita a carteira automaticamente. A v1 usa PIX manual com confirmação do admin — confiável, mas manual. |
| 3.2 | **Notificações** | P1 | 2 d | E-mail/WhatsApp (evolution-api) para: pedido cumprido com credenciais, saldo baixo, aprovação de cadastro. |
| 3.3 | **Venda direta sem cadastro** | P1 | 2 d | Checkout público (visitante compra linha e recebe credenciais por e-mail) além do fluxo para revendedores. |
| 3.4 | **Relatórios de vendas** | P1 | 2 d | Painel admin com gráficos por período/produto/revendedor e exportação CSV (a infraestrutura de pedidos já guarda tudo). |
| 3.5 | **Sub-contas para equipes** | P2 | 2 d | Revendedor com múltiplos operadores (permissões por operador, auditoria de quem vendeu). |
| 3.6 | **Renovação com desconto e recorrência** | P2 | 3 d | Produtos de renovação com preço diferenciado e cobrança recorrente opcional. |
| 3.7 | **Multi-painel** | P2 | 3 d | Suportar vários painéis XC_VM por loja (rota por painel) para quem opera mais de um cluster. |
| 3.8 | **Testes automatizados** | P1 | 2 d | PHPUnit cobrindo Store (carteira, estorno, cumprimento) usando o driver SQLite do modo demo — já roda sem MySQL. |
| 3.9 | **Docker** | P2 | 1 d | `docker-compose` com PHP-FPM + MariaDB + painel para subir ambiente de avaliação completo. |

## 4. Painel XC_VM (contribuições de volta)

| # | Melhoria | Prioridade | Esforço | Descrição |
| --- | --- | --- | --- | --- |
| 4.1 | **Player_v2 i18n completo** | P0 | 1 d | ✅ Feito no OrangeXCVM: 488 fragmentos dos 12 views do player traduzidos. Falta integrar as strings ao sistema de chaves da base XC_VM (PR) para não perder nas atualizações. |
| 4.2 | **Modo demonstração do painel** | P2 | 3 d | Replicar a ideia do demo SQLite da loja para o painel (fixture de banco + harness) — permite CI com screenshots automáticos a cada release. |
| 4.3 | **Monitor de qualidade de fonte** | P1 | 3 d | Painel que testa periodicamente as URLs dos streams (uptime, resolução real via ffprobe) e marca fontes degradadas — reduz "canal travando". |
| 4.4 | **CDN/edge para VOD** | P2 | 5 d | Cache de VOD em edge (nginx proxy_cache ou CDN externa) para aliviar os servidores de origem. |
| 4.5 | **Métricas Prometheus** | P2 | 3 d | Endpoint `/metrics` com conexões, streams e saúde dos servidores para quem já roda Grafana. |

## 5. Segurança e operação

| # | Melhoria | Prioridade | Esforço | Descrição |
| --- | --- | --- | --- | --- |
| 5.1 | **2FA na OrangeLoja** | P1 | 1 d | TOTP (igual ao painel, que já tem 2FA) para admins e revendedores da loja. |
| 5.2 | **Backup automático da loja** | P1 | 1 d | Dump diário do banco da loja + envio para o mesmo destino dos backups do painel. |
| 5.3 | **WAF/rate-limit na loja** | P1 | 1 d | Nginx `limit_req` nas rotas de login/cadastro e headers de segurança (CSP, HSTS). |
| 5.4 | **Playbook de instalação única** | P2 | 2 d | Script que instala painel + loja + configura token de API em uma passada (hoje são 2 processos). |

---

### O que já foi entregue nesta versão (referência)

- ✅ pt-BR como idioma padrão em todo o sistema (3.119 chaves + instalador + banco)
- ✅ Tooltips auto-explicativos (200 explicações) com motor AJAX/toque
- ✅ Player_v2 traduzido (488 fragmentos) e rótulos de menu/section hardcoded corrigidos
- ✅ OrangeLoja v1 completa (catálogo, carteira, pedidos via API, estorno, PIX manual)
- ✅ Modo demo SQLite da loja (`php demo/seed.php`) — fluxo de compra testado ponta a ponta
- ✅ Capturas de tela reais no README (`docs/images/`)
