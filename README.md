<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Основная структура:

![5303020486180671662](https://github.com/user-attachments/assets/bf6d8c37-a341-4b34-a37f-d2f3c4531b80)

## Основные задачи:

- Слушает сообщения от kafka.
- Принимает Api запросы из клиентского приложения.
- Предоставляет админ панель.

- Авторизация/Регистрация
  реализовано с помощью Laravel Sanctom
  https://laravel.com/docs/12.x/sanctum
  
- Загрузка файлов стандартный File Storage
- Отправка соощений в Kafka с использованием библиотеки
  mateusjunges/laravel-kafka

- Запись/изменение данных в БД с использованием ORM моделей.
- Часть Api запросов реализовано с помощью GraphQL
  rebing/graphql-laravel

  
