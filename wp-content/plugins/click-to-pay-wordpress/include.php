<?php
/**
 * URL API платежного шлюза
 */

define('RBS_PAYMENT_NAME', 'ClickToPay By Whonox');

define('RBS_PROD_URL' , 'https://ipay.clictopay.com/payment/rest/');
define('RBS_TEST_URL' , 'https://test.clictopay.com/payment/rest/');

/**
 * Enregistrement
 */
define('LOGGING', true);


/**
 * Paramètres d'affichage
 */

// Заголовки в админке плагина [WooCommerce -> Настройки -> Оплата -> *Плагин*]
define('RBS_PAYMENT_TITLE_1', RBS_PAYMENT_NAME );
define('RBS_PAYMENT_TITLE_2', 'Configurer l acceptation des paiements électroniques via ' . RBS_PAYMENT_NAME);
