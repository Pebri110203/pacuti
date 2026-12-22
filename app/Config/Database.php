<?php

namespace Config;

use CodeIgniter\Database\Config;

/**
 * Database Configuration
 */
class Database extends Config
{
    /**
     * The directory that holds the Migrations and Seeds directories.
     */
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;

    /**
     * Lets you choose which connection group to use if no other is specified.
     */
    public string $defaultGroup = 'default';

    /**
     * The default database connection.
     *
     * @var array<string, mixed>
     */
    public array $default = [
        'DSN'          => '',
        'hostname'     => 'localhost',
        'username'     => '',
        'password'     => '',
        'database'     => '',
        'DBDriver'     => 'MySQLi',
        'DBPrefix'     => '',
        'pConnect'     => false,
        'DBDebug'      => (ENVIRONMENT !== 'production'),
        'charset'      => 'utf8mb4',
        'DBCollat'     => 'utf8mb4_general_ci',
        'swapPre'      => '',
        'encrypt'      => false,
        'compress'     => false,
        'strictOn'     => false,
        'failover'     => [],
        'port'         => 3306,
        'numberNative' => false,
        'foundRows'    => false,
        'dateFormat'   => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    //    /**
    //     * Sample database connection for SQLite3.
    //     *
    //     * @var array<string, mixed>
    //     */
    //    public array $default = [
    //        'database'    => 'database.db',
    //        'DBDriver'    => 'SQLite3',
    //        'DBPrefix'    => '',
    //        'DBDebug'     => true,
    //        'swapPre'     => '',
    //        'failover'    => [],
    //        'foreignKeys' => true,
    //        'busyTimeout' => 1000,
    //        'synchronous' => null,
    //        'dateFormat'  => [
    //            'date'     => 'Y-m-d',
    //            'datetime' => 'Y-m-d H:i:s',
    //            'time'     => 'H:i:s',
    //        ],
    //    ];

    //    /**
    //     * Sample database connection for Postgre.
    //     *
    //     * @var array<string, mixed>
    //     */
    //    public array $default = [
    //        'DSN'        => '',
    //        'hostname'   => 'localhost',
    //        'username'   => 'root',
    //        'password'   => 'root',
    //        'database'   => 'ci4',
    //        'schema'     => 'public',
    //        'DBDriver'   => 'Postgre',
    //        'DBPrefix'   => '',
    //        'pConnect'   => false,
    //        'DBDebug'    => true,
    //        'charset'    => 'utf8',
    //        'swapPre'    => '',
    //        'failover'   => [],
    //        'port'       => 5432,
    //        'dateFormat' => [
    //            'date'     => 'Y-m-d',
    //            'datetime' => 'Y-m-d H:i:s',
    //            'time'     => 'H:i:s',
    //        ],
    //    ];

    //    /**
    //     * Sample database connection for SQLSRV.
    //     *
    //     * @var array<string, mixed>
    //     */
    //    public array $default = [
    //        'DSN'        => '',
    //        'hostname'   => 'localhost',
    //        'username'   => 'root',
    //        'password'   => 'root',
    //        'database'   => 'ci4',
    //        'schema'     => 'dbo',
    //        'DBDriver'   => 'SQLSRV',
    //        'DBPrefix'   => '',
    //        'pConnect'   => false,
    //        'DBDebug'    => true,
    //        'charset'    => 'utf8',
    //        'swapPre'    => '',
    //        'encrypt'    => false,
    //        'failover'   => [],
    //        'port'       => 1433,
    //        'dateFormat' => [
    //            'date'     => 'Y-m-d',
    //            'datetime' => 'Y-m-d H:i:s',
    //            'time'     => 'H:i:s',
    //        ],
    //    ];

    //    /**
    //     * Sample database connection for OCI8.
    //     *
    //     * You may need the following environment variables:
    //     *   NLS_LANG                = 'AMERICAN_AMERICA.UTF8'
    //     *   NLS_DATE_FORMAT         = 'YYYY-MM-DD HH24:MI:SS'
    //     *   NLS_TIMESTAMP_FORMAT    = 'YYYY-MM-DD HH24:MI:SS'
    //     *   NLS_TIMESTAMP_TZ_FORMAT = 'YYYY-MM-DD HH24:MI:SS'
    //     *
    //     * @var array<string, mixed>
    //     */
    //    public array $default = [
    //        'DSN'        => 'localhost:1521/FREEPDB1',
    //        'username'   => 'root',
    //        'password'   => 'root',
    //        'DBDriver'   => 'OCI8',
    //        'DBPrefix'   => '',
    //        'pConnect'   => false,
    //        'DBDebug'    => true,
    //        'charset'    => 'AL32UTF8',
    //        'swapPre'    => '',
    //        'failover'   => [],
    //        'dateFormat' => [
    //            'date'     => 'Y-m-d',
    //            'datetime' => 'Y-m-d H:i:s',
    //            'time'     => 'H:i:s',
    //        ],
    //    ];

    /**
     * This database connection is used when running PHPUnit database tests.
     *
     * @var array<string, mixed>
     */
    public array $tests = [
        'DSN'         => '',
        'hostname'    => '127.0.0.1',
        'username'    => '',
        'password'    => '',
        'database'    => ':memory:',
        'DBDriver'    => 'SQLite3',
        'DBPrefix'    => 'db_',  // Needed to ensure we're working correctly with prefixes live. DO NOT REMOVE FOR CI DEVS
        'pConnect'    => false,
        'DBDebug'     => true,
        'charset'     => 'utf8',
        'DBCollat'    => '',
        'swapPre'     => '',
        'encrypt'     => false,
        'compress'    => false,
        'strictOn'    => true,
        'failover'    => [],
        'port'        => 3306,
        'foreignKeys' => true,
        'busyTimeout' => 1000,
        'synchronous' => null,
        'dateFormat'  => [
            'date'     => 'Y-m-d',
            'datetime' => 'Y-m-d H:i:s',
            'time'     => 'H:i:s',
        ],
    ];

    public function __construct()
    {
        parent::__construct();

        // Ensure that we always set the database group to 'tests' if
        // we are currently running an automated test suite, so that
        // we don't overwrite live data on accident.
        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
            return;
        }

        // Dukungan URL koneksi Railway / eksternal (MYSQL_URL atau DATABASE_URL)
        $dbUrl = '';
        foreach (['MYSQL_URL', 'MYSQL_PUBLIC_URL', 'DATABASE_URL'] as $urlVar) {
            $candidate = trim((string) ($this->readEnv($urlVar) ?? ''));
            if ($candidate !== '') {
                $dbUrl = $candidate;
                break;
            }
        }

        $hasCiEnv = static function (string $key): bool {
            return getenv('database.default.' . $key) !== false
                || isset($_ENV['database.default.' . $key])
                || isset($_SERVER['database.default.' . $key]);
        };

        if ($dbUrl !== '') {
            $parts = parse_url($dbUrl);
            if (is_array($parts)) {
                if (! $hasCiEnv('hostname') && ! empty($parts['host'])) {
                    $this->default['hostname'] = $parts['host'];
                }
                if (! $hasCiEnv('port') && ! empty($parts['port'])) {
                    $this->default['port'] = (int) $parts['port'];
                }
                if (! $hasCiEnv('username') && isset($parts['user'])) {
                    $this->default['username'] = rawurldecode($parts['user']);
                }
                if (! $hasCiEnv('password') && isset($parts['pass'])) {
                    $this->default['password'] = rawurldecode($parts['pass']);
                }
                if (! $hasCiEnv('database') && ! empty($parts['path'])) {
                    $this->default['database'] = ltrim($parts['path'], '/');
                }
            }
        }

        // Alias environment variable standar (Railway MySQL / TiDB Cloud / Docker)
        if (! $hasCiEnv('hostname')) {
            $host = $this->readEnv('DB_HOST') ?? $this->readEnv('MYSQLHOST');
            if ($host !== null && $host !== '') {
                $this->default['hostname'] = $host;
            }
        }
        if (! $hasCiEnv('port')) {
            $port = $this->readEnv('DB_PORT') ?? $this->readEnv('MYSQLPORT');
            if ($port !== null && $port !== '') {
                $this->default['port'] = (int) $port;
            }
        }
        if (! $hasCiEnv('database')) {
            $dbName = $this->readEnv('DB_DATABASE') ?? $this->readEnv('MYSQLDATABASE');
            if ($dbName !== null && $dbName !== '') {
                $this->default['database'] = $dbName;
            }
        }
        if (! $hasCiEnv('username')) {
            $dbUser = $this->readEnv('DB_USERNAME') ?? $this->readEnv('MYSQLUSER');
            if ($dbUser !== null && $dbUser !== '') {
                $this->default['username'] = $dbUser;
            }
        }
        if (! $hasCiEnv('password')) {
            $dbPass = $this->readEnv('DB_PASSWORD') ?? $this->readEnv('MYSQLPASSWORD');
            if ($dbPass !== null) {
                $this->default['password'] = $dbPass;
            }
        }
        if (! $hasCiEnv('DBDriver')) {
            $driver = $this->readEnv('DB_DRIVER');
            if ($driver !== null && $driver !== '') {
                $this->default['DBDriver'] = $driver;
            }
        }

        // Override DBDebug jika eksplisit diset lewat DB_DEBUG
        $dbDebug = $this->readEnv('DB_DEBUG');
        if ($dbDebug !== null && $dbDebug !== '') {
            $this->default['DBDebug'] = filter_var($dbDebug, FILTER_VALIDATE_BOOLEAN);
        }

        // Dukungan SSL/TLS MySQLi (wajib untuk TiDB Cloud / database cloud eksternal)
        $dbSsl = $this->readEnv('DB_SSL');
        if ($dbSsl !== null && $dbSsl !== '' && filter_var($dbSsl, FILTER_VALIDATE_BOOLEAN)) {
            $sslCa = trim((string) ($this->readEnv('DB_SSL_CA') ?? ''));
            if ($sslCa === '') {
                foreach (['/etc/ssl/certs/ca-certificates.crt', '/etc/pki/tls/certs/ca-bundle.crt'] as $candidateCa) {
                    if (is_file($candidateCa)) {
                        $sslCa = $candidateCa;
                        break;
                    }
                }
            }

            $sslVerifyEnv = $this->readEnv('DB_SSL_VERIFY');
            $sslVerify    = ($sslVerifyEnv !== null && $sslVerifyEnv !== '')
                ? filter_var($sslVerifyEnv, FILTER_VALIDATE_BOOLEAN)
                : ($sslCa !== '');

            $encrypt = ['ssl_verify' => $sslVerify];
            if ($sslCa !== '') {
                $encrypt['ssl_ca'] = $sslCa;
            }
            $this->default['encrypt'] = $encrypt;
        }
    }

    private function readEnv(string $key): ?string
    {
        $val = getenv($key);
        if ($val !== false) {
            return (string) $val;
        }
        if (array_key_exists($key, $_ENV)) {
            return (string) $_ENV[$key];
        }
        if (array_key_exists($key, $_SERVER)) {
            return (string) $_SERVER[$key];
        }
        return null;
    }
}
