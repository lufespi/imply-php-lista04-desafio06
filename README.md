# Lista de Desafios 04 - 8ª edição

## 📌 Desafio 06 – API REST de Publicações e Comentários (Laravel + PostgreSQL + Sanctum)

Este projeto foi desenvolvido como parte da **Lista de Desafios – Semana 2 (8ª edição – Programa de Desenvolvimento de Novos Talentos – IMPLY)**.

O objetivo é criar uma aplicação completa para gerenciamento de **publicações (posts)** e **comentários**, utilizando **Laravel**, **PostgreSQL**, **Docker** e autenticação obrigatória com **Laravel Sanctum**. O projeto também possui um **frontend separado**, responsável por consumir a API através de requisições HTTP.

---

## 🎯 Objetivo

- Desenvolver uma API REST para gerenciamento de posts e comentários.
- Implementar autenticação de usuários com Laravel Sanctum.
- Utilizar PostgreSQL como banco de dados.
- Executar o ambiente com Docker/Laravel Sail.
- Criar frontend separado consumindo a API.
- Aplicar Repository Pattern.
- Separar responsabilidades em camadas.
- Utilizar migrations para criação das tabelas.
- Implementar validações, policies e regras de autorização.

---

## ⚙️ Requisitos Técnicos

- PHP compatível com Laravel 12.
- Laravel Framework.
- Laravel Sanctum para autenticação via token.
- PostgreSQL em Docker.
- Docker/Laravel Sail.
- Migrations obrigatórias.
- Frontend separado.
- Repository Pattern obrigatório.
- Traits `HasUuids`, `SoftDeletes` e `HasApiTokens`.
- Controllers sem acesso direto ao Eloquent.
- Services dependendo de interfaces.
- Tratamento adequado de respostas HTTP.

---

## 🗂 Estrutura Geral do Projeto

```text
/php-lista04-desafio06
    /php-lista04-desafio06-backend     → API Laravel
    /php-lista04-desafio06-frontend    → Frontend HTML/CSS/JS
    Lista de Desafios 04.pdf           → Documento com os requisitos do desafio
```

---

## 🧱 Estrutura do Backend

```text
php-lista04-desafio06-backend/
    app/
        Domain/
            Comment/
                CommentData.php
                CommentRepositoryInterface.php
            Post/
                PostData.php
                PostRepositoryInterface.php
                PostStatus.php
            User/
                UserData.php
                UserRepositoryInterface.php

        Http/
            Controllers/
                AuthController.php
                CommentController.php
                PostController.php
            Requests/
                LoginRequest.php
                RegisterRequest.php
                StoreCommentRequest.php
                StorePostRequest.php
                UpdatePostRequest.php

        Infrastructure/
            Eloquent/
                EloquentCommentRepository.php
                EloquentPostRepository.php
                EloquentUserRepository.php

        Models/
            Comment.php
            Post.php
            User.php

        Policies/
            CommentPolicy.php
            PostPolicy.php

        Providers/
            AppServiceProvider.php

        Services/
            AuthService.php
            CommentService.php
            PostService.php

    database/
        migrations/
            create_users_table.php
            create_posts_table.php
            create_comments_table.php
            create_personal_access_tokens_table.php
            create_sessions_table.php

    routes/
        api.php

    compose.yaml
    composer.json
    .env.example
```

---

## 🧩 Explicação da Estrutura do Código

### `routes/api.php`

Arquivo responsável por registrar as rotas da API.

Nele ficam definidos os endpoints de autenticação, usuário autenticado, posts e comentários. As rotas protegidas utilizam o middleware `auth:sanctum`, exigindo o envio do token no header:

```http
Authorization: Bearer {token}
```

---

### `app/Http/Controllers`

Os controllers recebem as requisições HTTP e retornam respostas JSON.

- **AuthController**: cadastro, login, logout e dados do usuário autenticado.
- **PostController**: criação, listagem, busca, edição, exclusão e arquivamento de posts.
- **CommentController**: listagem, criação e exclusão de comentários.

Os controllers não acessam o banco diretamente. Eles chamam os services, mantendo a responsabilidade da regra de negócio fora da camada HTTP.

---

### `app/Http/Requests`

Contém as classes de validação dos dados recebidos.

- **RegisterRequest**: valida nome, e-mail único e senha.
- **LoginRequest**: valida e-mail e senha.
- **StorePostRequest**: valida título, conteúdo e status do post.
- **UpdatePostRequest**: valida dados opcionais de atualização.
- **StoreCommentRequest**: valida o conteúdo do comentário.

Essa camada garante que dados inválidos retornem erro de validação antes de chegar aos services.

---

### `app/Services`

