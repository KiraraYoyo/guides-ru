<?php

function games(string $search = ''): array
{
    return query('SELECT * FROM games WHERE name LIKE ? ORDER BY name LIMIT 30', [searchPattern($search)])->fetchAll();
}

function gameById(int $id): array|false
{
    return query('SELECT * FROM games WHERE id = ?', [$id])->fetch();
}
