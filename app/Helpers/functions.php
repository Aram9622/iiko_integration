<?php

if (!function_exists('repeatCallback')) {
  function repeatCallback(int $n, callable $callback): void
  {
    for ($i = 0; $i < $n; $i++) {
      $callback();
    }
  }
}

if (!function_exists('b2pSignature')) {
  function b2pSignature(string $signature, array $params = []): string
  {
    $signature = decrypt($signature);

    return base64_encode(md5(implode('', $params) . $signature));
  }
}

if (!function_exists('toUnitCurrency')) {
  function toUnitCurrency(float | int $price): int
  {
    return ceil(round($price, 2) * 100);
  }
}

if (!function_exists('maskString')) {
  function maskString($string, $visibleCount = 4, $starCount = 4) {
    # Получаем длину исходной строки
    $length = strlen($string);

    # Проверяем, достаточно ли длинна строки для скрытия символов
    if ($length <= ($visibleCount * 2)) {
        # Если строка слишком короткая, возвращаем ее без изменений
        return $string;
    }

    # Извлекаем видимые символы с начала и конца строки
    $start = substr($string, 0, $visibleCount);
    $end = substr($string, -$visibleCount);

    # Создаем строку из звездочек заданной длины
    $stars = str_repeat('*', $starCount);

    # Собираем и возвращаем результат
    return $start . $stars . $end;
  }
}
