<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\App;


/**
 * BaseModel
 * 
 * Classe mère partageant ses méthodes avec ses filles
 * 
 */
class BaseModel extends Model
{
    private $url_silose = null;
    private $api_key = null;
    private $PDO_PGSQL =  null;
    private $schema_database = null;
    private $DB_DEFAULT = null;

    /**
     * __construct
     * 
     * constructeur
     *
     * @return void
     */
    function __construct()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( )');

        //parent::__construct();

        //initialisation des parametres
        $app = new App();
        if (strlen(trim($app->urlSiloseBackend)) > 0) {
            $chaine = trim($app->urlSiloseBackend); //change on production environment on app config file
            $id_lastchar = strlen($chaine) - 1;
            $this->url_silose = ($chaine[$id_lastchar] == '/') ?  substr($chaine, 0, $id_lastchar) : $chaine;
        }
        if (strlen(trim($app->api_key)) > 0) {
            $this->api_key = $app->api_key;
        }

        /**
         * POUR UNE UTILISATION DES BASES DE DONNEES, LES LIGNES CI-DESSOUS PEUVENT ETRE DECOMMENTE
         */

        // //chargement des paramètres de connexion à la base de données
        // $obj =  Pdosql::singleton();
        // $this->PDO_PGSQL =  $obj->getPDOPGSQL(); //to use
        // $this->schema_database =  $obj->getSchemaPGSQL();

        // //chargement du tableau stockant les bons nom de table
        // $this->init_list_tablenamesource();

        // //connexion aux bases de données
        // $this->DB_DEFAULT = \Config\Database::connect('default');
    }

    /**
     * get_DB_DEFAULT
     * 
     * obtenir le connecteur à la base de donnée par defaut
     *
     * @return mixed
     */
    protected function get_DB_DEFAULT()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( )');

        return $this->DB_DEFAULT;
    }

    /**
     * get_PDO_PGSQL
     * 
     * obtenir le connecteur à la base de donnée POSTGRESQL
     *
     * @return mixed
     */
    protected function get_PDO_PGSQL()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( )');

        return $this->PDO_PGSQL;
    }

    /**
     * get_schema_database
     * 
     * obtenir le schema de la base de donnée POSTGRESQL (de mission)
     *
     * @return mixed
     */
    protected function get_schema_database()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( )');

        return $this->schema_database;
    }

    /**
     * setSiloseUrl
     * 
     * fixer le l'url de Silose
     *
     * @param  mixed $url
     * @return void
     */
    protected function setSiloseUrl(string $url)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $url . ' )');

        $this->url_silose = $url;
    }

    /**
     * getSiloseUrl
     * 
     * obtenir l'url de Silose
     *
     * @return string
     */
    protected function getSiloseUrl()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( )');

        return $this->url_silose;
    }

    /**
     * setApiKey
     * 
     * fixer l'Api Key de Silose
     *
     * @param string $api_key
     * @return void
     */
    protected function setApiKey(string $api_key)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $api_key . ' )');

        $this->api_key = $api_key;
    }

    /**
     * getApiKey
     * 
     * obtenir l'Api Key de Silose
     *
     * @return string
     */
    protected function getApiKey()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( )');

        return $this->api_key;
    }

    /**
     * checkIsEnvironmentProduction
     * 
     * vérifier si l'application est configuré en environnement de production
     *
     * @return bool
     */
    protected function checkIsEnvironmentProduction()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( )');

        return (defined('ENVIRONMENT') && strtolower(ENVIRONMENT) == 'production') ? true : false;
    }

    /**
     * getSignature
     * 
     * obtenir la signature d'une donnée
     *
     * @param  mixed $param
     * @return mixed
     */
    protected function getSignature($param)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . print_r($param, true) . ' )');

        $signature = $param;
        if (!empty($param)) {
            $signature = md5(print_r($param, true));
        }
        return $signature;
    }

    /**
     * get_file_extension
     * 
     * obtenir l'extension du nom du fichier passé en paramètre.
     * exemple: zip , pdf, jpeg...
     *
     * @param  mixed $file
     * @return string
     */
    protected function get_file_extension($file)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $file . ' )');

        return substr(strrchr($file, '.'), 1);
    }


    /**
     * checkInStringIsJsonArray
     * 
     * vérifier si une chaine est un tableau Json
     *
     * @param  mixed $string
     * @return mixed
     */
    protected function checkInStringIsJsonArray(&$string)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $string . ' )');

        return checkStringIsJsonArray($string); //helper
    }

    /**
     * checkInStringIsJsonArray
     * 
     * convertir une chaine en tableau Json
     *
     * @param  mixed &$string
     * @return mixed reference
     */
    protected function &convertInStringIsJsonArray(&$string)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $string . ' )');

        return convertStringInJsonArray($string); //helper
    }

    /**
     * getDataCURL
     * 
     * requete CURL par la méthode GET
     *
     * @param  mixed $url
     * @return mixed
     */
    protected function getDataCURL($url)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $url . ' )');

        //***** CURL *****/
        $api_key = $this->getApiKey();

        // create curl resource
        $ch = curl_init();
        // set url       
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('X-API-Key: ' . $api_key));
        // FALSE for don't do not check the certificate
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        //return the transfer as a string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // $output contains the output string
        $output = curl_exec($ch);
        // close curl resource to free up system resources
        curl_close($ch);
        return $output;
    }

    /**
     * putDataCURL
     * 
     * requete CURL par la méthode PUT
     *
     * @param  mixed $url
     * @param  mixed $parameters
     * @param  mixed $data
     * @return array
     */
    protected function putDataCURL($url, $parameters, $data)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $url . ', ' . print_r($parameters, true) . ', ' . print_r($data, true) . ' )');

        //***** CURL *****/
        //check data
        $data = (is_array($data)) ? http_build_query($data) : $data;
        // Add parameters to URL
        //$url_parameters = http_build_query($parameters);
        $url_parameters = '';
        $url .= '?' . $url_parameters;
        $api_key = $this->getApiKey();

        // Make request via cURL.
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);

        // Handle authentication (you would need to implement this)
        //_api_authentication($curl);

        // Set options necessary for request.
        //$stderr = fopen('php://stderr', 'w');
        //curl_setopt($curl, CURLOPT_STDERR, $stderr);
        //curl_setopt($curl, CURLOPT_VERBOSE, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Content-Length: ' . strlen($data), 'X-API-Key: ' . $api_key));
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        // Send request
        $response = curl_exec($curl);

        //get info
        $CURLINFO_HTTP_CODE = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        // close resources
        curl_close($curl);

        //return result
        //log_message('debug', print_r($response, true));
        return array(
            'code' => $CURLINFO_HTTP_CODE,
            'data' => $response,
        );
    }



    // #################  
}
