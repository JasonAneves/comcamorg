# Sistema Padrão PHP

## Configuração do projeto em 'localhost'

>NOTA: Certifique-se de que o projeto esteja na pasta acessada pelo seu servidor PHP.
>- Windows: "C:/xampp/htdocs/"
>- Linux: "/var/www/html/"

Na pasta "/privado", copie e cole o arquivo config_cliente.php.example e renomeie para config_cliente.php

Terminal: "cp config_cliente.php.example config_cliente.php"

>NOTA: O bloco PHP referente a "produção" deve permanecer comentado ou ser removido.

#### Database Config
No bloco referente ao localhost, configure a seção Database Config para acessar o seu banco de dados local.
- const DB_HOST = "127.0.0.1:3306";
- const DB_NAME = "default_db_php";
- const DB_USER = "nome_usuario";
- const DB_PASS = "senha_usuario";

#### Application Config
- $idCliente = 1003; // Cliente Padrão.
- $baseUrl = "http://localhost"; // O endereço padrão de acesso do seu servidor php.

Configure a variavel $root para o caminho absoluto até a raiz do projeto.

ex:
- Windows: $root = "C:/xampp/htdocs/sistema-padrao-php";
- Linux: $root = "/var/www/html/sistema-padrao-php";

#### Armazenamento de Imagens e Arquivos

Os diretórios "/www/site/sistema/imagens/" e "/www/site/sistema/arquivos/" são usados para armazenar imagens e arquivos dos cadastros.

Nestes diretórios deve existir uma pasta nomeada com o ID do cliente. Caso não exista no seu projeto, crie dentro das pastas "imagens" e "arquivos", no diretório "/www/site/sistema/", o diretório com ID do cliente. Em localhost o diretório deve ser "1003" para o cliente padrão.

ex:
- "_/www/site/sistema/imagens/1003_"
- "_/www/site/sistema/arquivos/1003_"

>OBS: Se for rodar o projeto em ambiente UNIX, será necessário fornecer privilégio de escrita para estas pastas.
>
>*Terminal:*
>- "sudo chmod 777 -R imagens/1003"
>- "sudo chmod 777 -R arquivos/1003"

#### Script database.sql

No diretório "/privado/resources" existe um arquivo "database.sql", que contém um script de criação de um banco de dados ("default_db_php")
minimamente utilizável para este projeto.

#### Acesso e Usuário Padrão

link de acesso: http://localhost/sistema-padrao-php/www/site/sistema/index.php

Se rodar o script "database.sql", será criado um usuário padrão de acesso:

- login: "**deverson@deverson**"
- senha: "**deverson**"


