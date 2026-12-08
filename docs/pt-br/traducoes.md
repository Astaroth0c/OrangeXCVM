# Idiomas e traduções (OrangeXCVM)

O OrangeXCVM mantém o sistema de idiomas da base XC_VM: cada idioma é um único arquivo `.ini` em `src/Core/Localization/lang/`, e a interface inteira lê textos por chaves de tradução.

## O pacote pt-BR

O OrangeXCVM adiciona o arquivo **`src/Core/Localization/lang/pt-BR.ini`** com **todas as 3.119 chaves** do `en.ini` traduzidas para português do Brasil, e define pt-BR como idioma padrão:

- **`src/Core/Localization/Translator.php`** — fallback padrão alterado de `en` para `pt-BR`;
- **`src/bin/install/database.sql`** — a coluna `settings.language` nasce com `pt-BR`;
- **`src/Domain/Server/SettingsService.php`** — validação de idioma aceita pt-BR como padrão;
- **`install`** — mensagens do instalador traduzidas.

O usuário pode trocar de idioma a qualquer momento em **Configurações → Interface → Idioma da Interface** (ou no menu de perfil); a escolha fica salva por navegador (cookie) e globalmente no painel.

## Atualizar ou corrigir uma tradução

**Pelo painel (recomendado):** menu de perfil → **Traduções** — editor com busca, filtro "somente ausentes", download e upload de `.ini`. As edições ficam em `config/lang/` e **sobrevivem a atualizações** do painel.

**No código:** edite o valor (lado direito do `=`) da chave em `src/Core/Localization/lang/pt-BR.ini`. Regras do formato:

- aspas duplas obrigatórias; aspa literal dentro do texto vira `\"`;
- marcadores `{bin}`, `{count}`, `%s` e tags HTML (`<b>`, `<br>`, `<i>`) não se traduzem — mantenha;
- uma linha por valor; UTF-8 sem BOM.

Validação rápida com PHP:

```bash
php -r "var_dump(count(parse_ini_file('src/Core/Localization/lang/pt-BR.ini', false, INI_SCANNER_RAW)));"
```

## Chaves novas da base XC_VM

Quando a base XC_VM receber chaves novas em atualizações ao `en.ini`, elas aparecem em inglês até serem traduzidas: use o gerenciador de **Traduções** (filtro "somente ausentes") para localizar e traduzir rapidamente, sem tocar em código.