Camada responsável por orquestrar os casos de uso da aplicação.

- **AuthService**: registra usuário, autentica login, gera token Sanctum e realiza logout.
- **PostService**: cria, lista, busca, atualiza, exclui e arquiva posts.
- **CommentService**: cria comentários, lista comentários por post e remove comentários.

Os services concentram as regras principais e dependem dos repositórios para acessar os dados.

---

### `app/Domain`

Camada de domínio da aplicação.

Ela contém os DTOs, enums e interfaces dos repositórios.

- **UserData**: representa os dados de usuário retornados pela aplicação.
- **PostData**: representa os dados de uma publicação.
- **CommentData**: representa os dados de um comentário.
- **PostStatus**: enum com os status possíveis do post: `DRAFT`, `PUBLISHED` e `ARCHIVED`.
- **RepositoryInterface**: contratos que definem quais métodos cada repositório deve implementar.

Essa camada ajuda a desacoplar as regras da aplicação da implementação do banco de dados.

---

### `app/Infrastructure/Eloquent`

Contém as implementações concretas dos repositórios usando Eloquent.

- **EloquentUserRepository**
- **EloquentPostRepository**
- **EloquentCommentRepository**

Essas classes implementam as interfaces definidas em `app/Domain` e fazem o acesso real ao banco através dos Models.

---

### `app/Models`

Models Eloquent utilizados para mapear as tabelas do banco.

- **User**: utiliza `HasApiTokens`, `HasUuids` e `SoftDeletes`.
- **Post**: utiliza `HasUuids` e `SoftDeletes`, além do cast do status para o enum `PostStatus`.
- **Comment**: utiliza `HasUuids` e `SoftDeletes`.

Também são definidos os relacionamentos entre usuários, posts e comentários.

---

### `app/Policies`

Camada de autorização da aplicação.

- **PostPolicy**: controla se o usuário pode editar, deletar ou arquivar um post.
- **CommentPolicy**: controla se o usuário pode deletar um comentário.

As policies garantem que apenas o autor do recurso possa executar ações restritas.

---

### `app/Providers/AppServiceProvider.php`

Registra os bindings entre interfaces e implementações concretas.

Exemplo:

```php
$this->app->bind(PostRepositoryInterface::class, EloquentPostRepository::class);
```

Isso permite que os services dependam de interfaces, e não diretamente das classes Eloquent.

---

### `database/migrations`

Contém as migrations responsáveis pela criação das tabelas:

- `users`
- `posts`
- `comments`
- `personal_access_tokens`
- `sessions`

As tabelas principais utilizam UUID como chave primária e suporte a soft delete com `deleted_at`.

---

## 🖥 Estrutura do Frontend

```text
php-lista04-desafio06-frontend/
    index.html              → tela de login
    register.html           → tela de cadastro
    posts.html              → timeline com posts publicados
    post.html               → detalhe do post e comentários
    editor.html             → criação e edição de posts

    css/
        style.css           → estilos da aplicação

    js/
        api/
            api.js          → funções de comunicação com a API
            auth.js         → login, cadastro, logout e proteção de páginas
            storage.js      → controle do token e usuário no localStorage

        pages/
            posts.js        → carregamento e ações da timeline
            post-details.js → detalhe do post e comentários
            editor.js       → criação e edição de posts
```

---

## 🔄 Fluxo de Execução

1. O usuário realiza cadastro ou login pelo frontend.
2. O frontend envia os dados para a API Laravel.
3. A API valida os dados através dos Form Requests.
4. O AuthService cria ou autentica o usuário.
5. O Sanctum gera um token de autenticação.
6. O frontend armazena o token no `localStorage`.
7. As próximas requisições enviam o token no header `Authorization`.
8. O usuário pode criar, editar, arquivar e excluir posts.
9. O usuário pode comentar em posts publicados ou não arquivados.
10. As policies validam se o usuário tem permissão para editar ou excluir recursos.

---

## 📡 Endpoints da API

### Autenticação

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/api/auth/register` | Cadastra um novo usuário |
| POST | `/api/auth/login` | Autentica o usuário |
| POST | `/api/auth/logout` | Encerra a sessão/token atual |
| GET | `/api/me` | Retorna os dados do usuário autenticado |

---

### Posts

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/api/posts` | Cria uma nova publicação |
| GET | `/api/posts` | Lista posts publicados |
| GET | `/api/posts/{id}` | Busca um post por ID |
| PUT | `/api/posts/{id}` | Atualiza um post |
| DELETE | `/api/posts/{id}` | Remove um post |
| PATCH | `/api/posts/{id}/archive` | Arquiva um post |

---

