# Laravel Multi-tenant (sem pacote)

English version: see [README.en.md](README.en.md).

Projeto de estudos demonstrando uma abordagem multi-tenant em Laravel sem uso de pacotes externos. A ideia é manter o domínio simples e mostrar como isolar dados por inquilino (tenant) usando escopos globais, colunas `tenant_id` e mudança de contexto do tenant para o usuário autenticado.

## Visão Geral
- **Stack:** PHP 8.4, Laravel 12.x, SQLite por padrão, Vite + TailwindCSS.
- **Autenticação:** Laravel Breeze (rotas `auth` + `verified`).
- **Filas/Jobs:** Laravel Queue (opcional; há `Jobs/SendEmailInvitation.php`).
- **Objetivo:** Estudar multi-tenant sem pacote, com regras claras de escopo e mudança de tenant.

## Abordagem Multi‑tenant
- **Modelo de dados:**
  - Tabela `tenants` com relacionamento N:N com `users` via `tenant_user` e pivô `is_owner`.
  - Usuário tem coluna `current_tenant_id` para indicar o tenant em contexto.
  - Tabelas de domínio (`projects`, `tasks`) possuem coluna `tenant_id` para isolamento.
- **Escopo global por tenant:** O trait [app/Traits/FilterByTenantId.php](app/Traits/FilterByTenantId.php) aplica:
  - `creating`: seta automaticamente `tenant_id` com base em `Auth::user()->current_tenant_id`.
  - `addGlobalScope`: filtra todas as consultas pelo `tenant_id` atual.
  - Isso garante que usuários só vejam/criem dados do tenant selecionado.
- **Mudança de tenant:** [app/Http/Controllers/TenantController.php](app/Http/Controllers/TenantController.php) possui `changeTenant($tenantID)` que valida se o usuário pertence ao tenant e atualiza `current_tenant_id`, redirecionando para o dashboard. Rota: `GET /tenant/{tenantID}` dentro do grupo autenticado e verificado.
- **Permissões:** Em [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php) há um `Gate` chamado `manage_users` que permite gerenciar usuários somente se o usuário for `is_owner` do tenant atual.

## Rotas Principais
- `GET /` e `GET /dashboard` (autenticado/verificado).
- `GET /tenant/{tenantID}`: muda o tenant atual.
- `resource /projects` e `resource /tasks`: CRUD escopado por tenant.
- `GET /users` e `POST /users` (somente owners; `can:manage_users`).
- `GET /invitation/{token}`: aceitar convite (exemplo de fluxo com notificações/jobs).

Veja detalhes em [routes/web.php](routes/web.php).

## Pré‑requisitos
- PHP >= 8.2 com extensões padrão.
- Composer.
- Node.js (para Vite/Tailwind).
- SQLite (default) ou outro banco configurado em `.env`.

## Instalação e Execução
1. Clonar o repositório
   
	```bash
	git clone <seu-fork-ou-url>
	cd tenancy
	```

2. Instalar dependências e preparar o ambiente (script de atalho)

	```bash
	composer run setup
	```

	O script executa `composer install`, cria `.env` se necessário, `key:generate`, migrações, `npm install` e `npm run build`.

3. Banco SQLite (Windows)

	Caso use SQLite local, garanta o arquivo `database/database.sqlite`:

	```powershell
	type NUL > database\database.sqlite
	php artisan migrate
	```

4. Desenvolvimento com servidor, fila e Vite (script)

	```bash
	composer run dev
	```

	Isso inicia: `php artisan serve`, `queue:listen` e `npm run dev` em paralelo.

5. Alternativa manual

	```bash
	cp .env.example .env
	php artisan key:generate
	php artisan migrate --force
	npm install
	npm run dev # ou npm run build
	php artisan serve
	```

## Como Usar (exemplos)
- **Criar usuário e autenticar** via Breeze nas rotas padrão (`/register`, `/login`).
- **Criar um tenant e associar ao usuário** (exemplo via Tinker):

  ```bash
  php artisan tinker
  ```

  ```php
  use App\Models\Tenant;
  use App\Models\User;

  $user = User::first();
  $tenant = Tenant::create(['name' => 'Acme', 'subdomain' => 'acme']);
  $user->tenants()->attach($tenant->id, ['is_owner' => true]);
  $user->update(['current_tenant_id' => $tenant->id]);
  ```

- **Trocar de tenant**: acesse `/tenant/{tenantID}` (ex.: `/tenant/1`).
- **Criar projetos e tarefas**: use as rotas `projects` e `tasks`. O `tenant_id` será definido automaticamente e todas as listagens/consultas serão filtradas pelo tenant atual.
- **Gerenciar usuários no tenant**: disponível somente para quem tem permissão `manage_users` (owner do tenant atual).

## Estrutura Relacionada
- Traits: [app/Traits/FilterByTenantId.php](app/Traits/FilterByTenantId.php), [app/Traits/FilterUserById.php](app/Traits/FilterUserById.php) (exemplo alternativo por `user_id`).
- Modelos: [app/Models/Tenant.php](app/Models/Tenant.php), [app/Models/Project.php](app/Models/Project.php), [app/Models/Task.php](app/Models/Task.php), [app/Models/User.php](app/Models/User.php).
- Permissões: [app/Providers/AppServiceProvider.php](app/Providers/AppServiceProvider.php).
- Rotas: [routes/web.php](routes/web.php).

## Testes
- Executar a suíte:

  ```bash
  composer test
  ```

## Scripts Úteis
- `composer run setup`: prepara o ambiente completo.
- `composer run dev`: desenvolvimento com server, queue e Vite.
- `npm run dev` / `npm run build`: assets.

## Limitações e Considerações
- O trait `FilterByTenantId` usa `Auth::user()` no `boot()`. Garanta que ações ocorram em contexto autenticado; para operações em background, ajuste o contexto ou trate ausência de usuário.
- Este projeto foca em escopo por coluna (`tenant_id`) e não cobre subdomínios ou isolamentos físicos de banco. É uma base de estudo para evoluções.

