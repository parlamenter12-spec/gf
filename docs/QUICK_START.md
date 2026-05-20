# Quick Start

Следуй этим шагам по порядку.

## Шаг 1: Git Remote

Добавь удаленный репозиторий (GitHub или GitLab):

→ [Инструкция: GIT_REMOTE_SETUP.md](GIT_REMOTE_SETUP.md)

```bash
git remote add origin <url>
git push -u origin main
git push origin dev
```

## Шаг 2: Docker на Windows

Установи Docker Desktop:

→ [Инструкция: DOCKER_SETUP.md](DOCKER_SETUP.md)

```bash
docker compose up -d --build
```

Открой: http://localhost:8080

## Шаг 3: Сервер и SSH

Настрой рабочие директории на сервере:

→ [Инструкция: SERVER_SETUP.md](SERVER_SETUP.md)

Сервер: `192.168.1.228`
Пользователь: `guru`

```bash
ssh guru@192.168.1.228
```

## Шаг 4: GitHub Actions CI/CD

Добавь секреты в GitHub репозитории:

- `DEPLOY_HOST` = `192.168.1.228`
- `DEPLOY_USER` = `guru`
- `DEPLOY_PORT` = `22`
- `DEPLOY_PATH` = `/var/www/gurufix-prod`
- `DEPLOY_SSH_KEY` = приватный SSH-ключ

После этого автоматический deploy срабатывает при пуше в `main`.

## Шаг 5: VS Code Remote SSH

Подключись к серверу в VS Code:

→ Расширение: **Remote - SSH**

Команда: `Ctrl+Shift+P` → `Remote-SSH: Connect to Host`

Введи: `guru@192.168.1.228`

## Итого

- ✅ Git инициализирован
- ✅ Ветки `main` и `dev` готовы
- ✅ Docker готов к локальной разработке
- ✅ Сервер готов к продакшену
- ✅ CI/CD автоматизирован

Начинай разрабатывать!
