<?php

declare(strict_types=1);

$escape = static fn($value): string =>
    htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GiftMe — Расчёт стоимости</title>
</head>
<body>

    <h1>GiftMe — Расчёт стоимости</h1>

    <h2>Результат расчёта</h2>

    <p>Количество: <?= $escape($result['quantity']) ?></p>
    <p>Цена: <?= $escape($result['price']) ?> коп.</p>
    <p>Промежуточная стоимость: <?= $escape($result['subtotal']) ?> коп.</p>
    <p>Скидка: <?= $escape($result['discount']) ?>%</p>
    <p>Размер скидки: <?= $escape($result['discount_amount']) ?> коп.</p>

    <h2>
        Итого: <?= $escape($result['total']) ?>
        <?= $escape($result['currency']) ?> (в копейках)
    </h2>

</body>
</html>