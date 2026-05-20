# GuruFix Local Site

Минимальная структура PHP-сайта для разработки с Docker, Git workflow и автоматизированным deploy.

## Быстрый старт

→ **[Читай QUICK_START.md в папке `docs/`](docs/QUICK_START.md)**

Там пошаговые инструкции для:
- Добавления Git remote
- Установки Docker
- Настройки сервера
- Подключения CI/CD

## Как запустить локально

1. Убедитесь, что установлен Docker Desktop (Windows) или Docker Engine (Linux)
2. В корне проекта выполните:

```bash
docker compose up -d --build
```

3. Откройте в браузере:

```text
http://localhost:8080
```

4. Для остановки:

```bash
docker compose down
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
- Ветки уже созданы: `dev` и `main`

## VS Code

Рекомендуемые расширения находятся в `.vscode/extensions.json`:

- GitLens
- PHP Intelephense
- Error Lens
- ESLint
- Prettier
- EditorConfig
- DotENV
- Remote - SSH

## CI/CD

Проект содержит GitHub Actions workflow: `.github/workflows/ci-cd.yml`

Это выполняет:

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

## Бэкап

Добавлен `scripts/backup.sh` для Linux-сервера и `scripts/backup.ps1` для Windows.

Пример запуска Linux-скрипта:

```bash
./scripts/backup.sh
```

Пример PowerShell-скрипта:

```powershell
./scripts/backup.ps1
```

## Установка Docker

На этой машине `docker` пока не найден, поэтому локальный запуск `docker compose up` не выполняется.

Установите Docker Desktop на Windows или Docker Engine на Linux и повторите запуск:

```bash
docker compose up -d --build
```

## Напоминание

Файл `.env` игнорируется в репозитории, а шаблон переменных окружения хранится в `.env.example`.
