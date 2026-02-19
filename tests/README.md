# Тесты (ветка test)

## Smoke-тесты (Guzzle)

Проверяют, что все страницы отвечают ожидаемым HTTP-кодом (200 или 302).

```bash
composer run smoke
```

## E2E-тесты (PHPUnit + Selenium, Chrome)

Полный сценарий: регистрация → вход → создание поста → поиск → просмотр поста.

Используется Selenium Standalone Chrome (образ `selenium/standalone-chrome`), не Selenoid. Переменные: `BASE_URL`, `SELENOID_URL` (URL хаба Chrome, например `http://selenium:4444/wd/hub`).

```bash
composer run e2e
```

## Локальный запуск (make test)

Окружение для тестов: **docker-compose.test-local.yml** (приложение + Selenium Chrome в одном контейнере). Не нужен PHP на хосте.

```bash
make test    # поднять окружение, дождаться готовности, запустить smoke + e2e
make smoke   # только smoke
make e2e     # только e2e
make down    # остановить стек
```

## GitLab CI

Пайплайн только для ветки **test**. Поднимается стек по `docker-compose.test-local.yml`, тесты запускаются через **composer** в контейнере в сети compose.
