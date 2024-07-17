<?php

namespace App\Models;

class Pdosql
{
    // instance de la classe
    private static $instance;
    //Param databases MySql
    private $PDO_MYSQL = null;
    private $host_MYSQL = 'localhost';
    private $db_MYSQL   = 'my_database';
    private $user_MYSQL = 'root';
    private $pass_MYSQL = '';
    private $port_MYSQL = "3306";
    private $charset_MYSQL = 'utf8mb4';
    private $options_MYSQL = [
        \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    //Param databases PgSql
    private $PDO_PGSQL = null;
    private $host_PGSQL = 'localhost';
    private $db_PGSQL   = 'silabo';
    private $schema_PGSQL = null;
    private $user_PGSQL = 'user';
    private $pass_PGSQL = 'pw ';
    private $port_PGSQL = "5432";
    private $charset_PGSQL = 'utf8mb4';
    private $options_PGSQL = [
        \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    //configuration pour la base de donnees
    private $config_database = null;

    // Un constructeur privé ; empêche la création directe d'objet
    private function __construct()
    {
        //Opérateur de fusion Null
        $this->config_database = $this->config_database ?? config('Database');

        if (!empty($this->config_database) && isset($this->config_database->default['DBDriver']) && mb_strtolower($this->config_database->default['DBDriver']) == mb_strtolower('Postgre')) {
            //Set Params databases PgSql
            $this->host_PGSQL = $this->config_database->default['hostname'];
            $this->db_PGSQL   = $this->config_database->default['database'];
            $this->user_PGSQL = $this->config_database->default['username'];
            $this->pass_PGSQL = $this->config_database->default['password'];
            $this->port_PGSQL = $this->config_database->default['port'];
            $this->charset_PGSQL = $this->config_database->default['charset'];
            $this->schema_PGSQL = $this->config_database->default['schema'];

            $dsn = "pgsql:host=$this->host_PGSQL;port=$this->port_PGSQL;dbname=$this->db_PGSQL;user=$this->user_PGSQL;password=$this->pass_PGSQL";
            try {
                $this->PDO_PGSQL = new \PDO($dsn, $this->user_PGSQL, $this->pass_PGSQL, $this->options_PGSQL);
            } catch (\PDOException $e) {
                throw new \PDOException($e->getMessage(), (int)$e->getCode());
            }
        }


        $dsn = "mysql:host=$this->host_MYSQL;dbname=$this->db_MYSQL;charset=$this->charset_MYSQL;port=$this->port_MYSQL";
        try {
            //$this->PDO_MYSQL = new \PDO($dsn, $this->user_MYSQL, $this->pass_MYSQL, $this->options_MYSQL);
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    //Les singletons ne doivent pas être clonables
    private function __clone()
    {
    }

    // La méthode singleton
    public static function singleton()
    {
        if (!isset(self::$instance)) {
            $c = __CLASS__;
            self::$instance = new $c;
        }
        return self::$instance;
    }

    //Permet de récuprer l'objet PDO permettant de manipuler la base de donnée MSQL
    public function getPDOMYSQL()
    {
        return $this->PDO_MYSQL;
    }

    //Permet de récuprer l'objet PDO permettant de manipuler la base de donnée PGSQL
    public function getPDOPGSQL()
    {
        return $this->PDO_PGSQL;
    }

    //Permet de récuprer le nom du schema permettant de manipuler la base de donnée PGSQL
    public function getSchemaPGSQL()
    {
        return $this->schema_PGSQL;
    }
}

// $obj =  PDOSQL::singleton();
// $PDO_MYSQL =  $obj->getPDOMYSQL(); //to use
// $PDO_PGSQL =  $obj->getPDOPGSQL(); //to use
