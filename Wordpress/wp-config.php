<?php

/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки MySQL
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'wordpress' );

/** Имя пользователя базы данных */
define( 'DB_USER', 'root' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', '' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '2ZIwB$mqU?Zb;ef/}V-(Hg7rZ&NijOIl=<eK$l0.u-Rp.@;_Gp:EC4%!?`y68N( ' );
define( 'SECURE_AUTH_KEY',  'U|,I7)CN (.h-=@6,,8a8%ENhy_)-x6+@uo4iJn_20yz`-Hyv;%ogbpX<Cm6m+:Y' );
define( 'LOGGED_IN_KEY',    'qY7(`<O=r*^WR6DV(]uMN8e96PreaUSu<?!0k)#QH5m%E,j{N*lWTt 0goG?4B?7' );
define( 'NONCE_KEY',        'x:,t4n5q:wD6_YN/7QZ1!F8Ep&>*L3Mxd:}%&RB9!vy@6y?T4_2Mtk#3CTN`7b`W' );
define( 'AUTH_SALT',        ';yzEJk.Tc`t1M9%~7L:2z|w^l<J2}cJSS!Q+;O/0pT5T}So[k!x,S~sfXze$,FT9' );
define( 'SECURE_AUTH_SALT', 'yDZIDG]uWI1R_F-rAq2LyihO#!)=i}@y/sQYC&#$wh!zM!wAD&{ZDr`fcBzN1y[.' );
define( 'LOGGED_IN_SALT',   'bO<Pm}K&l|nJ$8nnr.-OS8w?XLk62`@e-*Xx?s;cUwy/}!<gD#%5a9y.wgaj=V%1' );
define( 'NONCE_SALT',       'f73.G#~M)+OPhEG/X%-VNrvdzTUrFH9^R}b=H1(>TCc(M860iH2+p7N9Z|GG1Uj}' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
