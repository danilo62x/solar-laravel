# Energia Solar / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Plataforma de energia solar em Laravel 11 + Tailwind: simulador de economia (conta de luz → payback/kWp), captação de leads, propostas (kWp/investimento/economia), projetos/instalações e monitoramento de geração (kWh, performance, CO2) com dashboard e funil. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Simulador: conta de luz → economia/payback/kWp
- Leads (pipeline) + propostas com investimento
- Projetos/instalações com timeline
- Monitoramento de geração (kWh, CO2) + dashboard
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Simulador: Economia e payback
- Propostas: kWp e investimento
- Monitoramento: Geração e CO2
- Dashboard: Funil e kWp vendidos

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `consultor@solar.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/solar-react
- Vue 3: https://github.com/danilo62x/solar-vue3
- Angular 19: https://github.com/danilo62x/solar-angular
- HTML estático: https://github.com/danilo62x/solar-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
