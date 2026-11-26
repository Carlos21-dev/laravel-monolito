
# Projeto Laravel Monolítico

## 1. Objetivo

Projeto de aprendizado voltado à construção de uma
aplicação monolítica utilizando PHP, Laravel, Docker
e PostgreSQL.

## 2. Tecnologias

- WSL2
- Ubuntu 26.04 LTS
- Docker Desktop
- Docker Compose
- PHP 8.5
- Laravel 13
- PostgreSQL 18
- Composer 2
- Git
- Visual Studio Code

## 3. Arquitetura

O projeto utilizará uma arquitetura monolítica,
com uma única aplicação Laravel e um banco de dados
PostgreSQL, executados em contêineres Docker.

## 4. Preparação do ambiente

### 4.1 Instalação do Ubuntu

No PowerShell:

```powershell
wsl --install -d Ubuntu-26.04
```

### 4.2 Acesso ao ambiente Linux

```powershell
wsl -d Ubuntu-26.04 --cd ~
```

### 4.3 Atualização dos pacotes

```bash
sudo apt update
sudo apt upgrade
```

### 4.4 Instalação das ferramentas essenciais

```bash
sudo apt install git curl unzip make openssl jq
```

### 4.5 Integração com Docker Desktop

Acessar Settings > WSL Integration e habilitar
a distribuição Ubuntu-26.04.

### 4.6 Validação do Docker

```bash
docker --version
docker compose version
docker version
```

### 4.7 Criação do projeto

```bash
mkdir -p ~/projetos
cd ~/projetos
mkdir laravel-monolito
cd laravel-monolito
code .
```
