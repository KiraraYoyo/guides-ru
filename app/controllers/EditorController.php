<?php

function preview(): void
{
    $user = requireUser();
    $article = (int) value($_POST, 'id');
    $body = value($_POST, 'body');
    if ($article) {
        ownedArticle($article, $user['id']);
    }
    if (mb_strlen($body) > 60000) {
        jsonResponse(['error' => 'Текст слишком длинный.'], 422);
    }

    $media = mediaForEditor($user['id'], editorBatch($_POST), $article);
    jsonResponse(['html' => markdown($body, $media)]);
}

function uploadMedia(): void
{
    $user = requireUser();
    $article = (int) value($_POST, 'id');
    $batch = editorBatch($_POST);
    if ($article) {
        ownedArticle($article, $user['id']);
    }
    if ($batch === '') {
        jsonResponse(['error' => 'Открой форму заново.'], 422);
    }

    $upload = $_FILES['file'] ?? [];
    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
        jsonResponse(['error' => 'Не удалось загрузить файл.'], 422);
    }

    $format = array_search((new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']), mediaTypes(), true);
    $limit = $format === 'mp4' ? 100 : 5;
    if (!$format || $upload['size'] > $limit * 1024 * 1024) {
        jsonResponse(['error' => 'Нужен JPG, PNG, WebP до 5 МБ или MP4 до 100 МБ.'], 422);
    }
    if ($format !== 'mp4' && !getimagesize($upload['tmp_name'])) {
        jsonResponse(['error' => 'Изображение не читается.'], 422);
    }

    clearOldUploads($user['id']);
    if (count(mediaForEditor($user['id'], $batch, $article)) >= 20) {
        jsonResponse(['error' => 'В одной статье может быть не больше 20 файлов.'], 422);
    }

    $file = ['id' => bin2hex(random_bytes(16)), 'format' => $format];
    $path = mediaPath($file);
    if (!is_dir(dirname($path))) {
        mkdir(dirname($path), 0775, true);
    }
    if (!move_uploaded_file($upload['tmp_name'], $path)) {
        jsonResponse(['error' => 'Файл не сохранился.'], 500);
    }

    query('INSERT INTO media (id, user_id, article_id, batch, format) VALUES (?, ?, ?, ?, ?)', [
        $file['id'], $user['id'], $article ?: null, $batch, $format,
    ]);
    $label = $format === 'mp4' ? 'Видео' : 'Изображение';
    jsonResponse(['markdown' => '!['.$label.']('.url('media', ['id' => $file['id']]).')']);
}

function showMedia(): void
{
    $id = value($_GET, 'id');
    $file = preg_match('/^[a-f0-9]{32}$/D', $id) ? mediaById($id) : false;
    $user = currentUser();
    if (!$file || $file['deleted_at'] || ((!$user || $user['id'] !== $file['user_id']) && !mediaIsPublic($id))) {
        stop(404, 'Файл не найден.');
    }

    $path = mediaPath($file);
    if (!is_file($path)) {
        stop(404, 'Файл не найден.');
    }

    session_write_close();
    header('Content-Type: '.mediaTypes()[$file['format']]);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');
    sendFile($path);
}

function findGames(): void
{
    requireUser();
    jsonResponse(games(mb_substr(trim(value($_GET, 'q')), 0, 120)));
}

function editorBatch(array $input): string
{
    $batch = value($input, 'batch');

    return preg_match('/^[a-f0-9]{32}$/D', $batch) ? $batch : '';
}

function clearOldUploads(int $user): void
{
    $files = query('SELECT * FROM media WHERE user_id = ? AND article_id IS NULL
        AND created_at < NOW() - INTERVAL 1 DAY', [$user])->fetchAll();
    foreach ($files as $file) {
        $deleted = query('DELETE FROM media WHERE id = ? AND article_id IS NULL', [$file['id']])->rowCount();
        $path = mediaPath($file);
        if ($deleted && is_file($path)) {
            unlink($path);
        }
    }
}

function sendFile(string $path): void
{
    $size = filesize($path);
    $range = $_SERVER['HTTP_RANGE'] ?? '';
    header('Accept-Ranges: bytes');
    if (preg_match('/^bytes=(\d+)-(\d*)$/D', $range, $parts)) {
        $from = (int) $parts[1];
        $to = $parts[2] === '' ? $size - 1 : min((int) $parts[2], $size - 1);
        if ($from > $to) {
            http_response_code(416);
            header('Content-Range: bytes */'.$size);
            return;
        }

        $length = $to - $from + 1;
        http_response_code(206);
        header("Content-Range: bytes $from-$to/$size");
        header('Content-Length: '.$length);
        $file = fopen($path, 'rb');
        fseek($file, $from);
        while ($length > 0 && !feof($file)) {
            $chunk = fread($file, min($length, 65536));
            echo $chunk;
            $length -= strlen($chunk);
        }
        fclose($file);
        return;
    }

    header('Content-Length: '.$size);
    readfile($path);
}
