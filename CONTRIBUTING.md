# Contribuindo com o OrangeXCVM 🍊

Obrigado por considerar contribuir! O OrangeXCVM é um projeto open-source (AGPL-3.0) e toda contribuição é bem-vinda.

## Como ajudar

1. **Abra uma issue** descrevendo o problema ou a ideia (se for um bug, inclua passos para reproduzir, versão do Ubuntu/Debian e trecho relevante do log).
2. **Fork + branch**: crie um branch descritivo (`fix/epg-timezone`, `feat/loja-pix-webhook`...).
3. **Mantenha o escopo pequeno**: um branch = uma alteração lógica.
4. **Teste antes do PR**: rode `php -l` nos arquivos tocados e, se alterar a loja, execute o modo demo (`php loja-revenda/demo/seed.php` + `php -S 0.0.0.0:8090 -t loja-revenda/`).
5. **Padrões de código**: siga o estilo dos arquivos vizinhos (PSR-12 no `src/`, PHP com tipos onde possível).

## Ambiente de desenvolvimento

Clone o repositório e instale num servidor de teste com `sudo python3 install` (Ubuntu 22.04+/Debian 12+ limpo). O instalador sobe PHP, Nginx e o banco na máquina local para você validar as mudanças.

## Traduções

Novas chaves de interface em inglês aparecem no gerenciador de **Traduções** dentro do painel (perfil → Traduções, filtro "somente ausentes") — traduz-as por lá, sem tocar em código.

## Licença

Toda contribuição é licenciada sob a mesma AGPL-3.0 do projeto.
