<?php return [
  'debug' => false,
  'database' => [
    'driver' => 'mariadb',
    'unix_socket' => '/run/mysqld/mysqld.sock',
    'database' => 'flarum',
    'username' => 'flarum',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'strict' => false,
    'engine' => 'InnoDB',
    'prefix_indexes' => true,
    // only limit web requests, not migrations, the scheduler or the queue
    'options' => PHP_SAPI === 'fpm-fcgi' ? [
      Pdo\Mysql::ATTR_INIT_COMMAND => 'SET SESSION max_statement_time=10',
    ] : [],
  ],
  'url' => 'https://discuss.grapheneos.org',
  'paths' => [
    'api' => 'api',
    'admin' => 'admin',
  ],
  'headers' => [
    'poweredByHeader' => false,
    'referrerPolicy' => 'same-origin',
  ],
];
