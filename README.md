# Desafio Docker Compose - PHP + MySQL + Nginx

Aplicação web em PHP com banco de dados MySQL e proxy Nginx, orquestrada com Docker Compose.

## Tecnologias utilizadas

- PHP 8.0 + Apache
- MySQL 8.0
- Nginx (proxy reverso)
- Docker Compose

## Como rodar o projeto

### Pré-requisitos
- Docker instalado
- Docker Compose instalado

### Passo a passo

1. Clone o repositório:

2. Suba os containers:

3. Acesse no navegador:

## Funcionalidades

- Cadastrar nome, sobrenome e endereço
- Listar todos os cadastros

## Containers

| Container | Imagem | Porta |
|---|---|---|
| db | mysql:8.0 | 3306 |
| app | php:8.0-apache | 80 |
| web | nginx:alpine | 8080 |
