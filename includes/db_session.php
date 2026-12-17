<?php
// Stores PHP sessions in the `sessions` table instead of files.
// Used on Vercel (see api/index.php), where each request may run on a different server.

class DbSessionHandler implements SessionHandlerInterface
{
    private $con;

    public function __construct($con)
    {
        $this->con = $con;
    }

    public function open($path, $name): bool
    {
        mysqli_query($this->con, 'CREATE TABLE IF NOT EXISTS sessions (
            id         VARCHAR(128) NOT NULL PRIMARY KEY,
            data       MEDIUMTEXT   NOT NULL,
            updated_at INT UNSIGNED NOT NULL,
            INDEX (updated_at)
        )');
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read($id): string|false
    {
        $stmt = mysqli_prepare($this->con, 'SELECT data FROM sessions WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 's', $id);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return $row ? $row['data'] : '';
    }

    public function write($id, $data): bool
    {
        $now = time();
        $stmt = mysqli_prepare($this->con, 'REPLACE INTO sessions (id, data, updated_at) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'ssi', $id, $data, $now);
        return mysqli_stmt_execute($stmt);
    }

    public function destroy($id): bool
    {
        $stmt = mysqli_prepare($this->con, 'DELETE FROM sessions WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 's', $id);
        return mysqli_stmt_execute($stmt);
    }

    public function gc($max_lifetime): int|false
    {
        $cutoff = time() - $max_lifetime;
        $stmt = mysqli_prepare($this->con, 'DELETE FROM sessions WHERE updated_at < ?');
        mysqli_stmt_bind_param($stmt, 'i', $cutoff);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt);
    }
}

function db_session_register($con)
{
    session_set_save_handler(new DbSessionHandler($con), true);
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
        ini_set('session.cookie_secure', '1');
    }
}
