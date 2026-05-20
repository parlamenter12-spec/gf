# Git Remote Setup

## На Windows машине

Перейди в папку проекта:

```bash
cd c:\Users\Mac\Videos\gf
```

### Вариант 1: GitHub

1. Создай репозиторий на https://github.com/new
2. Скопируй HTTPS URL вида: `https://github.com/твойник/гуруфикс.git`
3. Добавь как remote:

```bash
git remote add origin https://github.com/твойник/гуруфикс.git
git push -u origin main
git push origin dev
```

### Вариант 2: GitLab

Аналогично, создай репозиторий на https://gitlab.com и используй:

```bash
git remote add origin https://gitlab.com/твойник/гуруфикс.git
git push -u origin main
git push origin dev
```

### Проверка

```bash
git remote -v
```

Должен увидеть:

```text
origin  https://github.com/твойник/гуруфикс.git (fetch)
origin  https://github.com/твойник/гуруфикс.git (push)
```

## Для Deploy через GitHub Actions

Добавь в GitHub репозитории (Settings → Secrets and variables → Actions):

- `DEPLOY_HOST` = `192.168.1.228`
- `DEPLOY_USER` = `guru`
- `DEPLOY_PORT` = `22`
- `DEPLOY_PATH` = `/var/www/gurufix-prod`
- `DEPLOY_SSH_KEY` = приватный SSH-ключ

### Как получить приватный ключ для Deploy

Если на сервере есть SSH-ключ:

```bash
cat ~/.ssh/id_rsa
```

Если нет — сгенерируй:

```bash
ssh-keygen -t rsa -b 4096 -f ~/.ssh/id_rsa -N ""
```

Скопируй весь вывод в GitHub secret `DEPLOY_SSH_KEY`.
