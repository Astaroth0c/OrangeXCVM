# 🍊 OrangeXCVM

**OrangeXCVM** é a versão 100% em português do Brasil do [XC_VM](https://github.com/Vateron-Media/XC_VM) — plataforma IPTV open-source baseada em Xtream Codes — com melhorias exclusivas:

- 🇧🇷 **Português do Brasil como idioma padrão** — toda a interface, instalador e documentação essencial em pt-BR;
- 💬 **Tooltips auto-explicativos** — passe o mouse (ou toque) sobre qualquer função do menu, botão ou indicador para ver uma explicação em português do que ela faz;
- 🛒 **Loja de Revenda secundária** — painel de loja para revendedores integrado por API ao painel principal (diretório `loja-revenda/`).

> 📜 **Aviso legal**: este projeto é um fork do [XC_VM](https://github.com/Vateron-Media/XC_VM) da Vateron Media, distribuído sob a licença **AGPL-3.0**. A licença original está preservada no arquivo [`LICENSE`](LICENSE) e todas as alterações deste fork permanecem open-source nos termos da AGPL-3.0. Este projeto é independente e não é afiliado à Vateron Media nem ao Xtream Codes original.

---

## 📑 Índice

1. [Visão geral](#-visão-geral)
2. [O que mudou nesta versão](#-o-que-mudou-nesta-versão)
3. [Documentação](#-documentação)
4. [Sistemas operacionais suportados](#-sistemas-operacionais-suportados)
5. [Instalação rápida](#-instalação-rápida)
6. [Gerenciamento de serviços](#-gerenciamento-de-serviços)
7. [Solução de problemas](#-solução-de-problemas)
8. [Estrutura do projeto](#-estrutura-do-projeto)
9. [Requisitos mínimos](#-requisitos-mínimos)
10. [Funcionalidades](#-funcionalidades)
11. [Licença](#-licença)

---

## 🚀 Visão geral

O painel gerencia streaming ao vivo e VOD (filmes e séries), balanceamento de carga entre servidores, controle completo de linhas/usuários e revendedores, guia de programação (EPG) e segurança reforçada. A interface administrativa e o painel do revendedor já vêm configurados em **português do Brasil** por padrão — nenhum ajuste é necessário após a instalação.

Para quem preferir outros idiomas, os originais continuam disponíveis: **Configurações → Interface → Idioma da Interface** (ou no menu de perfil) alterna entre pt-BR, inglês, espanhol, russo, árabe, alemão, francês, búlgaro e outros.

## 🍊 O que mudou nesta versão

| Recurso | Descrição |
| --- | --- |
| **Idioma padrão pt-BR** | O arquivo `src/Core/Localization/lang/pt-BR.ini` traz todas as ~3.100 chaves de interface traduzidas; instalador, banco de dados e fallbacks iniciam em português. |
| **Tooltips explicativos** | Motor `xcvm-tooltips.js` + dicionário `xcvm-tooltips-data.js`: explicações em pt-BR para cada item do menu administrativo e de revenda, ações comuns (salvar, excluir, buscar...) e indicadores do painel. Funciona também com conteúdo carregado por AJAX e em telas de toque. |
| **Loja de Revenda** | Aplicação PHP independente em `loja-revenda/` — loja secundária onde revendedores compram créditos/pacotes via API do painel principal. Veja [`loja-revenda/README.md`](loja-revenda/README.md). |
| **Instalador em pt-BR** | O script `install` apresenta todas as mensagens em português do Brasil. |

Tudo o mais permanece idêntico ao XC_VM upstream; o código de streaming, APIs e banco de dados não foram alterados, o que mantém compatibilidade com atualizações futuras do projeto original.

## 🖼️ Capturas de tela

Interface real do OrangeXCVM renderizada com o pacote pt-BR (capturas do modo demonstração):

| Painel administrativo | Tooltip auto-explicativo |
| --- | --- |
| ![Painel administrativo em pt-BR](docs/images/admin-dashboard.png) | ![Tooltip do menu em pt-BR](docs/images/admin-tooltip.png) |

| Tela de login | Loja — catálogo |
| --- | --- |
| ![Login do painel](docs/images/admin-login.png) | ![Catálogo da OrangeLoja](docs/images/loja-catalogo.png) |

| Loja — painel do revendedor | Loja — pedido cumprido |
| --- | --- |
| ![Painel do revendedor](docs/images/loja-revendedor.png) | ![Pedido cumprido com credenciais](docs/images/loja-pedido.png) |

| Loja — administração | |
| --- | --- |
| ![Administração da loja](docs/images/loja-admin.png) | |

As capturas do painel usam dados de demonstração (valores zerados onde a API real alimenta números). A OrangeLoja foi fotografada no **modo demo SQLite** (`loja-revenda/demo/`) — o pedido #1 foi criado de ponta a ponta: compra com saldo → API do painel → credenciais geradas.

## 📚 Documentação

- [`docs/pt-br/`](docs/pt-br/) — guias essenciais em português (instalação, idiomas, loja de revenda).
- [`docs/en/`](docs/en/) — documentação completa original (inglês).
- [`README.en.md`](README.en.md) — README completo do projeto upstream em inglês.

## 🐧 Sistemas operacionais suportados

Binários específicos por distribuição são baixados automaticamente durante a instalação (PHP e Nginx do [XC_VM_Binaries](https://github.com/Vateron-Media/XC_VM_Binaries), FFmpeg do [XC_VM_FFMPEG](https://github.com/Vateron-Media/XC_VM_FFMPEG)).

| Distribuição | Versões | Status |
| --- | --- | --- |
| Ubuntu | 22.04, 24.04 | ✅ **Recomendado** |
| Ubuntu | 20.04 | ⚠️ Funciona, pode exigir pacotes manuais |
| Debian | 12, 13 | ✅ **Recomendado** |
| Ubuntu 18.04 / Debian 11 | — | ❌ Não suportado |
| Família RHEL (Rocky/Alma/CentOS) | 8, 9 | 🚧 Ainda não suportado |

## 📥 Instalação rápida

> ✅ Requisitos: Ubuntu 22.04+ ou Debian 12+, servidor limpo com acesso root.

```bash
# 1. Atualizar o sistema
sudo apt update && sudo apt full-upgrade -y

# 2. Instalar dependências
sudo apt install -y git curl wget python3 unzip

# 3. Clonar este repositório
git clone https://github.com/Astaroth0c/OrangeXCVM.git
cd OrangeXCVM

# 4. Executar o instalador (mensagens em pt-BR)
sudo python3 install
```

O instalador pergunta o domínio/IP, cria o banco de dados e sobe todos os serviços. Ao final, acesse o painel pela porta exibida no terminal.

### 🧪 Instalar a partir do upstream (inglês)

Se preferir instalar direto do projeto original, siga as instruções em [`README.en.md`](README.en.md#-quick-install).

## 🧰 Gerenciamento de serviços

```bash
sudo systemctl start xc_vm     # Iniciar
sudo systemctl stop xc_vm      # Parar
sudo systemctl restart xc_vm   # Reiniciar
sudo systemctl status xc_vm    # Status
sudo /home/xc_vm/bin/nginx/sbin/nginx -s reload    # Recarregar Nginx
journalctl -u xc_vm -f         # Logs em tempo real
```

## 🔍 Solução de problemas — painel não inicia

Verifique os logs nesta ordem:

```bash
# Log de erros do Nginx
cat /home/xc_vm/bin/nginx/logs/error.log

# Log do PHP-FPM
cat /home/xc_vm/bin/php/var/log/php-fpm.log

# Testar o binário do PHP
/home/xc_vm/bin/php/bin/php -v
```

> Se o PHP não executar, o painel não sobe — resolva o PHP antes de investigar o Nginx.

## 📂 Estrutura do projeto

```text
├─ docs/          # 📚 Documentação (en/ completa, pt-br/ essencial)
├─ lb_configs/    # ⚙️ Configurações do Balanceador de Carga (LB)
├─ src/           # 💻 Código principal do painel
│   └─ Public/assets/admin/js/xcvm-tooltips*.js  # 💬 Sistema de tooltips pt-BR
├─ loja-revenda/  # 🛒 Loja de revenda secundária (API do painel)
└─ install        # 🧙 Instalador (mensagens em pt-BR)
```

## 🧮 Requisitos mínimos

| Componente | Recomendação |
| --- | --- |
| CPU | 6+ núcleos (Xeon/Ryzen) |
| RAM | 16–32 GB |
| Disco | SSD/NVMe, 480+ GB |
| Rede | Porta dedicada de 1 Gbps |
| SO | Ubuntu 22.04+, Debian 12+ (instalação limpa) |

## ✅ Funcionalidades

- ✅ Sem restrição de quantidade de servidores
- ✅ Importador de EPG com combinação de fontes
- ✅ Gestão completa de VOD (filmes/séries com TMDB)
- ✅ Painel de administrador e de revendedor em pt-BR
- ✅ Códigos de ativação, sub-revendedores e créditos
- ✅ Patches de segurança mantidos do upstream
- ✅ Tooltips auto-explicativos em toda a interface

## 📜 Licença

Distribuído sob a **GNU Affero General Public License v3.0** — o mesmo do projeto upstream. Veja [`LICENSE`](LICENSE).

- Projeto original: [Vateron-Media/XC_VM](https://github.com/Vateron-Media/XC_VM)
- Este fork: [Astaroth0c/OrangeXCVM](https://github.com/Astaroth0c/OrangeXCVM)
- Alterações deste fork (tradução pt-BR, tooltips, loja de revenda) são contribuições de código aberto sob os mesmos termos da AGPL-3.0.
