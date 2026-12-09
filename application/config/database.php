
<?php
defined('BASEPATH') or exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$env_file = FCPATH . '.env';
if (!file_exists($env_file)) {
	show_error(
		'File .env tidak ditemukan. Silakan salin .env.example menjadi .env dan sesuaikan konfigurasi database.',
		500,
		'Konfigurasi Database'
	);
}

$env = parse_ini_file($env_file);

if ($env === FALSE) {
	show_error('File .env gagal dibaca.', 500);
}

$required_env = [
	'DB_HOST',
	'DB_PORT',
	'DB_NAME',
	'DB_USER',
	'DB_PASS'
];

foreach ($required_env as $key) {
	if (!array_key_exists($key, $env)) {
		show_error("Konfigurasi {$key} tidak ditemukan di file .env.", 500);
	}
}

$db['default'] = array(
	'dsn'          => '',
	'hostname'     => $env['DB_HOST'],
	'username'     => $env['DB_USER'],
	'password'     => $env['DB_PASS'],
	'database'     => $env['DB_NAME'],
	'dbdriver'     => 'postgre',
	'dbprefix'     => '',
	'pconnect'     => FALSE,
	'db_debug'     => (ENVIRONMENT !== 'production'),
	'cache_on'     => FALSE,
	'cachedir'     => '',
	'char_set'     => 'utf8',
	'dbcollat'     => 'utf8',
	'swap_pre'     => '',
	'schema'       => 'public',
	'encrypt'      => FALSE,
	'compress'     => FALSE,
	'stricton'     => FALSE,
	'failover'     => array(),
	'save_queries' => TRUE,
	'port' => (string) $env['DB_PORT'],
);
