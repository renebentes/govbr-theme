# Plugin de Console — GovBR (plg_console_govbr)

Utilitário de linha de comando (CLI) interno para automatizar o provisionamento, a ativação e a configuração inicial do template GovBR em ambientes de desenvolvimento, testes e demonstração (sites padrão de exemplo).

> [!ATTENTION]
> Este plugin é uma ferramenta auxiliar de infraestrutura e não faz parte do pacote de distribuição do template (tpl_govbr.zip).

## Funcionalidades

- Define o estilo padrão do template govbr (client_id = 0) como ativo (home = 1).
- Aplica valores padrão para parâmetros ausentes do estilo sem sobrescrever configurações existentes.
- Permite definir ou sobrescrever parâmetros específicos via linha de comando.
- Limpa automaticamente o cache do grupo \_system após a atualização.

## Instalação em Ambiente Local / Demonstração

Como este plugin não é empacotado para distribuição via painel administrativo, a instalação deve ser feita via link simbólico (ou cópia direta) seguida do registro pelo CLI nativo do Joomla:

```bash
# 1. Criar o link simbólico no diretório de plugins de console do Joomla

ln -snf /caminho/do/repositorio/tools/plugins/console/govbr /var/www/html/plugins/console/govbr

# 2. Descobrir e instalar a extensão

php /var/www/html/cli/joomla.php extension:discover
php /var/www/html/cli/joomla.php extension:discover:install
```

## Uso

Execute a partir da raiz da instalação do Joomla:

```bash
php cli/joomla.php govbr:template:configure
```

## Opções Disponíveis

| Opção               | Descrição                                                                                     | Exemplo                                                     |
| ------------------- | --------------------------------------------------------------------------------------------- | ----------------------------------------------------------- |
| --param=CHAVE=VALOR | Define ou sobrescreve um parâmetro específico do template. Pode ser repetida múltiplas vezes. | --param="title=Portal Institucional" --param="menuHeader=1" |

## Exemplo para Deploy de Site de Demonstração

```bash
php cli/joomla.php govbr:template:configure \
 --param="title=GovBR Demo Site" \
 --param="subtitle=Padrão Digital de Governo" \
 --param="menuHeader=1"
```
