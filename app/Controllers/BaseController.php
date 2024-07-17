<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * incomingrequest
     *
     * @var mixed
     */
    protected $incomingrequest;

    /**
     * session
     *
     * @var mixed
     */
    protected $session = null;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();

        //--------------------------------------
        // Load session
        //--------------------------------------
        $this->session = \Config\Services::session();

        //--------------------------------------
        // Load use CodeIgniter\HTTP\IncomingRequest
        //--------------------------------------
        $this->incomingrequest = \Config\Services::request();

        //--------------------------------------
        // Load customs helpers
        //--------------------------------------
        helper(['language', 'paginator', 'randomhash', 'jsondb', 'checkjsonstring', 'regularexpression', 'ldap', 'securestring', 'rotatinglog', 'appversion','dirmemory']);

        //Autoriser plus de mémoire
        ini_set('memory_limit', '1024M'); //vous pouvez utiliser 1G
    }

    /**
     * check_loggin
     * 
     * Vérifie si vous êtes authentifié
     *
     * @return mixed
     */
    public function check_loggin()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

        if ($this->session->has('logged_in') === true && $this->session->get('logged_in') === true) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * logout_account
     * 
     * Pour déconnecter l'utilisateur
     *
     * @return mixed
     */
    public function logout_account()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '(  )');

        //Pour déconnecter du CAS
        if ($this->session->has('logged_cas') === true) {
            return redirect()->to('home/set_loggin?logout=');
        }

        //déconnexion
        $this->session->destroy();
        //return redirect()->to('home/index');
        return redirect()->route('home_index');
    }
}
