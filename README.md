# TaskManager — Desafio CIAg

Sistema web de tarefas diárias em PHP e MySQL, com cadastro de usuário, login e CRUD de tarefas (título, data/hora e descrição).

![PHP](https://img.shields.io/badge/PHP-7.4-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![Licença](https://img.shields.io/badge/licen%C3%A7a-MIT-green)

> Contexto: desafio técnico proposto pela CIAg em maio de 2022, com prazo de poucos dias, pedindo um sistema de tarefas em PHP com cadastro, edição e exclusão. Projeto mantido como registro.

## Sobre

O enunciado pedia um gerenciador de tarefas em que cada tarefa tivesse título, data/hora e descrição, com cadastro, edição e exclusão. Além disso, o sistema tem cadastro de usuário e login, e a lista só é exibida para quem está autenticado.

É PHP puro com `mysqli`: as telas ficam na raiz de `taskmanager/` e os scripts que gravam no banco ficam em `taskmanager/db/`. Toda página interna passa por `check_session.php`, que manda de volta para o login quem não tem sessão. As consultas usam *prepared statements*, e o conteúdo das tarefas é escapado antes de ir para o HTML.

O layout é CSS próprio, sem framework. No cadastro de usuário, um script verifica em tempo real se as duas senhas digitadas são iguais (borda verde ou vermelha).

## Funcionalidades

- Cadastro de usuário (senha guardada como hash MD5)
- Login e logout com sessão
- Listagem de todas as tarefas
- Cadastro, edição e exclusão de tarefas
- Proteção das páginas e ações internas por sessão

## Demonstração

> Dados do dump de exemplo `database/taskmanager.sql`.

| Login | Cadastro de usuário |
|---|---|
| ![Login](docs/screenshots/01-login.png) | ![Cadastro de usuário](docs/screenshots/02-cadastro-usuario.png) |

![Lista de tarefas](docs/screenshots/03-tarefas.png)

| Nova tarefa | Editar tarefa |
|---|---|
| ![Nova tarefa](docs/screenshots/04-cadastro-tarefa.png) | ![Editar tarefa](docs/screenshots/05-editar-tarefa.png) |

No celular, a tabela rola na horizontal:

<img src="docs/screenshots/06-tarefas-mobile.png" alt="Lista de tarefas no celular" width="260">

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Back-end | PHP 7.4 (mysqli, prepared statements, sessões) |
| Banco de dados | MySQL / MariaDB |
| Front-end | HTML, CSS próprio, JavaScript (validação de senha), Google Fonts |

## Estrutura do projeto

```
database/
└── taskmanager.sql          # tabelas users e task + dados de exemplo
taskmanager/
├── index.php                # login
├── cadastro.php             # cadastro de usuário
├── home.php                 # lista de tarefas
├── cadastro_tarefa.php      # formulário de nova tarefa
├── editar_tarefas.php       # formulário de edição
├── login.css, style.css
├── img/
└── db/
    ├── conexao.php          # conexão (variáveis de ambiente)
    ├── check_session.php    # proteção das páginas internas
    ├── verifica_login.php, sair.php, cad_usuario.php
    └── cadastro_tarefa.php, editar_tarefa.php, deletar_tarefa.php
```

## Como executar

### Pré-requisitos

- PHP 7.4+ com a extensão `mysqli` (XAMPP/WAMP servem)
- MySQL 5.7+ ou MariaDB

### Banco de dados

```bash
mysql -u root -e "CREATE DATABASE taskmanager"
mysql -u root taskmanager < database/taskmanager.sql
```

Usuário de demonstração incluído no dump: `teste@teste.com`, senha `teste`. Também dá para criar uma conta pela tela de cadastro.

### Variáveis de ambiente

| Variável | Padrão |
|---|---|
| `DB_HOST` | `localhost` |
| `DB_USER` | `root` |
| `DB_PASSWORD` | (vazio) |
| `DB_NAME` | `taskmanager` |

### Rodando

Com XAMPP/WAMP, copie a pasta `taskmanager` para o `htdocs` e acesse `http://localhost/taskmanager/`. Ou, com o servidor embutido:

```bash
cd taskmanager
php -S localhost:8000
```

Com Docker (a imagem oficial do PHP não traz `mysqli`, por isso o build):

```bash
docker network create taskmanager
docker run -d --name db --network taskmanager -e MARIADB_ALLOW_EMPTY_ROOT_PASSWORD=1 mariadb:10.6
docker exec db mariadb -uroot -e "CREATE DATABASE taskmanager"
docker exec -i db mariadb -uroot taskmanager < database/taskmanager.sql

printf 'FROM php:7.4-apache\nRUN docker-php-ext-install mysqli\n' | docker build -t php74-mysqli -
docker run --rm -p 8080:80 --network taskmanager -e DB_HOST=db \
  -v "$PWD/taskmanager":/var/www/html/taskmanager php74-mysqli
```

Acesse `http://localhost:8080/taskmanager/`.

## Limitações conhecidas

- As senhas usam MD5, como na entrega original; hoje o recomendado é `password_hash`.
- As tarefas não são vinculadas ao usuário: todos os usuários logados veem a mesma lista.
- A confirmação de senha no cadastro é só visual; o formulário envia mesmo com senhas diferentes.

## Autor

**Eduardo Lázaro** — [GitHub](https://github.com/EduardoLazaroo) · [LinkedIn](https://www.linkedin.com/in/eduardo-lazaro666/)

## Licença

Distribuído sob a licença MIT. Veja [LICENSE](LICENSE).
