# Guia de Instalação em Português (OrangeXCVM)

Este guia cobre a instalação do OrangeXCVM em Ubuntu 22.04/24.04 e Debian 12/13, com o servidor limpo e acesso root. O instalador já está 100% em português do Brasil.

## Passo a passo

```bash
# 1. Atualize o sistema
sudo apt update && sudo apt full-upgrade -y

# 2. Instale as dependências básicas
sudo apt install -y git curl wget python3 unzip

# 3. Clone o repositório
git clone https://github.com/Astaroth0c/OrangeXCVM.git
cd OrangeXCVM

# 4. Rode o instalador (mensagens em pt-BR)
sudo python3 install
```

O instalador perguntará:

- **Porta HTTP/HTTPS** (padrões 80/443);
- **Domínio ou IP** para acessar o painel;
- Se deve sobrescrever configurações de sistema recomendadas (sysctl etc. — responda que sim em servidores dedicados);
- **Senha root do MariaDB** (deixe vazias para gerar uma senha aleatória forte).

No final, as credenciais do painel são salvas em `/root/credentials.txt` — **mova esse arquivo para um local seguro e apague-o do servidor**.

## Após a instalação

- Acesse o painel pelo endereço informado e faça login;
- O idioma já vem em **português do Brasil**; para trocar: **Configurações → Interface → Idioma da Interface**;
- Instale os servidores de streaming/balanceadores em **Servidores → Instalar** (gera um comando para rodar nas outras máquinas).

## Serviços

```bash
sudo systemctl start|stop|restart|status xc_vm
sudo /home/xc_vm/bin/nginx/sbin/nginx -s reload   # recarregar Nginx
journalctl -u xc_vm -f                            # logs em tempo real
```

## Problemas comuns

| Sintoma | O que verificar |
| --- | --- |
| Painel não abre | `cat /home/xc_vm/bin/nginx/logs/error.log` e `journalctl -u xc_vm` |
| Erros de PHP | `cat /home/xc_vm/bin/php/var/log/php-fpm.log` e `/home/xc_vm/bin/php/bin/php -v` |
| Streams não sobem | Verifique a porta de entrada das fontes e os logs em **Logs → Streams → Erros** |
| Portas bloqueadas | Libere 80/443 (painel) e as portas dos servidores no firewall do provedor |

## Requisitos mínimos

| Componente | Recomendação |
| --- | --- |
| CPU | 6+ núcleos |
| RAM | 16–32 GB |
| Disco | SSD/NVMe 480+ GB |
| Rede | 1 Gbps dedicada |
| SO | Ubuntu 22.04+ / Debian 12+ (limpo) |
