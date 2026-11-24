# Гайды.ру

Курсовой проект о гайдах и прохождениях игр.

```sh
docker compose up -d --build
```

Сайт открывается на <http://localhost:8080>.

Compose запускает PHP и MySQL. При старте `database/setup.php` выполняет SQL-файлы из `database/migrations`.
