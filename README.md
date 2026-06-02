# Controle de Estoque

Projeto Laravel para gerenciamento de estoque com cadastro de categorias e materiais, incluindo autenticação de usuários.

## Visão Geral

Este sistema permite que usuários autenticados criam, editem e visualizem categorias e materiais. Ele utiliza Laravel 12, Breeze para autenticação e Vite/Tailwind para front-end.

## Funcionalidades

- Autenticação de usuários via Laravel Breeze
- Dashboard protegido por autenticação
- CRUD de categorias
  - Listar categorias
  - Criar nova categoria
  - Editar categoria existente
  - Excluir categoria
- CRUD de materiais
  - Listar materiais
  - Criar novo material
  - Editar material existente
  - Campos avançados de material: fabricante, unidade de medida, cor, textura, material de fabricação, peso, validade, estoque mínimo, categoria, imagem e descrição
- Associação de materiais a categorias

## Tecnologias

- PHP 8.2+
- Laravel 12
- Laravel Breeze
- MySQL ou SQLite
- Tailwind CSS
- Vite
- Alpine.js

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js 18+ e npm
- Banco de dados MySQL ou SQLite

## Instalação

1. Clone o repositório:

```bash
git clone <seu-repositorio> controle-de-estoque
cd controle-de-estoque
```

2. Instale as dependências PHP:

```bash
composer install
```

3. Copie o arquivo de ambiente e gere a chave da aplicação:

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure o banco de dados em `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=seu_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

5. Execute as migrações:

```bash
php artisan migrate
```

6. Instale as dependências front-end:

```bash
npm install
```

7. Compile os ativos:

```bash
npm run build
```

## Execução em desenvolvimento

Para rodar o servidor de desenvolvimento do Laravel e o Vite:

```bash
php artisan serve
npm run dev
```

Acesse o sistema em `http://127.0.0.1:8000`.

## Rotas principais

- `/` - Página inicial
- `/dashboard` - Dashboard protegido (requer login)
- `/categorias` - CRUD de categorias
- `/materiais` - CRUD de materiais
- `/profile` - Perfil do usuário

## Estrutura principal

- `app/Http/Controllers/CategoriaController.php`
- `app/Http/Controllers/MaterialController.php`
- `app/Models/Categoria.php`
- `app/Models/material.php`
- `database/migrations/2026_06_02_120432_categoria.php`
- `database/migrations/2026_06_02_120854_material.php`
- `database/migrations/2026_06_02_171024_add_imagem_descricao_to_materiais_table.php`
- `routes/web.php`
- `resources/views/` - Views do sistema

## Observações

- A exclusão de categorias está disponível.
- O controller de materiais implementa listagem, criação e edição. A exclusão de materiais pode precisar de ajuste adicional dependendo do fluxo desejado.

## Comandos úteis

- `composer install` - Instala dependências PHP
- `npm install` - Instala dependências Node
- `php artisan migrate` - Executa migrações de banco
- `php artisan serve` - Inicia servidor local
- `npm run dev` - Inicia Vite em modo desenvolvimento
- `npm run build` - Compila frontend para produção
- `php artisan test` - Executa testes automatizados




