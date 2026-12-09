#!/usr/bin/env bash
# Diagnóstico do painel OrangeXCVM — mostra onde as coisas estão no disco e
# testa o nginx localmente. Uso: sudo bash diagnostico.sh
# Não altera nada, exceto no AUTO-REPARO do fim (só age se Public/index.php
# estiver faltando e a pasta real estiver aninhada em outro lugar).

C='\033[0;36m'; G='\033[0;32m'; Y='\033[1;33m'; R='\033[0;31m'; N='\033[0m'
sec(){ echo; echo -e "${C}=== $1 ===${N}"; }

sec "1) /home/xc_vm e Public no disco"
ls -la /home/xc_vm/ 2>&1 | head -30
echo
ls /home/xc_vm/Public/ 2>&1 | head -15
echo
ls -la /home/xc_vm/Public/index.php 2>&1

sec "2) Outras pastas Public / index.php (aninhadas?)"
find /home/xc_vm -maxdepth 4 -type d -name Public 2>/dev/null
echo "---"
find /home/xc_vm -maxdepth 4 -name index.php 2>/dev/null | head -10

sec "3) Config em execução do nginx do painel (root/alias/portas)"
grep -n "root \|alias " /home/xc_vm/bin/nginx/conf/nginx.conf 2>/dev/null | head -10
echo "--- portas:"
cat /home/xc_vm/bin/nginx/conf/ports/*.conf 2>/dev/null

sec "4) Confs de código de acesso (caminho do admin)"
ls -la /home/xc_vm/bin/nginx/conf/codes/ 2>&1
echo "--- locations/alias dos confs de código:"
grep -hE "location|alias|root" /home/xc_vm/bin/nginx/conf/codes/*.conf 2>/dev/null | head -12

sec "5) Quem está ouvindo as portas"
ss -tlnp 2>/dev/null | grep -E ":80 |:443 |:8880|:31210" || netstat -tlnp 2>/dev/null | grep -E ":80 |:443 |:8880|:31210"

sec "6) Montagens e fstab sobre /home/xc_vm (tmpfs pode encobrir pastas)"
mount | grep "/home/xc_vm" || echo "(nenhuma montagem ativa sobre /home/xc_vm)"
echo "--- fstab:"
grep -n "xc_vm" /etc/fstab 2>/dev/null || echo "(nada de xc_vm no fstab)"

sec "7) Testes locais via curl (mesma máquina, ignora rede)"
echo -n "GET /           -> "; curl -s -o /dev/null -w "%{http_code}\n" http://127.0.0.1/ --max-time 5
echo -n "GET /index.php  -> "; curl -s -o /dev/null -w "%{http_code}\n" http://127.0.0.1/index.php --max-time 5
for f in /home/xc_vm/bin/nginx/conf/codes/*.conf; do
  [ -e "$f" ] || continue
  code=$(basename "$f" .conf); [ "$code" = "template" ] && continue
  echo -n "GET /$code -> "; curl -s -o /dev/null -w "%{http_code}\n" "http://127.0.0.1/$code" --max-time 5
done

sec "8) Validação da config (nginx -t)"
/home/xc_vm/bin/nginx/sbin/nginx -t 2>&1 | tail -3

sec "9) Últimas linhas dos error.log"
tail -5 /home/xc_vm/bin/nginx/logs/error.log 2>/dev/null
echo "---"
tail -5 /home/xc_vm/bin/nginx_rtmp/logs/error.log 2>/dev/null

sec "10) Usuário do nginx e permissões"
ps -o user=,cmd= -C nginx 2>/dev/null | head -3
stat -c "%U:%G %a %n" /home/xc_vm /home/xc_vm/Public /home/xc_vm/Public/index.php 2>&1

sec "AUTO-REPARO (só age se Public/index.php faltar e a pasta real estiver aninhada)"
if [ ! -f /home/xc_vm/Public/index.php ]; then
  for cand in /home/xc_vm/src/Public /home/xc_vm/xc_vm/Public /home/xc_vm/XC_VM/Public /home/xc_vm/html/Public; do
    if [ -f "$cand/index.php" ]; then
      echo -e "${Y}Public real encontrada em: $cand${N}"
      mv /home/xc_vm/Public "/home/xc_vm/Public.bak.$(date +%s)" 2>/dev/null
      ln -s "$cand" /home/xc_vm/Public
      /home/xc_vm/bin/nginx/sbin/nginx -s reload 2>&1
      echo -e "${G}Symlink criado e nginx recarregado. Teste de novo no navegador:${N}"
      echo -e "${G}  http://SEU_IP/{codigo_de_acesso}${N}"
      break
    fi
  done
  [ -f /home/xc_vm/Public/index.php ] || echo -e "${R}Public/index.php não existe em lugar nenhum — cole a saída completa deste script.${N}"
else
  echo "Public/index.php existe no disco — sem reparo necessário."
  echo -e "${Y}Se o curl local acima deu 404 mesmo assim, cole TODA a saída deste script.${N}"
fi
echo
