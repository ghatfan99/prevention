# G-SCOP FRAMEWORK

Le template << `G-SCOP Framework` >> est développée avec le framwork PHP codeigniter version 4.4.7.
C'est un modèle de template pour le développement des applications du laboratoire G-SCOP.

## INSTALLATION

Prérequis :

- Apache2 ou autre serveur web
- GIT
- PHP >= 7.4
- PostgreSQL >= 12
- Les extensions : `libcurl, initl, php-mbstring, php-ldap et php-gd `: php-ldap pour l'authentification des personnels par ldap et php-gd pour la génération des PDF

## FICHIERS PRINCIPAUX A CONFIGURER

Créer une copie de chacun de ces fichiers **.env-template** , public/**.htaccess-template**, app/Config/**App-template.php** et app/Config/**Database-template.php**

- **.env-template** créer une copie nommée `.env`
- app/Config/**App-template.php** créer une copie nommée app/Config/`App.php`
- app/Config/**Database-template.php** créer une copie nommée app/Config/`Database.php`
- public/**.htaccess-template** créer une copie nommée public/`.htaccess`

Puis personnaliser les fichiers **.env** , public/**.htaccess**, app/Config/**App.php** et app/Config/**Database.php** par des configurations qui conviennent à votre environnement.


## DANS LE FICHIER `.env`

l'information principale à préciser est le `CI_ENVIRONMENT`. Dans un environnement de production il faut définir sa valeur par **production**
CI_ENVIRONMENT = production

**ATTENTION:** Pour permettre l'authentification en environnement de développement (CI_ENVIRONMENT = development), le contrôle de l'authentification par LDAP est courcircuité afin de permettre l'accès à l'application pour un identifiant reconnu par l'application SILOSE.

**ATTENTION:** `Il est fortement exigé de définir l'environnement CI_ENVIRONMENT = production du fichier .env` lorsque l'application est déployée en production

## DANS LE FICHIER public/`.htaccess` (**.htaccess**)

l'information principale à préciser est le `RewriteBase`.

## DANS LE FICHIER app/Config/`App.php` (**App.php**)

les informations principales à renseigner sont:

##### BASE SITE URL

- `$baseURL` - pour le domaine utilisé exemple: https://localhost/new-app/

##### BASE SITE BACKEND API

- `$urlSiloseBackend` - pour la source des données à utiliser.

##### ACCOUNT OF ADMINISTRATOR compte de l'administrateur du site MISSIONS

- `$userNameAdmin` - le username par defaut est admin
- `$passwordAdmin` - le mot de passe par defaut est admin
- `$algorithmUsePasswordAdmin` - algorithme utilisé pour chiffrer le mot de passe. Ceux acceptés MD5, SHA1 le but étant de masquer le mot de passe dans le fichier et non d'avoir un fort chiffrage de mot de passe.

##### CAS AUTHENTICATION

L'authentification CAS permet aux utilisateurs de se connecter à l'application s'ils ont une entrée dans une Central Authentication Service. Les parametres à configurer sont:

- `$cas_host` = 'le nom d'hôte du serveur CAS';
- `$cas_port` = 'le port sur lequel le serveur CAS fonctionne';
- `$cas_context` = 'l'URI sur lequel le serveur CAS répond';
- `$cas_server_ca_cert_path` ='le chemin d'accès au certificat (format PEM) utilisé pour valider (côté SSL) la demande de validation du ticket CAS https';

##### LDAP AUTHENTICATION

L'authentification LDAP permet aux utilisateurs de se connecter à l'application s'ils ont une entrée dans un annuaire LDAP. Les parametres à configurer sont:

- `$ldap_start` = 'true or false' true pour autoriser l'accès par LDAP et false pour refuser l'accès par LDAP. la valeur Par défaut est true
- `$ldap_adminlogin` = 'votre identifiant d'administrateur LDAP'
- `$ldap_adminpassword` = 'votre mot de passe administrateur LDAP'
- `$ldap_host` = 'l'hôte'
- `$ldap_port` = 'le port'
- `$ldap_version` = 'la version'
- `$ldap_basedn` = 'le basedn'

##### GESTIONNAIRE DES LOGS TOURNANTS

- Par defaut les fichiers journaux (.log) sont sauvegardés dans le répertoire `writable/logs`
- Les fichiers de log sont effacés par defaut au bout de 7 jours
- Le contrôle est effectué à chaque connexion d'un utilisateur à l'application.
- Les parametres à configurer sont dans la variable `$rotating_log`

```
  `$rotating_log` = [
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
```

## DANS LE FICHIER app/Config/`Database.php` (**Database.php**)

Renseigner les informations des paramètres:

- `$default` - pour la base de données par defaut.

## CONFIGURATION DU SERVEUR

le repertoire **public** est celui à definir dans la directive <Directory "PATH-TO/public"> du fichier de configuration du serveur Apache. Dossier qui contient le fichier index d'entrée sur le site. Assurez-vous que le module de réécriture est activé (sur Apache: LoadModule rewrite_module modules/mod_rewrite.so)

## ACCORDER DES DROITS EN ECRITURE A DES REPERTOIRES

les repertoires:

- writable/TempMemory **TempMemory**
- writable/cache **cache**
- writable/debugbar **debugbar**
- writable/logs **logs**
- writable/session **session**
- writable/uploads **uploads**

doivent avoir les droits APACHE en écriture (droits utilisateur "www-data") (chown -R www-data:www-data /chemin-vers-mission/public/images/plans).



# CodeIgniter 4 Framework

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds the distributable version of the framework.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Contributing

We welcome contributions from the community.

Please read the [*Contributing to CodeIgniter*](https://github.com/codeigniter4/CodeIgniter4/blob/develop/CONTRIBUTING.md) section in the development repository.

## Server Requirements

PHP version 7.4 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> The end of life date for PHP 7.4 was November 28, 2022.
> The end of life date for PHP 8.0 was November 26, 2023.
> If you are still using PHP 7.4 or 8.0, you should upgrade immediately.
> The end of life date for PHP 8.1 will be November 25, 2024.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
