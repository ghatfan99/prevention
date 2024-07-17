<?php

use Config\App;

if (!function_exists('ldapAuthentification')) {
    function ldapAuthentification(string $user_login, string $user_password)
    {
        //parametres de configuration
        $app = new App();
        $admin_login = $app->ldap_adminlogin;
        $admin_password = $app->ldap_adminpassword;
        $host = $app->ldap_host;
        $port = (is_numeric($app->ldap_port)) ? intval($app->ldap_port) : $app->ldap_port;
        $ldap_version = $app->ldap_version;
        $dn = "uid=$admin_login,$app->ldap_basedn"; //good
        $dn2 = "cn=$admin_login,$app->ldap_basedn";
        $dn3 = $app->ldap_basedn;
        $dn_user = "uid=$user_login,$app->ldap_basedn";
        $filter = "(objectclass=*)";
        $attributes = array("cn");

        // Connexion au serveur LDAP
        $ldapconnect = @ldap_connect($host, $port) or die('Erreur : Impossible de se connecter au serveur LDAP !');
        //reglage des options
        if (ldap_set_option($ldapconnect, LDAP_OPT_PROTOCOL_VERSION, $ldap_version) === false) {
            log_message('error', 'Erreur : impossible d\'utiliser LDAP version ' . $ldap_version);
            return false;
        }
        //Authentification au serveur LDAP
        if ($ldapconnect) {
            $ldapbind = @ldap_bind($ldapconnect, $dn, $admin_password);
            // Vérification de l'authentification
            if ($ldapbind === false) {
                $ldapbind = @ldap_bind($ldapconnect, $dn2, $admin_password);
                if ($ldapbind === false) {
                    $ldapbind = @ldap_bind($ldapconnect, $dn3, $admin_password);
                    if ($ldapbind === false) {
                        log_message('error', 'Erreur : Authentification au serveur LDAP échouée !');
                        return false;
                    }
                }
            }
            //Recherche sur le serveur LDAP les infos du $user_login
            if (($ldapsearch = @ldap_search($ldapconnect, $dn_user, $filter, $attributes)) === false) { //good
                if (($ldapsearch = @ldap_search($ldapconnect, $app->ldap_basedn, "uid=$user_login")) === FALSE) {
                    log_message('error', 'Erreur : Impossible de recherche sur le serveur LDAP les infos du login !');
                    return false;
                }
            }
            //Lit toutes les entrées du résultat
            //$ldapgetentries = @ldap_get_entries($ldapconnect, $ldapsearch);

            //**********
            //Compte le nombre d'entrées après une recherche
            if (ldap_count_entries($ldapconnect, $ldapsearch) !== 1) {
                log_message('error', 'Erreur, l\'identifiant ' . $user_login . ' a été trouvé plusieurs fois !');
                return false;
            }
            //Retourne la première entrée
            if (($entry_id = ldap_first_entry($ldapconnect, $ldapsearch)) === false) {
                log_message('error', 'Erreur: l\'entrée du résultat de la recherche n\'a pas pu être récupérée');
                return false;
            }
            //Lit le DN de l'entrée
            if (($user_dn = ldap_get_dn($ldapconnect, $entry_id)) === false) {
                log_message('error', ('Erreur: le DN de l\'identifiant n\'a pas été trouvé !'));
                return false;
            }

            // L'utilisateur a été trouvé, verfification de son authentification au serveur LDAP
            if (($link_id = @ldap_bind($ldapconnect, $user_dn, $user_password)) === false) {
                log_message('error', ('Erreur: l\'identifiant et mot de passe ne concordent pas ' . $user_dn));
                return false;
            }

            //echo ('Authentifié avec succès' . $user_dn);
            //***********

            // déconnexion
            ldap_close($ldapconnect);
            //retour du resultat
            return true;
        }
        return false;
    }
}
