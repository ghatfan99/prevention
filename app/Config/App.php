<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Base Site URL
     * --------------------------------------------------------------------------
     *
     * URL to your CodeIgniter root. Typically, this will be your base URL,
     * WITH a trailing slash:
     *
     * E.g., http://example.com/
     */
    public string $baseURL = 'http://localhost/gscop-dev-framework/';

    /*
	|--------------------------------------------------------------------------
	| Base Site URL BACKEND API
	|--------------------------------------------------------------------------
	|
	| URL to your CodeIgniter root. Typically this will be your base URL,
	| WITH a trailing slash:
	|
	|	http://example.com/
	|   http://localhost/silabo/silose_backend
	|   https://silabo-dev.g-scop.grenoble-inp.fr/silose_backend/
	|   
	*/
    public $urlSiloseBackend = 'http://localhost/silabo/silose_backend';

    /*
	|--------------------------------------------------------------------------
	| APi_Key BACKEND API
	|--------------------------------------------------------------------------
	|
	| The api_key is given by backend silose app
	|  
	|
	*/
    public $api_key = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJub21faG9zdCI6IlBPLUdTQ09QLTY3OS5ncmVub2JsZS1pbnAubGFuIiwiYWRyZXNzZV9pcCI6Ijo6MSJ9.VfAYhqsHMd4ccKq5TJ_x_gT93IpQXQKaQjYyCQb3f_s';

    /*
	|--------------------------------------------------------------------------
	| ACCOUNT OF ADMINISTRATOR
	|--------------------------------------------------------------------------
	|
	| specify the algorithm to use to encrypt the password you have set for the administrator
	| ALGORITHM ACCEPTED: MD5, SHA1
	| The purpose is not to have a strong encryption of the password, but not to save it clearly
	|
	| WARNING: if your password is in clear, do not write anything between the sides in the variable $AlgorithmUsePasswordAdmin!
	*/
    public $userNameAdmin = 'admin';
    public $passwordAdmin = 'd033e22ae348aeb5660fc2140aec35850c4da997'; //default password is admin
    public $algorithmUsePasswordAdmin = 'SHA1'; //accepted MD5, SHA1

    /*
	|--------------------------------------------------------------------------
	| LDAP AUTHENTICATION
	|--------------------------------------------------------------------------
	|
	| LDAP authentication allows users to log in to the application if they have an entry in an LDAP directory.
	| SET : $ldap_start = true to allowed access by LDAP
	| SET : $ldap_start = false to deny access by LDAP. By default is true
	| $ldap_adminlogin = 'your_ldap_admin_login';           //your_ldap_admin_login
	| $ldap_adminpassword = 'your_ldap_admin_password';     //your_ldap_admin_password
	| $ldap_host = 'frontalannuaire2.inpg.fr';              //your_ldap_host
	| $ldap_port = '389';                                   //your_ldap_port
	| $ldap_version = '2';                                  //your_ldap_version
	| $ldap_basedn = "ou=people,ou=inpg,dc=agalan,dc=org";  //your_ldap_basedn
	|
	*/
    public $ldap_start = true;
    public $ldap_adminlogin = '';
    public $ldap_adminpassword = '';
    public $ldap_host = '';
    public $ldap_port = 389;
    public $ldap_version = '2';
    public $ldap_basedn = "ou=people,ou=inpg,dc=agalan,dc=org";

    /*
	|--------------------------------------------------------------------------
	| CAS AUTHENTICATION
	|--------------------------------------------------------------------------
	|
	| You can allow access without authentication to the application. in this case the user will have few accessible resources.
	| SET : $cas_start = true to allowed access by CAS By default is true
	| SET : $cas_start = false to deny access by CAS.
	| $cas_host = ''; the hostname of the CAS server
	| $cas_port = ''; the port the CAS server is running on
	| $cas_context = ''; the URI the CAS server is responding on
	| $cas_server_ca_cert_path =''; the path to certificate (PEM format) used to validate (SSL side) the https CAS ticket validation request
	|
	| For more information consult the source https://apereo.atlassian.net/wiki/spaces/CASC/pages/103252517/phpCAS
	|
	*/
    public $cas_start = true;               //true to allowed access by CAS or false to deny access by CAS. By default is true
    public $cas_host = 'cas-inp.grenet.fr'; //the hostname of the CAS server
    public $cas_port = '443';               //the port the CAS server is running on
    public $cas_context = '';               //the URI the CAS server is responding on
    public $cas_server_ca_cert_path = '';    // the path to certificate (PEM format) used to validate (SSL side) the https CAS ticket validation request

    /*
    | -------------------------------------------------------------
    | GESTIONNAIRE DES LOGS TOURNANTS
    | -------------------------------------------------------------
    | Le gestionnaire des logs permet de limiter la taille et la durée de vie des fichiers journaux (.log) se trouvant par defaut dans le dossier writable/logs
    | Lorsqu'il est activé ('activate' => 'yes') le contrôle est effectué à chaque connexion d'un utilisateur à son compte.
    | Il est paramétrable, il permet la suppression et/ou l'archivage des fichiers .log
    | ---> la rotation : Pour activer la suppression des fichiers .log mettre la valeur du champ "use_rotation" à yes ('use_rotation' => 'yes')
    | ---> la compression : Pour activer l'archivage des fichiers .log mettre la valeur du champ "use_compression" à yes ('use_compression' => 'yes')
    | 
    */
    public array $rotating_log = [
        'activate' => 'yes', // `Pour activer/désactiver la gestion des fichiers .log:`  yes (ou y) pour activer et no (ou n) pour désactiver.
        'rotation' => [
            'use_rotation' => 'yes', // `Pour activer/désactiver la suppression des fichiers .log:`  yes (ou y) pour activer  et no (ou n) pour désactiver.
            'log_daily_age' => 7, // `Pour fixer le nombre de jour d'ancienneté (age) des fichiers .log à supprimer:` 7 jours par défaut
            'log_max_size' => [
                'use_max_size' => 'no', // `Pour activer/désactiver la suppression des fichiers .log en fonction de leur taille:` yes (ou y) pour activer  et no (ou n) pour désactiver.
                'value_max_size_Mo' => 10, // `Pour fixer la taille maximale des fichiers .log à supprimer en Méga Octet` 10 Mo par défaut
            ],
        ],
        'compression' => [
            'use_compression' => 'no', // `Pour activer/désactiver l'archivage des fichiers .log:`  yes (ou y) pour activer  et no (ou n) pour désactiver.
            'log_dailay_age' => 7, // `Pour fixer le nombre de jour d'ancienneté (age) des fichiers .log à archiver:` 7 jours par défaut
            'log_max_size' => [
                'use_max_size' => 'no', // `Pour activer/désactiver l'archivage des fichier .log en fonction de leur taille:` yes (ou y) pour activer  et no (ou n) pour désactiver.
                'value_max_size_Mo' => 10, // `Pour fixer la taille maximale des fichiers .log à archiver en Méga Octet` 10 Mo par défaut
            ],
            'old_compression' => [
                'use_remove_max_size' => 'no', // `Pour activer/désactiver la suppression des anciennes archives (.zip) en fonction d'une taille maximale:`  yes (ou y) pour activer  et no (ou n) pour désactiver.
                'use_remove_daily_age' => 'yes', // `Pour activer/désactiver la suppression des anciennes archives (.zip) en fonction de leurs anciennetés (age):`  yes (ou y) pour activer  et no (ou n) pour désactiver.
                'value_max_size_Mo' => 100, // `Pour fixer la taille maximale des archives à supprimer en Méga Octet` 100 Mo par défaut
                'value_daily_age' => 90, // `Pour fixer le nombre de jour d'ancienneté (age) des archives` 90 jours par défaut
            ],
        ],
    ];

    /**
     * Allowed Hostnames in the Site URL other than the hostname in the baseURL.
     * If you want to accept multiple Hostnames, set this.
     *
     * E.g.,
     * When your site URL ($baseURL) is 'http://example.com/', and your site
     * also accepts 'http://media.example.com/' and 'http://accounts.example.com/':
     *     ['media.example.com', 'accounts.example.com']
     *
     * @var list<string>
     */
    public array $allowedHostnames = [];

    /**
     * --------------------------------------------------------------------------
     * Index File
     * --------------------------------------------------------------------------
     *
     * Typically, this will be your `index.php` file, unless you've renamed it to
     * something else. If you have configured your web server to remove this file
     * from your site URIs, set this variable to an empty string.
     */
    public string $indexPage = ''; //index.php

    /**
     * --------------------------------------------------------------------------
     * URI PROTOCOL
     * --------------------------------------------------------------------------
     *
     * This item determines which server global should be used to retrieve the
     * URI string. The default setting of 'REQUEST_URI' works for most servers.
     * If your links do not seem to work, try one of the other delicious flavors:
     *
     *  'REQUEST_URI': Uses $_SERVER['REQUEST_URI']
     * 'QUERY_STRING': Uses $_SERVER['QUERY_STRING']
     *    'PATH_INFO': Uses $_SERVER['PATH_INFO']
     *
     * WARNING: If you set this to 'PATH_INFO', URIs will always be URL-decoded!
     */
    public string $uriProtocol = 'REQUEST_URI';

    /*
    |--------------------------------------------------------------------------
    | Allowed URL Characters
    |--------------------------------------------------------------------------
    |
    | This lets you specify which characters are permitted within your URLs.
    | When someone tries to submit a URL with disallowed characters they will
    | get a warning message.
    |
    | As a security measure you are STRONGLY encouraged to restrict URLs to
    | as few characters as possible.
    |
    | By default, only these are allowed: `a-z 0-9~%.:_-`
    |
    | Set an empty string to allow all characters -- but only if you are insane.
    |
    | The configured value is actually a regular expression character group
    | and it will be used as: '/\A[<permittedURIChars>]+\z/iu'
    |
    | DO NOT CHANGE THIS UNLESS YOU FULLY UNDERSTAND THE REPERCUSSIONS!!
    |
    */
    public string $permittedURIChars = 'a-z 0-9~%.:_\-';

    /**
     * --------------------------------------------------------------------------
     * Default Locale
     * --------------------------------------------------------------------------
     *
     * The Locale roughly represents the language and location that your visitor
     * is viewing the site from. It affects the language strings and other
     * strings (like currency markers, numbers, etc), that your program
     * should run under for this request.
     */
    public string $defaultLocale = 'en';

    /**
     * --------------------------------------------------------------------------
     * Negotiate Locale
     * --------------------------------------------------------------------------
     *
     * If true, the current Request object will automatically determine the
     * language to use based on the value of the Accept-Language header.
     *
     * If false, no automatic detection will be performed.
     */
    public bool $negotiateLocale = false;

    /**
     * --------------------------------------------------------------------------
     * Supported Locales
     * --------------------------------------------------------------------------
     *
     * If $negotiateLocale is true, this array lists the locales supported
     * by the application in descending order of priority. If no match is
     * found, the first locale will be used.
     *
     * IncomingRequest::setLocale() also uses this list.
     *
     * @var list<string>
     */
    public array $supportedLocales = ['en'];

    /**
     * --------------------------------------------------------------------------
     * Application Timezone
     * --------------------------------------------------------------------------
     *
     * The default timezone that will be used in your application to display
     * dates with the date helper, and can be retrieved through app_timezone()
     *
     * @see https://www.php.net/manual/en/timezones.php for list of timezones
     *      supported by PHP.
     */
    public string $appTimezone = 'Europe/Paris'; //UTC

    /**
     * --------------------------------------------------------------------------
     * Default Character Set
     * --------------------------------------------------------------------------
     *
     * This determines which character set is used by default in various methods
     * that require a character set to be provided.
     *
     * @see http://php.net/htmlspecialchars for a list of supported charsets.
     */
    public string $charset = 'UTF-8';

    /**
     * --------------------------------------------------------------------------
     * Force Global Secure Requests
     * --------------------------------------------------------------------------
     *
     * If true, this will force every request made to this application to be
     * made via a secure connection (HTTPS). If the incoming request is not
     * secure, the user will be redirected to a secure version of the page
     * and the HTTP Strict Transport Security (HSTS) header will be set.
     */
    public bool $forceGlobalSecureRequests = false;

    /**
     * --------------------------------------------------------------------------
     * Reverse Proxy IPs
     * --------------------------------------------------------------------------
     *
     * If your server is behind a reverse proxy, you must whitelist the proxy
     * IP addresses from which CodeIgniter should trust headers such as
     * X-Forwarded-For or Client-IP in order to properly identify
     * the visitor's IP address.
     *
     * You need to set a proxy IP address or IP address with subnets and
     * the HTTP header for the client IP address.
     *
     * Here are some examples:
     *     [
     *         '10.0.1.200'     => 'X-Forwarded-For',
     *         '192.168.5.0/24' => 'X-Real-IP',
     *     ]
     *
     * @var array<string, string>
     */
    public array $proxyIPs = [];

    /**
     * --------------------------------------------------------------------------
     * Content Security Policy
     * --------------------------------------------------------------------------
     *
     * Enables the Response's Content Secure Policy to restrict the sources that
     * can be used for images, scripts, CSS files, audio, video, etc. If enabled,
     * the Response object will populate default values for the policy from the
     * `ContentSecurityPolicy.php` file. Controllers can always add to those
     * restrictions at run time.
     *
     * For a better understanding of CSP, see these documents:
     *
     * @see http://www.html5rocks.com/en/tutorials/security/content-security-policy/
     * @see http://www.w3.org/TR/CSP/
     */
    public bool $CSPEnabled = false;
}
