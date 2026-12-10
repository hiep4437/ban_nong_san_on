<?php
/**
 * Oracle Database configuration & PDO_ODBC connection helper.
 * Connects to Oracle PDB FREEPDB1 with schema raucu.
 */

declare(strict_types=1);

define('DB_DRIVER', 'Oracle in OraDB23Home1');
define('DB_HOST', 'localhost');
define('DB_PORT', '1521');
define('DB_SERVICE', 'FREEPDB1');
define('DB_USER', 'nongsan');
define('DB_PASS', '1234');
// define('DB_USER', 'blt_bannongsan');
// define('DB_PASS', '4437');

/**
 * Returns a shared PDO connection to Oracle via ODBC (UTF-8).
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!extension_loaded('pdo_odbc')) {
        throw new RuntimeException(
            'PHP extension pdo_odbc chưa được bật. Hãy bật extension=pdo_odbc trong D:\\xampp\\php\\php.ini hoặc chạy bằng start-server.bat.'
        );
    }

    putenv('NLS_LANG=AMERICAN_AMERICA.AL32UTF8');
    $_ENV['NLS_LANG'] = 'AMERICAN_AMERICA.AL32UTF8';

    $dbq = sprintf('//%s:%s/%s', DB_HOST, DB_PORT, DB_SERVICE);
    $dsn = sprintf(
        'odbc:Driver={%s};Dbq=%s;Uid=%s;Pwd=%s;',
        DB_DRIVER,
        $dbq,
        DB_USER,
        DB_PASS
    );

    $pdo = new PDO($dsn, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_CASE               => PDO::CASE_UPPER,
    ]);

    $pdo->exec("ALTER SESSION SET NLS_DATE_FORMAT = 'YYYY-MM-DD'");
    $pdo->exec("ALTER SESSION SET NLS_TIMESTAMP_FORMAT = 'YYYY-MM-DD HH24:MI:SS'");

    return $pdo;
}

/**
 * Returns the identity sequence name for a given table (cached per request).
 */
function db_identity_sequence(PDO $pdo, string $table): string
{
    static $seqMap = null;
    if ($seqMap === null) {
        $seqMap = [];
        $stmt = $pdo->query('SELECT TABLE_NAME, SEQUENCE_NAME FROM USER_TAB_IDENTITY_COLS');
        foreach ($stmt->fetchAll() as $row) {
            $seqMap[strtoupper($row['TABLE_NAME'])] = $row['SEQUENCE_NAME'];
        }
    }

    $key = strtoupper($table);
    if (!isset($seqMap[$key])) {
        throw new RuntimeException("Không tìm thấy identity sequence cho bảng {$key}");
    }
    return $seqMap[$key];
}

/**
 * Repairs an identity sequence after importing/restoring Oracle data.
 *
 * This is an administrative operation and must not run during normal web
 * requests because ALTER TABLE requires a TM lock on the table. Run the
 * migration in database/migrations when a data import/restore requires it.
 *
 * USER_SEQUENCES.LAST_NUMBER is the end of the cached range, not necessarily
 * the value that will be returned by the next sequence call. Checking it can
 * therefore miss a collision with an existing ID.
 */
function db_sync_identity_sequence_if_needed(PDO $pdo, string $table): void
{
    $tableName = strtoupper($table);
    static $synced = [];
    if (isset($synced[$tableName])) {
        return;
    }

    $sequenceName = db_identity_sequence($pdo, $tableName);

    // The identity sequence name is resolved above to ensure the table really
    // has an identity column. Oracle then advances the identity past MAX(ID).
    // This also handles cached sequence values that are not reflected by
    // USER_SEQUENCES.LAST_NUMBER.
    $pdo->exec(
        'ALTER TABLE "' . $tableName .
        '" MODIFY ID GENERATED AS IDENTITY (START WITH LIMIT VALUE)'
    );
    $synced[$tableName] = true;
}

/**
 * Fetches CURRVAL of the table's identity sequence immediately after an INSERT in the same session.
 */
function db_last_insert_id(PDO $pdo, string $table): int
{
    $seq = db_identity_sequence($pdo, $table);
    $sql = sprintf('SELECT "%s"."%s".CURRVAL FROM DUAL', strtoupper(DB_USER), $seq);
    return (int)$pdo->query($sql)->fetchColumn();
}

/**
 * Executes a callback inside an Oracle DB transaction.
 */
function db_transaction(callable $fn)
{
    $pdo = db();
    $started = !$pdo->inTransaction();
    if ($started) {
        $pdo->beginTransaction();
    }
    try {
        $result = $fn($pdo);
        if ($started && $pdo->inTransaction()) {
            $pdo->commit();
        }
        return $result;
    } catch (Throwable $e) {
        if ($started && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