### Comentários

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/api/posts/{id}/comments` | Cria comentário em um post |
| GET | `/api/posts/{id}/comments` | Lista comentários de um post |
| DELETE | `/api/comments/{id}` | Remove um comentário |

---

## 🧠 Regras de Negócio

### Usuários

- O e-mail deve ser único.
- O e-mail deve possuir formato válido.
- A senha deve ser armazenada com hash.
- O usuário autenticado recebe um token Sanctum.

---

### Posts

- Não permitir criar post com título vazio.
- Não permitir criar post com conteúdo vazio.
- Apenas o autor pode editar um post.
- Apenas o autor pode deletar um post.
- Apenas o autor pode arquivar um post.
- Posts arquivados não podem ser editados.
- Apenas posts com status `PUBLISHED` aparecem na listagem pública.
- Posts arquivados não podem receber comentários.

---

### Comentários

- Não permitir comentário com conteúdo vazio.
- Não permitir comentar em post inexistente.
- Não permitir comentar em post arquivado.
- Apenas o autor do comentário pode excluí-lo.

---

## 🔒 Segurança e Autorização

- Autenticação via Laravel Sanctum.
- Token enviado pelo frontend no formato `Bearer Token`.
- Senhas armazenadas com hash.
- Uso de policies para controlar permissões.
- Validação centralizada nos Form Requests.
- Soft delete para preservação lógica de registros.
- Controllers sem acesso direto ao Eloquent.

---

## 📊 Códigos HTTP Utilizados

| Código | Situação |
|--------|----------|
| 200 | Requisição executada com sucesso |
| 201 | Recurso criado com sucesso |
| 204 | Recurso removido ou logout realizado |
| 401 | Usuário não autenticado |
| 403 | Usuário sem permissão |
| 404 | Recurso não encontrado |
| 422 | Erro de validação |
| 500 | Erro interno inesperado |

---

## 🧪 Banco de Dados

### Tabela `users`

- `id` UUID
- `name`
- `email`
- `password`
- `created_at`
- `updated_at`
- `deleted_at`

### Tabela `posts`

- `id` UUID
- `title`
- `content`
- `author_id`
- `status`
- `created_at`
- `updated_at`
- `deleted_at`

### Tabela `comments`

- `id` UUID
- `post_id`
- `author_id`
- `content`
- `created_at`
- `updated_at`
- `deleted_at`

---

## 🚀 Como Executar o Backend

Acesse a pasta do backend:

```bash
cd php-lista04-desafio06-backend
```

Instale as dependências:

```bash
composer install
```

Copie o arquivo de ambiente:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Suba o ambiente com Docker/Laravel Sail:

```bash
./vendor/bin/sail up -d
```

Execute as migrations:

```bash
./vendor/bin/sail artisan migrate
```

A API ficará disponível em:

```text
http://localhost:8080/api
```

> Caso a porta configurada no `.env` seja diferente, ajuste também a constante `API_URL` no arquivo `php-lista04-desafio06-frontend/js/api/api.js`.

---

## 🌐 Como Executar o Frontend

Acesse a pasta do frontend:

```bash
cd php-lista04-desafio06-frontend
```

Abra o arquivo `index.html` no navegador ou utilize uma extensão como Live Server.

O frontend consome a API configurada em:

```javascript
const API_URL = 'http://localhost:8080/api';
```

---

## 📌 Funcionalidades Implementadas

### Backend

- Cadastro de usuário.
- Login com geração de token Sanctum.
- Logout invalidando token atual.
- Consulta do usuário autenticado.
- CRUD de posts.
- Arquivamento de posts.
- Criação e listagem de comentários.
- Exclusão de comentários.
- Repository Pattern.
- Form Requests para validação.
- Policies para autorização.
- Migrations com PostgreSQL.
- Uso de UUID e soft delete.

### Frontend

- Tela de login.
- Tela de cadastro.
- Timeline de posts publicados.
- Tela de detalhe do post.
- Listagem de comentários.
- Criação de comentários.
- Exclusão de comentários pelo autor.
- Criação e edição de posts.
- Arquivamento de posts.
- Exclusão de posts pelo autor.
- Armazenamento do token no `localStorage`.
- Envio automático do token no header das requisições.

---

## 🏗 Arquitetura

O projeto foi organizado com separação entre as camadas de entrada, regra de negócio, domínio e infraestrutura.

```text
Requisição HTTP
      ↓
Routes
      ↓
Controller
      ↓
Form Request / Policy
      ↓
Service
      ↓
Repository Interface
      ↓
Eloquent Repository
      ↓
Model / PostgreSQL
```

Essa estrutura facilita manutenção, testes e futura substituição da camada de persistência sem alterar os controllers ou services.