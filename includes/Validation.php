<?php
declare(strict_types=1);
final class Validation
{
    public static function text(array $data, string $key, int $max, string $label, bool $required = false): string
    {
        $value = $data[$key] ?? '';
        if (!is_string($value)) { throw new InvalidArgumentException("$label debe contener texto."); }
        $value = trim($value);
        if (($required && $value === '') || mb_strlen($value) > $max) {
            throw new InvalidArgumentException("$label: " . ($required ? 'obligatorio, ' : '') . "máximo $max caracteres.");
        }
        return $value;
    }
    public static function code(array $data, string $key, int $max, string $label): string
    {
        $value = self::text($data, $key, $max, $label, true);
        if (!preg_match('/^[A-Za-z0-9-]+$/D', $value)) { throw new InvalidArgumentException("$label solo admite letras, números y guiones."); }
        return $value;
    }
    public static function decimal(array $data, string $key, string $label): ?string
    {
        $value = self::text($data, $key, 20, $label);
        if ($value === '') { return null; }
        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/D', $value)) { throw new InvalidArgumentException("$label debe ser cero o positivo, con hasta dos decimales."); }
        return $value;
    }
    public static function integer(array $data, string $key): ?int
    {
        $value = self::text($data, $key, 10, 'Total de ventas');
        if ($value === '') { return null; }
        $number = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]);
        if ($number === false) { throw new InvalidArgumentException('Total de ventas debe ser un entero positivo o cero.'); }
        return $number;
    }
    public static function date(array $data): string
    {
        $value = self::text($data, 'fecha_pub', 19, 'Fecha de publicación', true);
        $value = str_replace('T', ' ', $value);
        if (strlen($value) === 16) { $value .= ':00'; }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value);
        if (!$date || $date->format('Y-m-d H:i:s') !== $value || (int)$date->format('Y') < 1000) {
            throw new InvalidArgumentException('La fecha de publicación no es válida.');
        }
        return $value;
    }
}
