<?php

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $data, string $key): string
{
    return is_string($data[$key] ?? null) ? $data[$key] : '';
}

function readNumber(string $value, string $label): float
{
    $normalized = str_replace(',', '.', trim($value));
    if (strlen($normalized) > 64 || !preg_match('/\A[+-]?(?:\d+(?:\.\d*)?|\.\d+)(?:e[+-]?\d+)?\z/i', $normalized)) {
        throw new DomainException("Введите корректное число в поле «$label».");
    }

    $number = (float) $normalized;
    if (!is_finite($number)) {
        throw new DomainException("Число в поле «$label» слишком велико.");
    }
    return $number;
}

function readExponent(string $value): int
{
    $value = trim($value);
    if (strlen($value) > 16 || !preg_match('/\A[+-]?\d+\z/', $value) || abs((int) $value) > 1024) {
        throw new DomainException('Введите целую степень от −1024 до 1024.');
    }
    return (int) $value;
}

function readText(string $value): string
{
    if (strlen($value) > 16000 || !preg_match('/\A.{0,4000}\z/su', $value)) {
        throw new DomainException('Допустимо до 4000 символов в кодировке UTF-8.');
    }
    if (!preg_match('/\S/u', $value)) {
        throw new DomainException('Введите текст для преобразования.');
    }
    return $value;
}

function validateUpload(array $file): array
{
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($error !== UPLOAD_ERR_OK) {
        throw new DomainException(match ($error) {
            UPLOAD_ERR_NO_FILE => 'Выберите файл.',
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Размер файла превышает 2 МБ.',
            UPLOAD_ERR_PARTIAL => 'Файл получен не полностью. Повторите загрузку.',
            default => 'Сервер не смог принять файл.',
        });
    }

    $size = $file['size'];
    if ($size > UPLOAD_LIMIT) {
        throw new DomainException('Размер файла превышает 2 МБ.');
    }
    $temporary = $file['tmp_name'];
    if (!is_string($temporary) || !is_uploaded_file($temporary)) {
        throw new DomainException('Не удалось прочитать загруженный файл.');
    }
    $name = basename(str_replace('\\', '/', field($file, 'name')));
    $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporary);
    if (!isset(UPLOAD_TYPES[$extension]) || UPLOAD_TYPES[$extension] !== $mime) {
        throw new DomainException('Выберите JPG, PNG, WEBP, GIF, PDF или TXT с корректным содержимым.');
    }
    return [$name, $size, $mime, $temporary];
}
