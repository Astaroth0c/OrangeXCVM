#!/bin/bash
# rebuild.sh — OrangeXCVM: reconstrução completa do zero, LIMPA.
#
# Política (autorizada pelo operador em Dec/2026): NADA é preservado.
#   - sem backup, sem dump de banco, sem diretório .old
#   - /home/xc_vm é apagado; o banco xc_vm é descartado
#   - se o MariaDB estiver inacessível, o instalador faz o reset total dele
#     (purge + datadir novo) — nenhuma pergunta em nenhum ponto
#
# Fluxo:
#   [1] Para o serviço e mata todo processo xc_vm (incl. pools php-fpm de
#       qualquer dono — o caso do pool iniciado como root que sobrevivia)
#   [2] Apaga /home/xc_vm e descarta o banco xc_vm (se houver acesso ao
#       MariaDB; sem acesso, o instalador reinicializa o MariaDB inteiro)
#   [3] Clona o repositório da versão nossa (OrangeXCVM)
#   [4] Roda o instalador oficial da raiz do repo com XCVM_AUTO=1 — ele
#       empacota ./src (identidade OrangeXCVM), assume o MariaDB (senha
#       nova/antiga/socket/reset total), baixa binários e reinstala tudo
#   [5] Verifica: serviço, porta 80, login HTTP 200
#   [6] Imprime o novo endereço de acesso (código novo em /root/credentials.txt)

set -u
export DEBIAN_FRONTEND=noninteractive

REPO_URL="https://github.com/Astaroth0c/OrangeXCVM.git"
LOG="/root/rebuild_install.log"

say() { printf '\n\033[1;34m== %s ==\033[0m\n' "$*"; }
die() { printf '\n\033[1;31mABORTADO: %s\033[0m\n' "$*" >&2; exit 1; }

[ "$(id -u)" -eq 0 ] || die "rode como root"

say "JANELA DE ABORTO — 15s para Ctrl+C; apos isso TUDO sera apagado (sem backup)"
sleep 15 || true

say "[1/6] Parar tudo"
systemctl stop xc_vm 2>/dev/null
# Pools php-fpm de QUALQUER dono (o caso do master iniciado como root que
# sobrevivia ao stop por UID e continuava segurando o socket).
pkill -9 -f '/home/xc_vm/bin/php/etc/.*\.conf' 2>/dev/null
pkill -9 -f '/home/xc_vm/bin/nginx' 2>/dev/null
pkill -9 -u xc_vm 2>/dev/null
sleep 2
pgrep -u xc_vm >/dev/null 2>&1 && { sleep 3; pkill -9 -u xc_vm 2>/dev/null; sleep 1; }

say "[2/6] Limpar instalacao e banco antigos (autorizado: nada a salvar)"
rm -rf /home/xc_vm
MYOPT=""
if ! mysql -e 'SELECT 1' >/dev/null 2>&1; then
    # Sem acesso por socket: tentar a senha root da instalacao anterior
    # (/root/credentials.txt — "Password:" apos o cabecalho "MariaDB Root").
    OLDPW=$(grep -m1 -oP '^Password:\s*\K\S+' /root/credentials.txt 2>/dev/null || true)
    if [ -n "$OLDPW" ] && mysql -u root -p"$OLDPW" -e 'SELECT 1' >/dev/null 2>&1; then
        MYOPT="-p$OLDPW"
        echo 'acesso ao MariaDB: senha das credenciais antigas'
    fi
fi
if [ -n "$MYOPT" ] || mysql -e 'SELECT 1' >/dev/null 2>&1; then
    mysql $MYOPT -e "DROP DATABASE IF EXISTS xc_vm;" 2>/dev/null || true
    echo 'banco xc_vm antigo descartado (sem dump — dados descartados por autorizacao)'
else
    echo 'MariaDB sem acesso — o instalador fara o reset total dele (purge + datadir novo)'
fi

say "[3/6] Codigo da nossa versao"
command -v git >/dev/null 2>&1 || apt-get install -y git
rm -rf /root/OrangeXCVM
git clone --depth 1 "$REPO_URL" /root/OrangeXCVM || die "clone do repositorio falhou"
[ -d /root/OrangeXCVM/src ] || die "repo sem src/ — o instalador nao empacotaria a versao nossa"

say "[4/6] Instalador oficial (empacota ./src = OrangeXCVM)"
# XCVM_AUTO=1: o instalador responde toda pergunta com o padrao seguro
# (senha root gerada, portas 80/443, sysctl sobrescrito) e assume o MariaDB
# em qualquer estado — cada resposta aparece no log com a marca [auto].
export XCVM_AUTO=1
cd /root/OrangeXCVM || die "nao entrei em /root/OrangeXCVM"
python3 -u ./install 2>&1 | tee "$LOG"
RC=${PIPESTATUS[0]}
[ "$RC" = 0 ] || die "instalador terminou com rc=$RC — o motivo esta no fim de $LOG"
[ -d /home/xc_vm ] || die "instalador nao criou /home/xc_vm — veja $LOG"

say "[5/6] Verificacao"
systemctl is-active xc_vm && echo 'servico: ATIVO' || echo 'ATENCAO: servico inativo'
ss -tlnp 2>/dev/null | grep -w ':80' || echo 'ATENCAO: nada ouvindo na porta 80'
NEW_CODE=$(grep -m1 -oP 'Admin Access Code:\s*\K\S+' /root/credentials.txt 2>/dev/null || true)
if [ -n "$NEW_CODE" ]; then
    for p in "/" "/$NEW_CODE" "/$NEW_CODE/login"; do
        printf '%-28s => ' "$p"
        curl -s -o /dev/null -w '%{http_code} len=%{size_download}\n' "http://127.0.0.1$p"
    done
else
    echo 'nao achei o codigo novo em /root/credentials.txt — veja o fim do log'
fi

say "[6/6] Resumo"
echo "Acesso novo: http://$(hostname -I 2>/dev/null | awk '{print $1}')/${NEW_CODE:-SEU_CODIGO}"
echo "Credenciais: /root/credentials.txt   Log da instalacao: $LOG"
echo
echo "RECONSTRUCAO LIMPA CONCLUIDA."
