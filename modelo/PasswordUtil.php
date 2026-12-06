<?php
declare(strict_types=1);

/**
 * Utilidad para hashear y verificar contraseñas.
 * Genera hashes bcrypt (password_hash) para nuevas cuentas y cambios de clave,
 * manteniendo compatibilidad con cuentas previas SHA-256 + salt y legacy.
 */
class PasswordUtil
{
    /** Genera un salt aleatorio de 16 bytes en hex (32 caracteres). */
    public static function generarSalt(): string
    {
        return bin2hex(random_bytes(16));
    }

    /** Genera un hash adaptativo bcrypt para nuevas contraseñas. */
    public static function hashSeguro(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    /** Hashea salt + password con SHA-256 (compatibilidad con cuentas anteriores). */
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
        if (self::esHashAdaptativo($storedPassword)) {
            return password_verify($input, $storedPassword);
        }
        if (self::esLegacy($storedSalt, $storedPassword)) {
            return hash_equals($storedPassword, $input);
        }
        return hash_equals(strtolower($storedPassword), self::hash($input, $storedSalt));
    }

    /** true si la cuenta todavía usa texto plano (necesita migración). */
    public static function esLegacy(?string $storedSalt, ?string $storedPassword = null): bool
    {
        return ($storedSalt === null || $storedSalt === '') && !self::esHashAdaptativo($storedPassword);
    }

    /** true si el hash almacenado no es bcrypt actual o requiere rehash. */
    public static function necesitaRehash(?string $storedPassword): bool
    {
        if (!self::esHashAdaptativo($storedPassword)) {
            return true;
        }
        return password_needs_rehash((string) $storedPassword, PASSWORD_BCRYPT);
    }

    private static function esHashAdaptativo(?string $hash): bool
    {
        return $hash !== null && is_string(password_get_info($hash)['algo']);
    }
}
