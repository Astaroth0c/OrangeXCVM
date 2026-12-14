#!/bin/bash
# rebuild.sh — OrangeXCVM: reconstrução completa do zero, com rede de segurança.
#
# O que faz (Dec/2026, caso do painel que nunca abriu):
#   [1] Backup de TUDO que importa para /root/xcvm_backup_<ts>/
#       (dump de todos os bancos, config/, códigos nginx, crontab, unit, credenciais)
#   [2] Para o serviço e mata todo processo xc_vm (incl. pools php-fpm de
#       qualquer dono — o caso do pool iniciado como root que sobrevivia)
#   [3] Move /home/xc_vm para /home/xc_vm.old_<ts> (rollback instantâneo, sem
#       apagar nada) e derruba o banco xc_vm (dump já salvo)
#   [4] Clona o repositório da versão nossa (OrangeXCVM)
#   [5] Roda o instalador oficial da raiz do repo — ele empacota ./src (a
#       identidade OrangeXCVM), baixa binários novos, recria banco/usuario,
#       reinstala service/crons e ESPERA O PAINEL RESPONDER
#   [6] Verifica: serviço, dono da porta 80, login HTTP 200
#   [7] Imprime o novo endereço de acesso e o passo a passo de rollback
#
# Rollback (tudo fica preservado):
#   systemctl stop xc_vm
#   mv /home/xc_vm /home/xc_vm.rebuilt
#   mv /home/xc_vm.old_<ts> /home/xc_vm
#   gunzip < /root/xcvm_backup_<ts>/all_databases.sql.gz | mysql
#   systemctl daemon-reload && systemctl restart xc_vm

set -u
export DEBIAN_FRONTEND=noninteractive

REPO_URL="https://github.com/Astaroth0c/OrangeXCVM.git"
TS=$(date +%Y%m%d_%H%M%S)
BK="/root/xcvm_backup_$TS"
OLD="/home/xc_vm.old_$TS"
LOG="/root/rebuild_install.log"

say() { printf '\n\033[1;34m== %s ==\033[0m\n' "$*"; }
die() { printf '\n\033[1;31mABORTADO: %s\033[0m\n' "$*" >&2; exit 1; }

[ "$(id -u)" -eq 0 ] || die "rode como root"
RESUME=0
if [ ! -d /home/xc_vm ]; then
    ls -1dt /home/xc_vm.old_* >/dev/null 2>&1 \
        || die "/home/xc_vm nao existe e nenhuma instalacao antiga foi isolada — nada a reconstruir."
    echo 'RETOMADA: /home/xc_vm ausente — a rodada anterior morreu no meio do rebuild.'
    echo 'A instalacao antiga e o backup dela ja estao preservados (xc_vm.old_* / xcvm_backup_*).'
    RESUME=1
fi

say "JANELA DE ABORTO — 15s para Ctrl+C; apos isso o processo comeca"
sleep 15 || true

say "[1/7] Backup"
mkdir -p "$BK" || die "nao consegui criar $BK"
MYSQL_OK=0
MYOPT=""
if mysql -e 'SELECT 1' >/dev/null 2>&1; then
    MYSQL_OK=1
    echo 'acesso ao MariaDB: socket unix'
else
    # Reinstalacao: a senha root da instalacao anterior esta em
    # /root/credentials.txt ("Password:" logo apos o cabecalho "MariaDB Root").
    OLDPW=$(grep -m1 -oP '^Password:\s*\K\S+' /root/credentials.txt 2>/dev/null || true)
    if [ -n "$OLDPW" ] && mysql -u root -p"$OLDPW" -e 'SELECT 1' >/dev/null 2>&1; then
        MYSQL_OK=1
        MYOPT="-p$OLDPW"
        echo 'acesso ao MariaDB: senha das credenciais antigas (/root/credentials.txt)'
    fi
fi
if [ "$MYSQL_OK" = 1 ]; then
    echo 'Despejando todos os bancos (pode levar um minuto)...'
    mysqldump $MYOPT --all-databases --single-transaction --quick 2>/dev/null \
        | gzip > "$BK/all_databases.sql.gz" \
        || die "mysqldump falhou com acesso OK — nao apago dados sem dump. Resolva o dump e rode de novo."
    [ -s "$BK/all_databases.sql.gz" ] || die "dump do banco veio vazio — abortado por seguranca"
    echo "dump salvo: $(du -h "$BK/all_databases.sql.gz" | cut -f1)"
