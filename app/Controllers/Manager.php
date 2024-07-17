<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ManagerModel;
use CodeIgniter\HTTP\ResponseInterface;
use ReflectionClass;

class Manager extends BaseController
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
        if ($result === true && !empty($this->session) && $this->session->has('role') === true && (strtoupper($this->session->get('role')) == strtoupper('ADMIN') || strtoupper($this->session->get('role')) == strtoupper('USER'))) {
            $nameview = 'index';
            $typeaction = null;
            $resultsave = null;
            $this->show_managergenerique($nameview, $typeaction, $resultsave);
        } else {
            //return redirect()->to('home/index');
            return redirect()->route('home_index');
        }
    }

    /**
     * show_managergenerique
     * 
     * Vue générique pour affichier une page d'un utilisateur authentifié
     *
     * @param  mixed $nameview
     * @param  mixed $typeaction
     * @param  mixed $resultsave
     * @param  mixed $pageview
     * @param  mixed $pageviewsortby
     * @return mixed
     */
    public function show_managergenerique($nameview, $typeaction = null, $resultsave = null, $pageview = null, $pageviewsortby = null, $ascdesc = null)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $nameview . ', ' . $typeaction . ', ' . $resultsave . ', ' . $pageview . ', ' . $pageviewsortby . ', ' . $ascdesc . ' )');

        $result = $this->check_loggin();
        if ($result === true && !empty($this->session) && $this->session->has('role') === true) {

            //construction des paramètres pour la pagination
            $oReflectionClass = new ReflectionClass(__CLASS__);
            $nameclass = mb_strtolower($oReflectionClass->getShortName());
            $typeaction_link = (!empty($typeaction)) ? $typeaction : '-';
            $resultsave_link = (!empty($resultsave)) ? $resultsave : '-';
            $pageviewsortby_link = (!empty($pageviewsortby)) ? $pageviewsortby : '-';
            $ascdesc_link = (!empty($ascdesc)) ? $ascdesc : 'desc';
            $datapagination = [
                'linkPage_beforePage' => base_url() . $nameclass . '/' . __FUNCTION__ . '/' . $nameview . '/' . $typeaction_link . '/' . $resultsave_link . '/',
                'linkPage_afterPage' => '/' . $pageviewsortby_link . '/' . $ascdesc_link,
                'base_url' => base_url(),
                'nameclass' =>  $nameclass,
                'namemethod' =>  __FUNCTION__,
                'nameview' =>  $nameview,
                'typeaction' =>  $typeaction,
                'resultsave' =>  $resultsave,
                'page' =>  $pageview,
                'displaysortby' =>  $pageviewsortby,
                'ascdesc' =>  $ascdesc,
            ];

            //paramètres à envoyer
            $data = [
                'title' => 'manager',
                'basesession' => $this->session,
                'managercontroller' => $this,
                'idzonemaincontent' =>  $this->zonemaincontent,
                'idchargermaincontent' =>  $this->chargemaincontent,
                'typeaction' =>  $typeaction,
                'resultsave' =>  $resultsave,
                'datapagination' =>  $datapagination,
            ];

            $model = new ManagerModel();
            $nameview_secured = securestring($nameview);

            $pathviewfile = APPPATH . '/Views/content_manager/manager_' . $nameview_secured . '.php';
            if (file_exists($pathviewfile)) {
                echo view('templates/header', $data);
                echo view('content_manager/manager_' . $nameview_secured, $data);
                echo view('templates/footer', $data);
            } else {
                //return redirect()->to('home/index');
                return redirect()->route('home_index');
            }
        } else {
            //return redirect()->to('home/index');
            return redirect()->route('home_index');
        }
    }

    // #################
}
