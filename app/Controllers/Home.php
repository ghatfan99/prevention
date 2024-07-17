<?php

namespace App\Controllers;

use App\Models\HomeModel;
use CodeIgniter\Config\Services;
use Config\App;
use phpCAS;

class Home extends BaseController
{
    private $chargemaincontent = null;
    private $zonemaincontent = null;

    /**
     * __construct
     * 
     * Constructeur
     *
     * @return void
     */
    function __construct()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

        //parent::__construct();
        $this->chargemaincontent = 'chargemaincontent';
        $this->zonemaincontent = 'zonemaincontent';
    }

    public function index()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

        $result = $this->check_loggin();
        if ($result === true && !empty($this->session) && $this->session->has('role') === true && strtoupper($this->session->get('role')) == strtoupper('ADMIN')) {
            return redirect()->to('manager/show_managergenerique/index/autoclick_add/default');
        } else if ($result === true && !empty($this->session) && $this->session->has('role') === true && strtoupper($this->session->get('role')) == strtoupper('USER')) {
            return redirect()->to('manager/show_managergenerique/index/autoclick_add/default');
        } else {
            return $this->authentication();
        }
    }

    /**
     * show_homegenerique
     * 
     * vue générique pour la page d'accueil
     *
     * @param  mixed $nameview
     * @param  mixed $typeaction
     * @param  mixed $resultsave
     * @return mixed
     */
    public function show_homegenerique($nameview, $typeaction = null, $resultsave = null)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $nameview . ', ' . $typeaction . ', ' . $resultsave . ' )');

        $data = [
            'title' => 'manager',
            'basesession' => $this->session,
            'homecontroller' => $this,
            'idzonemaincontent' =>  $this->zonemaincontent,
            'idchargermaincontent' =>  $this->chargemaincontent,
            'typeaction' =>  $typeaction,
            'resultsave' =>  $resultsave,
        ];

        $nameview_secured = securestring($nameview);

        $pathviewfile = APPPATH . '/Views/content_home/home_' . $nameview_secured . '.php';
        if (file_exists($pathviewfile)) {
            echo view('templates/header', $data);
            echo view('content_home/home_' . $nameview_secured, $data);
            echo view('templates/footer', $data);
        } else {
            return $this->authentication();
        }
    }


    /**
     * authentication
     * 
     * vue pour l'authentification
     *
     * @return mixed
     */
    public function authentication($errormessage = null)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $errormessage . ' )');

        if (!empty($this->session) && $this->session->has('logged_in') === true && $this->session->get('logged_in') === true) {
            //return redirect()->to('home/index');
            return redirect()->route('home_index');
        } else {
            $data = [
                'title' => 'bienvenue',
                'basesession' => $this->session,
                'homecontroller' => $this,
                'idzonemaincontent' =>  $this->zonemaincontent,
                'idchargermaincontent' =>  $this->chargemaincontent,
                'errormessage' => $errormessage,
            ];

            echo view('templates/header', $data);
            echo view('authentication', $data);
            echo view('templates/footer', $data);
        }
    }

    /**
     * error_authentication
     * 
     * vue des erreurs pour l'authentification
     *
     * @param  mixed $errormessage
     * @return mixed
     */
    public function error_authentication($errormessage)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $errormessage . ' )');

        if (!empty($this->session) && $this->session->has('logged_in') === true && $this->session->get('logged_in') === true) {
            return redirect()->to('home');
            //return redirect()->route('home_index');
        } else {
            return $this->authentication($errormessage);
        }
    }


    /**
     * set_CasAuthentification
     * 
     * définir les données pour l'authentification CAS SERVER
     *
     * @return mixed
     */
    public function set_CasAuthentification()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

        /**
         *   Example pour un simple cas 2.0 client
         *
         * PHP Version 5
         *
         * @file     example_simple.php
         * @category Authentication
         * @package  PhpCAS
         * @author   Joachim Fritschi <jfritschi@freenet.de>
         * @author   Adam Franco <afranco@middlebury.edu>
         * @license  http://www.apache.org/licenses/LICENSE-2.0  Apache License 2.0
         * @link     https://wiki.jasig.org/display/CASC/phpCAS
         */

        // Load the CAS librarie
        require_once ROOTPATH . 'app' . DIRECTORY_SEPARATOR . 'Libraries' . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

        //obtenir tous les paramètres
        $app = new App();
        $cas_start = trim($app->cas_start);
        $cas_host = trim($app->cas_host);
        $cas_port = (is_numeric(trim($app->cas_port))) ? intval(trim($app->cas_port)) : trim($app->cas_port);
        $cas_context = trim($app->cas_context);
        $cas_server_ca_cert_path = trim($app->cas_server_ca_cert_path);

        //détruire la session active
        $this->session->destroy();

        //Activer le débogage
        //phpCAS::setDebug(ROOTPATH . '/writable/logs/phpCAS.log');
        //phpCAS::setLogger();

        //Activez les messages d'erreur détaillés. Désactivez en production !
        phpCAS::setVerbose(true);

        //Initialiser phpCAS
        //phpCAS::client(CAS_VERSION_2_0, $cas_host, $cas_port, $cas_context, false, $this->session->driver);
        phpCAS::client(CAS_VERSION_2_0, $cas_host, $cas_port, $cas_context, base_url(), false, $this->session->driver);

        // Pour une utilisation en production, définissez le certificat CA qui est l'émetteur du certificat
        // sur le serveur CAS et décommentez la ligne ci-dessous
        if (trim($cas_server_ca_cert_path) != '') {
            phpCAS::setCasServerCACert($cas_server_ca_cert_path, true);
        } else {
            // Pour des tests rapides, vous pouvez désactiver la validation SSL du serveur CAS.
            // CE PARAMÈTRE N'EST PAS RECOMMANDÉ POUR LA PRODUCTION.
            // LA VALIDATION DU SERVEUR CAS EST CRUCIALE POUR LA SÉCURITÉ DU PROTOCOLE CAS !
            phpCAS::setNoCasServerValidation();
        }

        //phpCAS::setCasServerCACert($cas_server_ca_cert_path, true);

        // force CAS authentication
        phpCAS::forceAuthentication();

        // à cette étape, l'utilisateur a été authentifié par le serveur CAS
        // et le nom de connexion de l'utilisateur peuvent être lus avec phpCAS::getUser().

        //déconnectez-vous si vous le souhaitez
        if (isset($_REQUEST['logout'])) {
            phpCAS::logout(array('url' => urlencode(base_url())));
        }

        //Pour ce test, retourner simplement que l'authentification a réussi
        return phpCAS::getUser();
    }

    /**
     * index_cas
     * 
     * Vue des appels pour l'authentification CAS SERVER
     *
     * @param  mixed $identifiantUser
     * @return mixed
     */
    public function index_cas($identifiantUser)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $identifiantUser . ' )');

        //vérifier les données de l'utilisateur
        //Sécuriser la chaine
        $identifiant = securestring($identifiantUser);
        //définir une session pour l'utilisateur
        $cookie_name = ('mycookie_' . md5($identifiant) . 'CookiePhpCAS');
        if (isset($_COOKIE[$cookie_name]) && md5($identifiant . $_SERVER['REMOTE_ADDR']) == $_COOKIE[$cookie_name]) {
            //obtenir le contenu du fichier
            $source = md5($identifiant);
            $fichier_cree = getTempFilePath($source);
            if (file_exists($fichier_cree)) {
                $contentfile = file_get_contents($fichier_cree);
                if ($contentfile !== FALSE) {
                    $json = json_decode($contentfile, true);
                    if (
                        array_key_exists('id_user', $json) &&
                        array_key_exists('username', $json) &&
                        array_key_exists('email', $json) &&
                        array_key_exists('role', $json) &&
                        array_key_exists('name', $json) &&
                        array_key_exists('firstname', $json) &&
                        array_key_exists('logged_in', $json)
                    ) {
                        $this->session->set($json);
                    }
                }
                file_put_contents($fichier_cree, \json_encode(array()), LOCK_EX);
                deleteTempFile($source);
            }
        }
        //retourner le résulat
        return $this->authentication();
    }

    /**
     * set_loggin
     * 
     * traitement des modes d'authentification
     *
     * @return mixed
     */
    public function set_loggin()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

        //init
        $identifiant = '';
        $motdepasse = '';
        $id_userloggin = '';
        $mail_userloggin = '';
        $nom_userloggin = '';
        $prenom_userloggin = '';
        $role_userloggin = '';
        $log_csrf_token = '';
        $accesscas = '';
        $result_local = false;
        $test_csrftoke = false;
        $test_encrypt_motdepasse = false;
        $error_server = false;
        $error_server_message = '';
        $error_server_status = '';
        $test_adminaccountlocked = false;

        //recupération des paramètres envoyés par la methode POST
        if ($this->incomingrequest->getMethod() === 'post') {
            $identifiant = securestring($this->incomingrequest->getPost('identifiant'));
            $motdepasse = $this->incomingrequest->getPost('motdepasse');
            $log_csrf_token = ($this->incomingrequest->getPost('log_csrf_token') !== null && $this->incomingrequest->getPost('log_csrf_token') != '') ? securestring($this->incomingrequest->getPost('log_csrf_token')) : '';
            $accesscas = ($this->incomingrequest->getPost('accesscas') !== null && $this->incomingrequest->getPost('accesscas') != '') ? securestring($this->incomingrequest->getPost('accesscas')) : '';
        }

        //verification du log_csrf_token
        if ($log_csrf_token != '' && !is_null($log_csrf_token) && !empty($this->session) && $this->session->has('log_csrf_token') === true && $this->session->get('log_csrf_token') === $log_csrf_token) {
            $test_csrftoke = true;
        }

        //Traitement des différents modes d'authentification
        if (
            ($test_csrftoke == true && $accesscas != '' && !is_null($accesscas) && Services::checkCasAuthentication() === true && !empty($this->session) && $this->session->has('accesscas') === true && $this->session->get('accesscas') === $accesscas) ||
            (Services::checkCasAuthentication() === true && $this->incomingrequest->getMethod() === 'get')
        ) {
            //authentification par CAS SERVER
            log_message('debug', __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . " c'est une authentification par CAS SERVER ");

            $cas_userlogin = $this->set_CasAuthentification();
            if ($cas_userlogin !== null) {
                $test_csrftoke = true;
                $test_encrypt_motdepasse = true;
                $identifiant = $cas_userlogin;
                //init
                $id_userloggin = '';
                $mail_userloggin = '';
                $nom_userloggin = $cas_userlogin;
                $prenom_userloggin = '';
                $userright_administrateur_userloggin = '';
                $userright_gestionnaire_userloggin = '';
                $accountstatus_administrateur_userloggin = '';
                $accountstatus_gestionnaire_userloggin = '';
                $id_administrateur_userloggin = '';
                $id_gestionnaire_gestionnaire = '';
                $role_userloggin = 'user';
            }
        } else if ($test_csrftoke == true) {
            //authentification par l'identifiant admin et son password
            log_message('debug', __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . " c'est une authentification admin ");

            $app = new App();
            $test_loginadmin = (securestring($identifiant) == securestring($app->userNameAdmin)) ? true : false;
            $test_encrypt_motdepasse = (securestring($identifiant) == securestring($app->userNameAdmin) && !empty($app->algorithmUsePasswordAdmin) && strtoupper($app->algorithmUsePasswordAdmin) == strtoupper('MD5') && md5($motdepasse) == $app->passwordAdmin) ? true : $test_encrypt_motdepasse;
            $test_encrypt_motdepasse = (securestring($identifiant) == securestring($app->userNameAdmin) && !empty($app->algorithmUsePasswordAdmin) && strtoupper($app->algorithmUsePasswordAdmin) == strtoupper('SHA1') && sha1($motdepasse) == $app->passwordAdmin) ? true : $test_encrypt_motdepasse;
            $test_encrypt_motdepasse = (securestring($identifiant) == securestring($app->userNameAdmin) && empty($app->algorithmUsePasswordAdmin) && securestring($motdepasse) == securestring($app->passwordAdmin)) ? true : $test_encrypt_motdepasse;
            if ($test_encrypt_motdepasse == true) {
                //init
                $result_local = true;
                $id_userloggin = '';
                $mail_userloggin = '';
                $nom_userloggin = securestring($app->userNameAdmin);
                $prenom_userloggin = securestring($app->userNameAdmin);
                $role_userloggin = 'admin';
                $root_user = 'admin';
            } else {
                //authentification par LDAP
                log_message('debug', __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . " c'est une authentification LDAP ");

                /**
                 * Pour permettre l'authentification en environnement de développement, le contrôle de l'authentification par LDAP est courcircuité afin de permettre
                 * l'accès à l'application pour un identifiant reconnu par l'application SILOSE. 
                 * ATTENTION: Il est fortement exigé de définir l'environnement CI_ENVIRONMENT = production du fichier .env lorsque l'application est déployée en production
                 */
                $test_encrypt_motdepasse = (defined('ENVIRONMENT') && strtolower(ENVIRONMENT) == 'development') ? true : ldapAuthentification($identifiant, $motdepasse);
                $role_userloggin = 'user';
            }
        } //fin else if

        //chargement des données de l'utilisateur authentifié
        if (($role_userloggin == 'user' || $role_userloggin == 'admin') && $test_encrypt_motdepasse === true) {

            //obtenir les données de l'utilisateur s'il n'a pas le role admin
            $model = new HomeModel();
            if ($role_userloggin == 'user') {
                $output = $model->getUserLocal($identifiant, $motdepasse);
                $json = json_decode($output, true);
                if (!empty($json) && is_array($json)) {
                    if (count($json) == 1) {
                        foreach ($json as $key => $tbvalue) {
                            $tbvalue = json_decode(json_encode($tbvalue));
                            if (isset($tbvalue->id_personne)) {
                                $id_personne = $tbvalue->id_personne;
                                $tel_pro_portable = $tbvalue->info_prof->tel_pro_portable;
                                $mail_usage = $tbvalue->mail_usage;
                                $nom_usage = $tbvalue->nom_usage;
                                $prenom = $tbvalue->prenom;
                                //init
                                $result_local = true;
                                $id_userloggin = $id_personne;
                                $mail_userloggin = $mail_usage;
                                $nom_userloggin = $nom_usage;
                                $prenom_userloggin = $prenom;
                                //$role_userloggin = 'user';
                            } elseif (isset($tbvalue->status) && isset($tbvalue->message)) {
                                //erreur renvoyée par le serveur back-end
                                $error_server = true;
                                $error_server_message = $tbvalue->message;
                                $error_server_status = $tbvalue->status;
                            }
                        }
                    } else {
                        //erreur plusieurs personnes ont le même login utilisateur
                        $error_server = true;
                        $error_server_message = translate("plusieurspersoonesmemeidentifiantdanssilose");
                        $error_server_status = '';
                    }
                }
            }
        }

        //choix de la redirection après vérification des résultats
        if ($test_csrftoke == true && $test_encrypt_motdepasse === true && $result_local == true) {
            //cas où l'utilisateur a été identifié

            //appliquer la gestion des fichiers log
            log_tournants();

            //init
            $newdata = [
                'id_user'   => $id_userloggin, //doit être le même que id_personne dans /silose_backend/personnels 
                'username'  => $identifiant,
                'email'     => $mail_userloggin,
                'role'      => $role_userloggin,
                'name'      => $nom_userloggin,
                'firstname' => $prenom_userloggin,
                'logged_in' => TRUE,
            ];

            if (isset($root_user)) {
                $newdata['root_user'] = $root_user;
            }
            $this->session->set($newdata);

            if ($this->session->has('phpCAS') === true) {
                $newdataCAS = [
                    'logged_cas' => TRUE,
                ];
                $this->session->set($newdataCAS);
                $newdataUser = array_merge($newdata, $newdataCAS);
                //fixe le cookie
                setcookie(('mycookie_' . md5($identifiant) . 'CookiePhpCAS'), md5($identifiant . $_SERVER['REMOTE_ADDR']), (time() + 60 * 1), '/', '', false, false);
                //enregistrer la valeur sécurisée écrire dans un fichier
                $source = md5($identifiant);
                $fichier_cree = getTempFilePath($source);
                file_put_contents($fichier_cree, \json_encode($newdataUser), LOCK_EX);
                //redirection
                return redirect()->to('home/index_cas/' . $identifiant);
            }

            //redirection
            return redirect()->to('home/index');
        } else if ($result_local == true || (isset($test_loginadmin) && $test_loginadmin == true)) {
            //cas où le login ou le mot de passe est incorrecte
            return redirect()->to('home/error_authentication/loginoumotdepasseincorrect');
        } elseif ($error_server == true) {
            //cas ou le Silose_backend retourne un message d'erreur
            //fixe le cookie pour sauvegarder temporairement le message d'erreur
            setcookie('errorserver_message', $error_server_message, (time() + 60 * 1), '/', '', false, false);
            return redirect()->to('home/error_authentication/errorserver');
        } else {
            //pour tous les autres cas d'erreur
            return redirect()->to('home/error_authentication/loginoumotdepasseincorrect');
        }
    }

    /**
     * logout
     * 
     * vue pour la déconnexion
     *
     * @return mixed
     */
    public function logout()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

        //logout
        return $this->logout_account();
    }

    // #################
}
