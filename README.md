# Мото-Вело Сфера

Сайт мототехники на WordPress + WooCommerce, развёрнутый через Docker Compose.

## Архитектура

- **CMS:** WordPress
- **Каталог:** WooCommerce
- **Тема:** собственная блочная тема `mvs-theme`
- **База данных:** MariaDB
- **Сервер:** PHP + Apache (в контейнере WordPress)
- **Запуск:** Docker Compose
- **Адрес разработки:** http://localhost:8080

## Структура проекта

```
moto-velo-sfera/
├── docker-compose.yml      # Конфигурация Docker Compose
├── .env                    # Переменные окружения (создаётся из .env.example)
├── .env.example            # Шаблон переменных без секретов
├── .gitignore              # Игнорируемые файлы Git
├── README.md               # Этот файл
├── docker/                 # Дополнительная конфигурация Docker
├── backups/                # Резервные копии БД и файлов
└── wordpress/
    └── wp-content/
        ├── themes/
        │   └── mvs-theme/    # Собственная блочная тема
        ├── plugins/
        ├── mu-plugins/
        └── uploads/          # Медиабиблиотека
```

## Быстрый старт

### 1. Подготовка Docker

Убедитесь, что Docker установлен и запущен:

```bash
sudo systemctl start docker
sudo systemctl enable docker
sudo usermod -aG docker $USER
# Перелогиньтесь после добавления в группу
```

### 2. Настройка переменных окружения

```bash
cp .env.example .env
# Отредактируйте .env, указав надёжные пароли.
# ВАЖНО: без файла .env контейнеры не запустятся — fallback-значения удалены.
```

### 3. Запуск контейнеров

```bash
docker compose up -d
```

### 4. Доступ к сайту

- WordPress: http://localhost:8080
- phpMyAdmin/Adminer (при необходимости): настройте отдельно

### 5. Остановка

```bash
docker compose down
```

## Резервное копирование

### База данных

```bash
docker compose exec mariadb mariadb-dump -u root -p"$(grep MYSQL_ROOT_PASSWORD .env | cut -d= -f2)" --all-databases > backups/db-$(date +%F).sql
```

### Файлы WordPress

```bash
docker cp mvs-wordpress:/var/www/html/wp-content backups/wp-content-$(date +%F)
# или скопируйте локальную директорию wordpress/wp-content/
```

## Восстановление

1. Разверните свежий WordPress через Docker Compose
2. Импортируйте дамп базы данных:
   ```bash
   docker compose exec -T mariadb mysql -u root -p"$(grep MYSQL_ROOT_PASSWORD .env | cut -d= -f2)" < backups/db-YYYY-MM-DD.sql
   ```
3. Восстановите файлы `wp-content/` из резервной копии

## Безопасность

- Секреты хранятся только в `.env`, который не попадает в Git (`.gitignore`)
- `.env.example` содержит только шаблон без реальных значений
- Не храните пароли и ключи в репозитории

## Дальнейшие этапы

См. Мастер-Задание, разделы 15-17 — план реализации с Этапа 2 по Этап 8.
