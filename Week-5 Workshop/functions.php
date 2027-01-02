<?php

function h($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}


function formatDuration(int $weeks): string
{
    return $weeks === 1 ? '1 week' : $weeks . ' weeks';
}


function getTotalWeeks(array $courses): int
{
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int)$course['DurationWeeks'],
        0
    );
}


function saveCourseImage(array &$errors): ?string
{
    $file = $_FILES['file'] ?? null;

    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'Invalid uploaded file.';
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
        $errors[] = 'Only valid JPG, PNG or WEBP images are allowed.';
        return null;
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $filename)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return $filename;
}


function removeCourseImage(?string $filename): void
{
    if (!$filename) {
        return;
    }

    $path = __DIR__ . '/uploads/' . basename($filename);

    if (is_file($path)) {
        unlink($path);
    }
}