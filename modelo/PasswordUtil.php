<?php
declare(strict_types=1);

/**
 * Utilidad para hashear contraseñas con SHA-256 + salt aleatorio de 16 bytes.
 * Mantiene compatibilidad exacta con cuentas creadas en la versión Java/JSP
 * y con cuentas legacy en texto plano (password_salt = NULL).
 */
class PasswordUtil
{
    /** Genera un salt aleatorio de 16 bytes en hex (32 caracteres). */
    public static function generarSalt(): string
    {
        return bin2hex(random_bytes(16));
    }

    /** Hashea salt + password con SHA-256 y devuelve 64 caracteres hex. */
    public static function hash(?string $password, ?string $salt): string
    {
        $password = $password ?? '';
        $salt     = $salt ?? '';
        return hash('sha256', $salt . $password);
    }

    /** Verifica la contraseña contra lo almacenado en BD. */
    public static function verificar(?string $input, ?string $storedPassword, ?string $storedSalt): bool
    {
        if ($input === null || $storedPassword === null) {
            return false;
        }
        if (self::esLegacy($storedSalt, $storedPassword)) {
            return hash_equals($storedPassword, $input);
        }
        if (self::esHashAdaptativo($storedPassword)) {
            return password_verify($input, $storedPassword);
        }
        return hash_equals(strtolower($storedPassword), self::hash($input, $storedSalt));
    }

    /** true si la cuenta todavía usa texto plano (necesita migración). */
    public static function esLegacy(?string $storedSalt, ?string $storedPassword = null): bool
    {
        return ($storedSalt === null || $storedSalt === '') && !self::esHashAdaptativo($storedPassword);
    }

    private static function esHashAdaptativo(?string $hash): bool
    {
        return $hash !== null && is_string(password_get_info($hash)['algo']);
    }
}
