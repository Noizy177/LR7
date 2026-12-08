<?php

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/validation.php';

function power($val, $pow)
{
    if (!is_int($pow) || $pow < -1024 || $pow > 1024) {
        throw new DomainException('Введите целую степень от −1024 до 1024.');
    }
    if ($pow === 0) {
        return 1;
    }
    if ($pow < 0) {
        if ($val == 0) {
            throw new DomainException('Ноль нельзя возводить в отрицательную степень.');
        }
        return power(1 / $val, -$pow);
    }
    $half = power($val, intdiv($pow, 2));
    return $pow % 2 === 0 ? $half * $half : $half * $half * $val;
}

function pluralForm(int $value, array $forms): string
{
    $lastTwo = $value % 100;
    return match (true) {
        $lastTwo >= 11 && $lastTwo <= 14 => $forms[2],
        $value % 10 === 1 => $forms[0],
        in_array($value % 10, [2, 3, 4], true) => $forms[1],
        default => $forms[2],
    };
}

function currentTime(): string
{
    $now = new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow'));
    $hours = (int) $now->format('G');
    $minutes = (int) $now->format('i');
    return $hours . ' ' . pluralForm($hours, ['час', 'часа', 'часов'])
        . ' ' . $minutes . ' ' . pluralForm($minutes, ['минута', 'минуты', 'минут']);
}

function multiplesOfThree(): array
{
    $numbers = [];
    $number = 0;
    while ($number <= 100) {
        if ($number % 3 === 0) {
            $numbers[] = $number;
        }
        $number++;
    }
    return $numbers;
}

function parityList(): array
{
    $numbers = [];
    $number = 0;
    do {
        $numbers[$number] = match (true) {
            $number === 0 => 'это ноль',
            $number % 2 === 0 => 'чётное число',
            default => 'нечётное число',
        };
        $number++;
    } while ($number <= 10);
    return $numbers;
}

function digitSequence(): array
{
    ob_start();
    for ($number = 0; $number < 10; print $number++ . ' ') {
    }
    return explode(' ', trim(ob_get_clean()));
}

function citiesStartingWithK(array $regions): array
{
    $matches = [];
    foreach ($regions as $region => $cities) {
        foreach ($cities as $city) {
            if (preg_match('/^к/iu', $city)) {
                $matches[$region][] = $city;
            }
        }
    }
    return $matches;
}

function transliterate(string $text): string
{
    return strtr($text, TRANSLITERATION);
}

function makeIdentifier(string $text): string
{
    $latin = preg_replace('/^\s+|\s+$/u', '', transliterate($text));
    return preg_replace('/\s+/u', '_', $latin);
}

function calculate(float $first, float $second, string $operation): float
{
    return match ($operation) {
        'add' => $first + $second,
        'subtract' => $first - $second,
        'multiply' => $first * $second,
        'divide' => $second == 0 ? throw new DomainException('На ноль делить нельзя.') : $first / $second,
        default => throw new DomainException('Выберите действие калькулятора.'),
    };
}

function displayNumber(float $number): string
{
    if (!is_finite($number)) {
        throw new DomainException('Результат выходит за допустимый диапазон.');
    }
    return $number == 0 ? '0' : sprintf('%.15g', $number);
}

function saveUpload(array $file): array
{
    [$name, $size, $mime, $temporary] = validateUpload($file);
    $directory = dirname(__DIR__) . '/uploads';
    if (!is_dir($directory) && !@mkdir($directory, 0750) && !is_dir($directory)) {
        throw new RuntimeException('Не удалось создать папку для загрузок.');
    }
    if (!is_writable($directory)) {
        throw new RuntimeException('Сервер не может записать файл в папку загрузок.');
    }
    $destination = $directory . '/' . bin2hex(random_bytes(16)) . '.bin';
    if (!@move_uploaded_file($temporary, $destination)) {
        throw new RuntimeException('Не удалось сохранить файл.');
    }

    $formattedSize = $size < 1024
        ? $size . ' Б'
        : number_format($size / 1024, 1, ',', ' ') . ' КБ';
    return ['value' => 'Файл загружен', 'detail' => "$name · $formattedSize · $mime"];
}

function processTool(string $tool, array $data, array $files): array
{
    try {
        switch ($tool) {
            case 'power':
                $base = readNumber(field($data, 'base'), 'Число');
                $exponent = readExponent(field($data, 'exponent'));
                return ['value' => displayNumber(power($base, $exponent))];
            case 'time':
                return ['value' => currentTime(), 'detail' => 'Москва'];
            case 'transliteration':
            case 'identifier':
                $text = readText(field($data, 'text'));
                $result = $tool === 'identifier' ? makeIdentifier($text) : transliterate($text);
                if (!preg_match('/\S/u', $result)) {
                    throw new DomainException('В тексте нет символов для результата.');
                }
                return ['value' => $result];
            case 'calculator':
                $first = readNumber(field($data, 'first'), 'Первое число');
                $second = readNumber(field($data, 'second'), 'Второе число');
                $operation = field($data, 'operation');
                $value = displayNumber(calculate($first, $second, $operation));
                $right = $second < 0 ? '(' . displayNumber($second) . ')' : displayNumber($second);
                return [
                    'value' => $value,
                    'detail' => displayNumber($first) . ' ' . OPERATIONS[$operation][0] . ' ' . $right . ' =',
                ];
            case 'upload':
                return saveUpload($files['file'] ?? []);
            default:
                throw new DomainException('Инструмент не найден.');
        }
    } catch (DomainException $error) {
        return ['error' => $error->getMessage(), 'status' => 422];
    } catch (RuntimeException $error) {
        return ['error' => $error->getMessage(), 'status' => 500];
    }
}

function requestTool(): string
{
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > UPLOAD_LIMIT) {
        return 'upload';
    }
    return field($_POST, 'tool');
}

function postResult(string $tool): array
{
    if ($tool === 'upload' && empty($_POST) && empty($_FILES)) {
        return ['error' => 'Размер файла превышает 2 МБ.', 'status' => 413];
    }
    return processTool($tool, $_POST, $_FILES);
}
