# Docker Setup для Windows

## 1. Установить Docker Desktop

### Вариант A: Скачивание (рекомендуемый)

1. Перейди на https://www.docker.com/get-started
2. Скачай Docker Desktop для Windows
3. Запусти установщик
4. Следуй инструкциям, включи WSL 2 backend
5. После установки перезагрузи компьютер
6. Запусти Docker Desktop (он автоматически запустится с системой)

### Вариант B: Через winget (если уже установлен)

```powershell
winget install --id Docker.DockerDesktop -e
```

### Вариант C: Через Chocolatey (если установлен)

```powershell
choco install docker-desktop
```

## 2. Проверка установки

В PowerShell:

```powershell
docker --version
docker compose --version
```

Должен вывести версии.

## 3. Запуск контейнеров

После установки и перезагрузки:

```powershell
cd c:\Users\Mac\Videos\gf
docker compose up -d --build
```

Должны запуститься контейнеры:
- `app` (PHP FPM)
- `web` (Nginx)
- `db` (MySQL)

## 4. Проверка

```powershell
docker compose ps
```

Должны увидеть все три контейнера с статусом `Up`.

Открой в браузере: http://localhost:8080

## 5. Если возникают ошибки

### Docker Desktop не запускается после установки

- Проверь, включена ли виртуализация в BIOS
- Проверь, установлен ли WSL 2: `wsl --version`
- Перезагрузи Docker Desktop

### Ошибка: "Docker daemon не запущен"

```powershell
# Запусти Docker Desktop вручную или:
# Settings → General → Expose daemon on tcp://localhost:2375
```

### Контейнер не запускается

```powershell
docker compose logs
docker compose logs app
docker compose logs web
docker compose logs db
```

## 6. После успешного запуска

- Проверь http://localhost:8080
- Контейнеры готовы к разработке
- Локальные изменения в `public/`, `app/`, `resources/` сразу отражаются в контейнерах