else
    echo 'AVISO: sem acesso ao MariaDB (socket e credenciais antigas falharam) — sem dump.'
    echo 'O instalador vai tomar posse do MariaDB via resgate skip-grant-tables.'
    printf 'Digitar PERDER para continuar mesmo assim e perder o banco atual: '
    read -r ans
    [ "$ans" = "PERDER" ] || die "abortado pelo usuario"
fi
[ "$RESUME" = 0 ] && cp -a /home/xc_vm/config "$BK/config" 2>/dev/null
[ "$RESUME" = 0 ] && cp -a /home/xc_vm/bin/nginx/conf/codes "$BK/nginx_codes" 2>/dev/null
crontab -l > "$BK/crontab.old.txt" 2>/dev/null
cp -a /home/xc_vm/service "$BK/service.old" 2>/dev/null
cp -a /etc/systemd/system/xc_vm.service "$BK/xc_vm.service.old" 2>/dev/null
cp -a /root/credentials.txt "$BK/credentials.old.txt" 2>/dev/null
echo "backup completo em: $BK"

say "[2/7] Parar tudo"
systemctl stop xc_vm 2>/dev/null
# Pools php-fpm de QUALQUER dono (o caso do master iniciado como root que
# sobrevivia ao stop por UID e continuava segurando o socket).
pkill -9 -f '/home/xc_vm/bin/php/etc/.*\.conf' 2>/dev/null
pkill -9 -f '/home/xc_vm/bin/nginx' 2>/dev/null
pkill -9 -u xc_vm 2>/dev/null
sleep 2
pgrep -u xc_vm >/dev/null 2>&1 && { sleep 3; pkill -9 -u xc_vm 2>/dev/null; sleep 1; }

say "[3/7] Isolar a instalacao antiga + banco novo"
if [ "$RESUME" = 0 ]; then
    mv /home/xc_vm "$OLD" || die "mv falhou — algum processo ainda segura /home/xc_vm"
    [ -e /home/xc_vm ] && die "/home/xc_vm ainda existe apos o mv — abortado"
    echo "instalacao antiga preservada em: $OLD"
fi
if [ "$MYSQL_OK" = 1 ]; then
    mysql $MYOPT -e "DROP DATABASE IF EXISTS xc_vm;" || die "drop do banco xc_vm falhou"
    echo 'banco xc_vm antigo removido (dump esta no backup)'
fi

say "[4/7] Codigo da nossa versao"
command -v git >/dev/null 2>&1 || apt-get install -y git
rm -rf /root/OrangeXCVM
git clone --depth 1 "$REPO_URL" /root/OrangeXCVM || die "clone do repositorio falhou"
[ -d /root/OrangeXCVM/src ] || die "repo sem src/ — o instalador nao empacotaria a versao nossa"

say "[5/7] Instalador oficial (empacota ./src = OrangeXCVM)"
# XCVM_AUTO=1: o instalador responde toda pergunta com o padrao seguro
# (senha root gerada, portas 80/443, sysctl sobrescrito, seguir mesmo em
# distro nao listada) — cada resposta aparece no log com a marca [auto].
# Sem pipe de respostas para desincronizar e matar o rebuild no meio.
export XCVM_AUTO=1
cd /root/OrangeXCVM || die "nao entrei em /root/OrangeXCVM"
python3 -u ./install 2>&1 | tee "$LOG"
RC=${PIPESTATUS[0]}
[ "$RC" = 0 ] || die "instalador terminou com rc=$RC — o motivo esta no fim de $LOG"
[ -d /home/xc_vm ] || die "instalador nao criou /home/xc_vm — veja $LOG"

say "[6/7] Verificacao"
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

say "[7/7] Resumo"
echo "Acesso novo: http://$(hostname -I 2>/dev/null | awk '{print $1}')/${NEW_CODE:-SEU_CODIGO}"
echo "Credenciais: /root/credentials.txt   Log da instalacao: $LOG"
echo "Backup dos dados antigos: $BK   Instalacao antiga: $OLD"
echo
echo "ROLLBACK (se precisar voltar tudo):"
echo "  systemctl stop xc_vm"
echo "  mv /home/xc_vm /home/xc_vm.rebuilt"
echo "  mv $OLD /home/xc_vm"
echo "  gunzip < $BK/all_databases.sql.gz | mysql"
echo "  systemctl daemon-reload && systemctl restart xc_vm"
echo
echo "RECONSTRUCAO CONCLUIDA."
