<?php
/**
 * La configuration de base de votre installation WordPress.
 *
 * Ce fichier contient les réglages de configuration suivants : réglages MySQL,
 * préfixe de table, clés secrètes, langue utilisée, et ABSPATH.
 * Vous pouvez en savoir plus à leur sujet en allant sur
 * {@link https://fr.wordpress.org/support/article/editing-wp-config-php/ Modifier
 * wp-config.php}. C’est votre hébergeur qui doit vous donner vos
 * codes MySQL.
 *
 * Ce fichier est utilisé par le script de création de wp-config.php pendant
 * le processus d’installation. Vous n’avez pas à utiliser le site web, vous
 * pouvez simplement renommer ce fichier en "wp-config.php" et remplir les
 * valeurs.
 *
 * @link https://fr.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Réglages MySQL - Votre hébergeur doit vous fournir ces informations. ** //
/** Nom de la base de données de WordPress. */
define( 'DB_NAME', 'myresto' );

/** Utilisateur de la base de données MySQL. */
define( 'DB_USER', 'root' );

/** Mot de passe de la base de données MySQL. */
define( 'DB_PASSWORD', '' );

/** Adresse de l’hébergement MySQL. */
define( 'DB_HOST', 'localhost' );

/** Jeu de caractères à utiliser par la base de données lors de la création des tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Type de collation de la base de données.
  * N’y touchez que si vous savez ce que vous faites.
  */
define('DB_COLLATE', '');

/**#@+
 * Clés uniques d’authentification et salage.
 *
 * Remplacez les valeurs par défaut par des phrases uniques !
 * Vous pouvez générer des phrases aléatoires en utilisant
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ le service de clés secrètes de WordPress.org}.
 * Vous pouvez modifier ces phrases à n’importe quel moment, afin d’invalider tous les cookies existants.
 * Cela forcera également tous les utilisateurs à se reconnecter.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'ckrQe(E-Ok[uqf43m@U2UlU.ZzLTZ!X}p+ta=V~U.m>Pd-,YmJ*4yA@B 8LOW}WS' );
define( 'SECURE_AUTH_KEY',  '!L?y?.9$0=0&~mCnZaX_&0pm^$J]{yef-}`;avk=2P:kt8V-B@<CA}1ak1Fe`5S%' );
define( 'LOGGED_IN_KEY',    'B)LSxfx+;Ng-/PH>yeT0d[<Ct,k,,$Ec)?TZWP|VVjxF(5mU}0!2swQlKB|w`4}r' );
define( 'NONCE_KEY',        'G$6hZ)`%v4|ZB|dtZWI<o<~FBnwE}1}@pi_h]{v3ET^87kC):&6AM|wCWsVV8;]q' );
define( 'AUTH_SALT',        '`&M*[Xrjk>QtL1s6)j*7#gqmT2j;phRaZwc$#x0:Jb:HC7 2Y2$L.Afb-p`vrYTH' );
define( 'SECURE_AUTH_SALT', 'Ny+^Xs/vmu#jna[jbVgbFy,a6tP_.YD:nq? K8`qyW6d@3;PTE,RY^>,Twq~!K-%' );
define( 'LOGGED_IN_SALT',   '|TMQJ9t$5@E4 fNj$/vD|4xO#_GV1X1nFa)#b7AGPF8Qy<_#TOI5--Z3{?<LLX N' );
define( 'NONCE_SALT',       '=8tgyhy@)~n d7&=Qa6lUqoq**(qz}UjCvp(/ZDHG6;|!K^^lbIh746,yaC =zz5' );
/**#@-*/

/**
 * Préfixe de base de données pour les tables de WordPress.
 *
 * Vous pouvez installer plusieurs WordPress sur une seule base de données
 * si vous leur donnez chacune un préfixe unique.
 * N’utilisez que des chiffres, des lettres non-accentuées, et des caractères soulignés !
 */
$table_prefix = 'wp_';

/**
 * Pour les développeurs et développeuses : le mode déboguage de WordPress.
 *
 * En passant la valeur suivante à "true", vous activez l’affichage des
 * notifications d’erreurs pendant vos essais.
 * Il est fortement recommandé que les développeurs et développeuses d’extensions et
 * de thèmes se servent de WP_DEBUG dans leur environnement de
 * développement.
 *
 * Pour plus d’information sur les autres constantes qui peuvent être utilisées
 * pour le déboguage, rendez-vous sur la documentation.
 *
 * @link https://fr.wordpress.org/support/article/debugging-in-wordpress/
 */
define('WP_DEBUG', false);

/* C’est tout, ne touchez pas à ce qui suit ! Bonne publication. */

/** Chemin absolu vers le dossier de WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Réglage des variables de WordPress et de ses fichiers inclus. */
require_once(ABSPATH . 'wp-settings.php');
