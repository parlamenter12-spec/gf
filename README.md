# GuruFix Local Site

Это минимальная структура сайта на PHP, готовая для разработки.

## Как запустить

1. Убедитесь, что установлен Docker и Docker Compose.
2. В корне проекта выполните:

```bash
docker compose up -d --build
```

3. Откройте в браузере:

```text
http://localhost:8080
```

## Структура

- `public/` — веб-доступная точка входа (`index.php`)
- `app/` — бизнес-логика и маршрутизация
- `config/` — конфигурация приложения
- `routes/` — файл маршрутов
- `resources/views/` — шаблоны страниц
- `resources/css/`, `resources/js/` — фронтенд-ассеты
- `storage/` — данные, которые не должны трекаться в git
- `docker/` — конфигурация Nginx для контейнера

## Git workflow

- Используйте `dev` для разработки
- Стабильный код попадает в `main`
- Работайте через небольшие коммиты и проверяйте изменения перед мерджем
- Не коммитьте реальные секреты в `.env`

## CI/CD

Проект уже содержит GitHub Actions workflow: `.github/workflows/ci-cd.yml`

Это делает:

- PHP синтаксис-проверку на `dev` и `main`
- проверку `docker compose` конфигурации
- автоматический деплой при пуше в `main`

### Настройка GitHub секретов

Добавьте в репозитории GitHub секреты:

- `DEPLOY_HOST` — адрес сервера
- `DEPLOY_USER` — SSH-пользователь
- `DEPLOY_PORT` — порт SSH (обычно `22`)
- `DEPLOY_PATH` — путь на сервере, например `/var/www/gurufix-prod`
- `DEPLOY_SSH_KEY` — приватный SSH-ключ для доступа на сервер

## Локальный deploy

Есть локальный скрипт `scripts/deploy.sh`, который выполняет:

- синхронизацию файлов на сервер
- запуск `docker compose up -d --build`

Пример запуска:

```bash
DEPLOY_USER=ubuntu DEPLOY_HOST=192.168.0.50 DEPLOY_PATH=/var/www/gurufix-prod ./scripts/deploy.sh
```

## Напоминание

Файл `.env` игнорируется в репозитории, а шаблон переменных окружения хранится в `.env.example`.
