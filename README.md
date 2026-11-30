
# Laravel Monolito

## Objetivo

Projeto de estudo voltado ao desenvolvimento de uma aplicação
monolítica com Laravel, utilizando Docker, PostgreSQL, Git
e testes automatizados com Pest.

## Tecnologias utilizadas

- Ubuntu 24.04 (WSL2)
- Docker
- Docker Compose
- PHP 8.5
- Laravel 13
- PostgreSQL 18
- Composer
- Pest 4.7.8
- Git
- GitHub

## Clonando o projeto

```bash
mkdir -p ~/projetos
cd ~/projetos
git clone https://github.com/Carlos21-dev/laravel-monolito.git
cd laravel-monolito
```

## Inicializando o ambiente Docker

```bash
docker compose up -d
```

## Instalando as dependências

```bash
docker compose exec app composer install
```

## Configuração do ambiente

Crie o arquivo app/.env com base no app/.env.example,
caso ainda não exista.

Configure a conexão com o PostgreSQL:

```env
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=laravel_monolito
DB_USERNAME=laravel
DB_PASSWORD=
```

Preencha DB_PASSWORD com a senha configurada no PostgreSQL.

Nunca envie o arquivo .env para o GitHub.

## Gerando a chave da aplicação

```bash
docker compose exec app php artisan key:generate
```

## Executando as migrations

```bash
docker compose exec app php artisan migrate
```

## Acessando a aplicação

http://localhost:8185/hello-world

Resultado esperado:

Hello World!

## Arquitetura da funcionalidade

A funcionalidade utiliza o padrão MVC do Laravel.

- Route: recebe e direciona a requisição.
- Controller: processa a requisição.
- View: apresenta o conteúdo ao usuário.

## Testes automatizados

Os testes são realizados utilizando o Pest.

```bash
docker compose exec app ./vendor/bin/pest tests/Feature/HelloWorldTest.php
```

O teste verifica:

- Retorno do status HTTP 200.
- Exibição da mensagem Hello World!

## Versionamento

O projeto utiliza três branches:

- main: versão principal do projeto.
- develop: integração do desenvolvimento.
- feature/hello-world: desenvolvimento da funcionalidade.

Fluxo de integração:

feature/hello-world → develop → main

## Status do projeto

- [x] Configuração do ambiente
- [x] Configuração do Docker
- [x] Instalação do Laravel
- [x] Configuração do PostgreSQL
- [x] Implementação do Hello World
- [x] Testes automatizados com Pest
- [x] Integração das branches
