<?php

function mediaById(string $id): array|false
{
    return query('SELECT m.*, a.deleted_at FROM media m LEFT JOIN articles a ON a.id = m.article_id WHERE m.id = ?', [$id])->fetch();
}

function mediaForVersion(int $version): array
{
    return query('SELECT m.* FROM version_media vm JOIN media m ON m.id = vm.media_id WHERE vm.version_id = ?', [$version])->fetchAll();
}

function mediaForEditor(int $user, string $batch, int $article): array
{
    return query('SELECT * FROM media WHERE user_id = ?
        AND (article_id = ? OR (article_id IS NULL AND batch = ?))', [$user, $article, $batch])->fetchAll();
}

class MediaLimitException extends DomainException {}

function linkMedia(int $version, int $article, int $owner, string $batch, string $body): void
{
    foreach (mediaReferences($body) as $id) {
        $file = query('SELECT * FROM media WHERE id = ? AND user_id = ? FOR UPDATE', [$id, $owner])->fetch();
        if (!$file || ($file['article_id'] !== $article && !($file['article_id'] === null && $file['batch'] === $batch))) {
            continue;
        }

        query('UPDATE media SET article_id = ? WHERE id = ?', [$article, $id]);
        query('INSERT INTO version_media (version_id, media_id) VALUES (?, ?)', [$version, $id]);
    }

    // Count all attachments, including those retained by older versions.
    $files = query('SELECT id FROM media WHERE article_id = ? FOR UPDATE', [$article])->fetchAll();
    if (count($files) > 20) {
        throw new MediaLimitException('В одной статье может быть не больше 20 файлов.');
    }
}

function mediaIsPublic(string $id): bool
{
    return (bool) query('SELECT 1 FROM version_media vm JOIN article_versions v ON v.id = vm.version_id
        WHERE vm.media_id = ? AND v.published_at IS NOT NULL LIMIT 1', [$id])->fetchColumn();
}

function mediaPath(array $file): string
{
    return __DIR__.'/../../storage/'.$file['id'].'.'.$file['format'];
}

function mediaTypes(): array
{
    return ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'mp4' => 'video/mp4'];
}
