# Integração com XC_VM Organizer

## Papel do painel

O XC_VM Organizer é responsável por adquirir, corrigir, validar e versionar listas M3U/XMLTV. O OrangeXCVM recebe apenas o catálogo revisado e aprovado.

## API existente identificada

A API administrativa `/panel_api.php` já possui ações relacionadas a catálogo, incluindo `get_streams`, `get_channels`, `get_categories`, `create_category`, `create_stream`, `edit_stream` e ações de exclusão/controle. As ações são sujeitas às permissões do token e ao IP allowlist do endpoint.

O endpoint de reprodução `get.php` / `PlaylistApiController` é somente para gerar/baixar playlists de uma linha autenticada. Ele não é endpoint de ingestão e não deve ser usado pelo Organizer para enviar conteúdo.

## Regras para o adaptador

- Usar token administrativo dedicado com permissões mínimas para catálogo.
- Usar HTTPS, IP permitido e não expor token em logs, URL ou interface de diagnóstico.
- Descobrir categorias e streams existentes antes de qualquer escrita.
- Fazer prévia de criação/atualização e não apagar registros ausentes por padrão.
- Enviar lotes limitados, registrar IDs retornados e retomar sem duplicar.
- Mapear explicitamente campos M3U para o modelo do painel; não assumir que campos não suportados serão preservados.
- Testar create/edit e leitura posterior em ambiente de teste antes de habilitar o destino de produção.

## Limite atual

A presença das ações na matriz de permissões não prova, por si só, o contrato completo dos payloads nem a semântica de importação em lote. O adaptador só deve ser liberado depois de verificar o dispatcher, os handlers e os testes correspondentes.
