# Server Setup Instructions

## 1. Создание рабочих директорий на сервере

Замени `guru` на твоего реального пользователя:

```bash
# На сервере (192.168.1.228)
sudo mkdir -p /var/www/gurufix-dev
sudo mkdir -p /var/www/gurufix-prod

# Замени guru на твоего пользователя
sudo chown -R guru:guru /var/www/gurufix-dev /var/www/gurufix-prod
sudo chmod -R 755 /var/www/gurufix-dev /var/www/gurufix-prod
```

## 2. SSH-доступ с Windows машины

IP сервера: `192.168.1.228`
Пользователь: `guru`

На Windows машине в терминале:

```bash
ssh guru@192.168.1.228
```

Если используешь ключ:

```bash
ssh -i C:\Users\Mac\.ssh\id_rsa guru@192.168.1.228
```

## 3. Подключение VS Code Remote SSH

1. Установи расширение: **Remote - SSH**
2. `Ctrl+Shift+P` → `Remote-SSH: Connect to Host`
3. Введи: `guru@192.168.1.228`
4. Выбери платформу Linux
5. Открой папку: `/var/www/gurufix-dev` или `/var/www/gurufix-prod`

## 4. Проверка Docker на сервере

```bash
docker --version
docker compose --version
```

Docker уже установлен и работает на сервере.

## 5. Git-доступ на сервере

На сервере (в `/var/www/gurufix-prod`):

```bash
cd /var/www/gurufix-prod
git clone <твой-repo-url> .
git config user.name "Deploy Bot"
git config user.email "deploy@example.com"
```

Или если deploy через скрипт, то это сделается автоматически.
