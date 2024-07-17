<?php

use Config\App;
use Config\Logger;

if (!function_exists('log_tournants')) {

    //variable globale
    $global_folder_log_path = '';

    function log_tournants()
    {
        //parametres de configuration
        $app = new App();
        $logger = new Logger();

        // contenu par defaut de $logger->handlers
        // echo '<pre>' . print_r($logger->handlers, true) . '<pre>';
        // Array
        // (
        //     [CodeIgniter\Log\Handlers\FileHandler] => Array
        //         (
        //             [handles] => Array
        //                 (
        //                     [0] => critical
        //                     [1] => alert
        //                     [2] => emergency
        //                     [3] => debug
        //                     [4] => error
        //                     [5] => info
        //                     [6] => notice
        //                     [7] => warning
        //                 )
        //             [fileExtension] => 
        //             [filePermissions] => 420
        //             [path] => 
        //         )
        // )

        //init
        $app_rotating_log = (isset($app->rotating_log)) ? $app->rotating_log : null;
        $logger_path = $logger->handlers['CodeIgniter\Log\Handlers\FileHandler']['path'];
        $logger_fileExtension = $logger->handlers['CodeIgniter\Log\Handlers\FileHandler']['fileExtension'];

        /**
         *  $folder_log_path: dossier de stockage des fichiers log.
         */
        //dossier par defaut de stockage des fichiers log. exemple: chemin_vers/writable/logs
        $folder_log_path =  WRITEPATH . 'logs';
        //si le dossier par defaut a été changé
        if ($logger_path !== null && !empty($logger_path) && strlen($logger_path) > 0) {
            //si le dernier caratère est un \ alors le supprimer
            $chaine = trim($logger_path);
            $id_lastchar = strlen($chaine) - 1;
            $folder_log_path = ($chaine[$id_lastchar] == '\\') ?  substr($chaine, 0, $id_lastchar) : $chaine;
        }
        //modifier la valeur de la variable globale
        global $global_folder_log_path;
        $global_folder_log_path = $folder_log_path;


        /**
         *  $config_log_file_extension: extention des fichiers log.
         */
        //l'extention par defaut de codeigniter 4.4.3 des fichier log est log
        $config_log_file_extension = 'log';
        //si l'extention par defaut a été changé
        if ($logger_fileExtension !== null && !empty($logger_fileExtension) && strlen(trim($logger_fileExtension)) > 0) {
            //si le premier caratère est un . alors le supprimer
            $chaine = trim($logger_fileExtension);
            $config_log_file_extension = ($chaine[0] == '.') ?  strtolower(substr($chaine, 1, strlen($chaine))) : strtolower($chaine);
        }

        /**
         * cette méthode est appelée en premier pour effectuer la gestion des fichiers .log
         * Il récupère les valeurs de la variable $rotating_log et affecte à des variables séparées.
         * Il permet la suppression par la méthode de rotation ou l'archivage par la méthode compression des fichiers .log
         * 
         * Etape 1) 
         * Dans un premier temps une vérification si le contrôle des logs a été effectué récemment. 
         * Au travert du fichier writable/logs/log_manager.txt, en comparant sa date de dernière mise à jour aux nombres de jours données dans la variable $rotating_log.
         * Si le contrôle des logs a été effectué récemment la suite des instruction n'est pas rexécuté.
         * 
         * Etape 2) 
         * Lorsque la gestion des fichiers .log est sollicitée. 
         * 2.1  une vérification si le champ 'activate' à la valeur 'yes' ou 'y'. Cette valeur permet de savoir si la gestion des fichiers log a été activée.
         * 2.2  si le champ 'activate' à la valeur 'yes' ou 'y', une lecture des informations (data de dernière mise à jour, format, taille) de tous les fichiers se trouvant par defaut dans le dossiers writable/logs est effecturée.
         * 2.3  On commence la gestion des fichiers par la méthode compression, qui permet d'archiver les fichiers .logs
         * 2.4  On vérifier si le champ 'use_compression' à la valeur 'yes' ou 'y'. Cette valeur permet de savoir si l'archivage des fichiers log a été activé.
         * 2.5  Si l'archivage des fichiers log a été activé, on archive tous les fichiers .log en fonction du nombre de jour d'ancienneté fixé dans le champ $rotating_log['compression']['log_dailay_age'].
         * 2.6  On vérifie si le champ $rotating_log['compression']['log_max_size']['use_max_size'] à la valeur 'yes' ou 'y'. Cette valeur permet de savoir si l'archivage des fichier .log en fonction de leur taille a été activée.
         * 2.7  Si l'archivage des fichier .log en fonction de leur taille a été activée, on archive tous les fichiers .log en fonction de la taille fixée dans le champ $rotating_log['compression']['log_max_size']['value_max_size_Mo'].
         * 2.8  On vérifier si le champ $rotating_log['compression']['old_compression']['use_remove_daily_age'] à la valeur 'yes' ou 'y'. Cette valeur permet de savoir si la suppression des anciennes archives (.zip) a été activé.
         * 2.9  Si la suppression des anciennes archives (.zip) a été activé, on supprime toutes les archives .zip en fonction du nombre de jour d'ancienneté fixé dans le champ $rotating_log['compression']['old_compression']['value_daily_age'].
         * 2.10  On vérifie si le champ $rotating_log['compression']['old_compression']['use_remove_max_size'] à la valeur 'yes' ou 'y'. Cette valeur permet de savoir si la suppression des anciennes archives (.zip) en fonction d'une taille maximale a été activée.
         * 2.11  Si la suppression des anciennes archives (.zip) en fonction d'une taille maximale a été activée, on supprime toutes les archives .zip en fonction de la taille fixée dans le champ $rotating_log['compression']['old_compression']['value_max_size_Mo'].
         * 2.12  On poursuit la gestion des fichiers par la méthode rotation, qui permet de supprimer les fichiers .logs
         * 2.13  On vérifier si le champ $rotating_log['rotation']['use_rotation'] à la valeur 'yes' ou 'y'. Cette valeur permet de savoir si la suppression des fichiers log a été activée.
         * 2.14  Si la suppression des fichiers log a été activée, on supprime tous les fichiers .log en fonction du nombre de jour d'ancienneté fixé dans le champ $rotating_log['rotation']['log_daily_age'].
         * 2.15  On vérifie si le champ $rotating_log['rotation']['log_max_size']['use_max_size'] à la valeur 'yes' ou 'y'. Cette valeur permet de savoir si la suppression des fichier .log en fonction de leur taille a été activée.
         * 2.16  Si la suppression des fichier .log en fonction de leur taille a été activée, on supprime tous les fichiers .log en fonction de la taille fixée dans le champ $rotating_log['rotation']['log_max_size']['value_max_size_Mo'].
         * 
         * Etape 3)
         * On met à jour le fichier writable/logs/log_manager.txt
         * 
         * */

        if ($app_rotating_log && is_array($app_rotating_log)) {
            $array_rotatinglog = $app_rotating_log;
            //log_message('debug', __METHOD__ . ' : récupération des valeurs des clés du tableau $rotating_log == ' . print_r($app_rotating_log, true));
            $activate = $array_rotatinglog['activate'];
            //rotation
            $rotation_use_rotation = $array_rotatinglog['rotation']['use_rotation'];
            $rotation_log_daily_age = $array_rotatinglog['rotation']['log_daily_age'];
            $rotation_log_max_size_use_max_size = $array_rotatinglog['rotation']['log_max_size']['use_max_size'];
            $rotation_log_max_size_value_max_size_Mo = $array_rotatinglog['rotation']['log_max_size']['value_max_size_Mo'];
            //compression
            $compression_use_compression = $array_rotatinglog['compression']['use_compression'];
            $compression_log_dailay_age = $array_rotatinglog['compression']['log_dailay_age'];
            $compression_log_max_size_use_max_size = $array_rotatinglog['compression']['log_max_size']['use_max_size'];
            $compression_log_max_size_value_max_size_Mo = $array_rotatinglog['compression']['log_max_size']['value_max_size_Mo'];
            $compression_old_compression_use_remove_max_size = $array_rotatinglog['compression']['old_compression']['use_remove_max_size'];
            $compression_old_compression_use_remove_daily_age = $array_rotatinglog['compression']['old_compression']['use_remove_daily_age'];
            $compression_old_compression_value_max_size_Mo = $array_rotatinglog['compression']['old_compression']['value_max_size_Mo'];
            $compression_old_compression_value_daily_age = $array_rotatinglog['compression']['old_compression']['value_daily_age'];

            //initialisation
            $array_yes = ['yes', 'y'];
            $array_no = ['no', 'n'];
            $result_rotation_log_daily_age = false;
            $result_compression_use_compression = false;
            $result_compression_old_compression_use_remove_daily_age = false;

            //vérification si le contrôle des logs a été effectué récemment. 
            //Ne pas exécuter la suite des instruction lorsque le contrôle des logs a été effectué récemment
            $file_logmanager_path = $folder_log_path . DIRECTORY_SEPARATOR . "log_manager.txt";

            if (file_exists($file_logmanager_path) && ($content = file_get_contents($file_logmanager_path)) !== false) {
                //recupération de la date de dernière modification du fichier log_manager.txt
                $filemtime = date(get_format_filedate(), filemtime($file_logmanager_path));
                //cas où la suppression des fichiers log est activée
                if (!empty($rotation_use_rotation) && in_array(strtolower($rotation_use_rotation), $array_yes) && !empty($rotation_log_daily_age)) {
                    $result_rotation_log_daily_age = check_date_log_file($filemtime, $rotation_log_daily_age);
                }
                //cas où l'archivage des fichiers log est activée
                if (!empty($compression_use_compression) && in_array(strtolower($compression_use_compression), $array_yes) && !empty($compression_log_dailay_age)) {
                    $result_compression_use_compression = check_date_log_file($filemtime, $compression_log_dailay_age);
                }
                //cas où la suppression des anciennes archives en fonction de leurs anciennetés (age) est activée
                if (!empty($compression_old_compression_use_remove_daily_age) && in_array(strtolower($compression_old_compression_use_remove_daily_age), $array_yes) && !empty($compression_old_compression_value_daily_age)) {
                    $result_compression_old_compression_use_remove_daily_age = check_date_log_file($filemtime, $compression_old_compression_value_daily_age);
                }
                //vérification des résultats
                if ($result_rotation_log_daily_age == false && $result_compression_use_compression == false && $result_compression_old_compression_use_remove_daily_age == false) {
                    //ne pas exécuter la suite des instruction lorsque le contrôle des logs a été effectué récemment
                    //log_message('debug', __METHOD__ . ' : Ne pas effectuer de contrôle des fichiers log ');
                    return false;
                }
            }

            //démarrage de la gestion des fichiers .log
            if (!empty($activate) && in_array(strtolower($activate), $array_yes) && is_dir($folder_log_path)) {
                //log_message('debug', __METHOD__ . ' : démarrage de la gestion des fichiers .log');
                $dir = $folder_log_path;
                $cdir = scandir($dir);
                foreach ($cdir as $key => $value) {
                    if (!in_array($value, array(".", ".."))) {
                        $file_extension = strtolower(get_file_extension($value));
                        if (!is_dir($dir . DIRECTORY_SEPARATOR . $value) && strtolower($file_extension) == 'zip' || strtolower($file_extension) == $config_log_file_extension) {
                            $file_log_path = $dir . DIRECTORY_SEPARATOR . $value;
                            $filemtime = date(get_format_filedate(), filemtime($file_log_path));
                            /**
                             * On commence par la gestion de l'archivage des fichier .log
                             */

                            //cas de la compression. 
                            if (!empty($compression_use_compression) && in_array(strtolower($compression_use_compression), $array_yes)) {
                                //cas où l'archivage des fichiers log est activée
                                if (!empty($compression_log_dailay_age) && check_date_log_file($filemtime, $compression_log_dailay_age) == true && strtolower($file_extension) == $config_log_file_extension) {
                                    //log_message('debug', __METHOD__ . ' : archivage du fichier log ' . $value);
                                    archive_log_file($file_log_path);
                                }
                                //cas où l'archivage des fichiers log en fonction de la taille du fichier est activée
                                if (!empty($compression_log_max_size_use_max_size) && in_array(strtolower($compression_log_max_size_use_max_size), $array_yes) && check_size_log_file($file_log_path, $compression_log_max_size_value_max_size_Mo) == true && strtolower($file_extension) == $config_log_file_extension) {
                                    //log_message('debug', __METHOD__ . ' : archivage du fichier log ' . $value . ', taille >= ' . $compression_log_max_size_value_max_size_Mo . ' Mo');
                                    archive_log_file($file_log_path);
                                }
                                //cas où la suppression des anciennes archives en fonction de leurs anciennetés (age) est activée
                                if (!empty($compression_old_compression_use_remove_daily_age) && in_array(strtolower($compression_old_compression_use_remove_daily_age), $array_yes) && strtolower($file_extension) == 'zip' && check_date_log_file($filemtime, $compression_old_compression_value_daily_age) == true) {
                                    //log_message('debug', __METHOD__ . ' : suppression de l\'archive ' . $value);
                                    delete_log_file($file_log_path);
                                }
                                //cas où la suppression des anciennes archives en fonction d'une taille maximale est activée
                                if (!empty($compression_old_compression_use_remove_max_size) && in_array(strtolower($compression_old_compression_use_remove_max_size), $array_yes) && strtolower($file_extension) == 'zip' && check_size_log_file($file_log_path, $compression_old_compression_value_max_size_Mo) == true) {
                                    //log_message('debug', __METHOD__ . ' : suppression de l\'archive ' . $value . ', taille >= ' . $compression_old_compression_value_max_size_Mo . ' Mo');
                                    delete_log_file($file_log_path);
                                }
                            } //end if (!empty($compression_use_compression) && in_array(strtolower($compression_use_compression), $array_yes))

                            //cas de la rotation
                            if (!empty($rotation_use_rotation) && in_array(strtolower($rotation_use_rotation), $array_yes) && strtolower($file_extension) == $config_log_file_extension) {
                                //cas où la suppression des fichiers log est activée
                                if (!empty($rotation_log_daily_age) && check_date_log_file($filemtime, $rotation_log_daily_age) == true) {
                                    //log_message('debug', __METHOD__ . ' : suppression du fichier log ' . $value);
                                    delete_log_file($file_log_path);
                                }
                                //cas où la Suppression des fichiers log en fonction de la taille du fichier est activée
                                if (!empty($rotation_log_max_size_use_max_size) && in_array(strtolower($rotation_log_max_size_use_max_size), $array_yes) && check_size_log_file($file_log_path, $rotation_log_max_size_value_max_size_Mo) == true) {
                                    //log_message('debug', __METHOD__ . ' : suppression du fichier log ' . $value . ', taille >= ' . $rotation_log_max_size_value_max_size_Mo . ' Mo');
                                    delete_log_file($file_log_path);
                                }
                            } //end if (!empty($rotation_use_rotation) && in_array(strtolower($rotation_use_rotation), $array_yes))
                        }
                    }
                } //end foreach ($cdir as $key => $value)
                //mise à jour du fichier log_manager.txt
                file_put_contents($file_logmanager_path, date(get_format_filedate()));
            } //end if (!empty($activate) && in_array(strtolower($activate), $array_yes))

        } // if ($app_rotating_log && is_array($app_rotating_log))
    }

    /**
     * cette méthode calcule le nombre de jour entre la date courrante et la date passée en paramètre
     * et compare ce nombre de jour trouvé à celui passé en paramètre.
     * - Si nombre de jour trouvé est >= au nombre de jour passé en paramètre retoure true
     * - sinon retourne false
     *
     * @param  mixed $filemtime : est une date sous le format d-m-Y-H-i-s
     * @param  mixed $number_days : est le nombre de jour qui servira à comparaitre l'age des fichiers
     * @return boolean
     */
    function check_date_log_file($filemtime, $number_days)
    {
        //log_message('debug', __METHOD__ . '(' . $filemtime . ', ' . $number_days . ')');

        //format des dates d-m-Y-H-i-s
        //timestamp pour la date du fichier log ($filemtime)
        $tb_date1 = explode('-', $filemtime);
        $hour = $tb_date1[3];
        $minute = $tb_date1[4];
        $second = $tb_date1[5];
        $month = $tb_date1[1];
        $day = $tb_date1[0];
        $year = $tb_date1[2];
        $timestamp_filemtime = mktime($hour, $minute, $second, $month, $day, $year);
        //timestamp pour la date courante
        $current_time = explode('-', date(get_format_filedate()));
        $hour = $current_time[3];
        $minute = $current_time[4];
        $second = $current_time[5];
        $month = $current_time[1];
        $day = $current_time[0];
        $year = $current_time[2];
        $timestamp_current_time = mktime($hour, $minute, $second, $month, $day, $year);
        //differente entre le timestamp de la date courante et de la date du fichier log
        $timestamp_diff = $timestamp_current_time - $timestamp_filemtime;
        //timestamp du nombre de jour d'ancienneté du fichier log
        $timestamp_number_days = intval($number_days) * 60 * 60 * 24;
        //nombre de jour de difference entre les deux dates
        $number_days_diff = $timestamp_diff / (60 * 60 * 24);
        //comparaison
        return (($number_days_diff >= intval($number_days)) ? true : false);
    }

    /**
     * cette méthode retourne l'extension du nom du fichier passé en paramètre
     *
     * @param  mixed $file
     * @return string
     */
    function get_file_extension($file)
    {
        //log_message('debug', __METHOD__ . '(' . $file . ')');
        return substr(strrchr($file, '.'), 1);
    }

    /**
     * cette méthode retourne le formatage des dates à utiliser pour le calcul des ages des fichiers
     *
     * @return string
     */
    function get_format_filedate()
    {
        //log_message('debug', __METHOD__ . '()');
        return "d-m-Y-H-i-s";
    }

    /**
     * cette méthode compare la taille du fichier passé en paramètre à la taille passé en paramètre.
     * - si la taille du fichier est >= à la taille passé en paramètre retourne true
     * - sinon retourne false
     *
     * @param  mixed $file_path : chemin du fichier
     * @param  mixed $max_size_Mo : taille à utiliser pour comparaire
     * @return boolean
     */
    function check_size_log_file($file_path, $max_size_Mo)
    {
        //log_message('debug', __METHOD__ . '(' . $file_path . ', ' . $max_size_Mo . ')');

        $result = false;
        if (file_exists($file_path) && ($filesize = filesize($file_path)) !== false) {
            //convertion de la taille du fichier en Mega Octet
            $filesize_Mo = $filesize / (1024 * 1024); //en Mo
            //comparaison
            $result = (($filesize_Mo >= intval($max_size_Mo)) ? true : false);
        }
        return $result;
    }

    /**
     * cette méthode supprime un fichier
     *
     * @param  mixed $file_to_delete : chemin du fichier à supprimer
     * @return void
     */
    function delete_log_file($file_to_delete)
    {
        //log_message('debug', __METHOD__ . '(' . $file_to_delete . ')');

        if (file_exists($file_to_delete)) {
            // Modification de l'umask
            $fichier_cree_droit = $file_to_delete;
            umask(0000);
            if (file_exists($fichier_cree_droit)) {
                chmod($fichier_cree_droit, 0777);
            }
            // réinitailisation de l'umask dans sa valeur initiale.
            umask(0022);
            //suppression du fichier
            chmod(dirname($file_to_delete), 0777);
            @unlink($file_to_delete);
            chmod(dirname($file_to_delete), 0755);
        }
    }

    /**
     * cette méthode archive un fichier en le compressant en format .zip
     * - si l'archivage s'est bien déroulé retourne true
     * - sinon retourne false
     *
     * @param  mixed $file_log_path : fichier à archiver
     * @return boolean
     */
    function archive_log_file($file_log_path)
    {
        //log_message('debug', __METHOD__ . '(' . $file_log_path . ')');

        //dossier où il faut déposer les archives
        global $global_folder_log_path;
        $dir = $global_folder_log_path;

        //construction de l'arcgivage
        $zip = new ZipArchive;
        $filezip_name = 'log_archive_' . date('d-m-Y') . '.zip';
        $filezip_path = $dir . DIRECTORY_SEPARATOR . $filezip_name;
        $result = false;
        if (file_exists($filezip_path)) {
            //Ouverture de l'archive et ajout du fichier log
            if ($zip->open($filezip_path) === TRUE) {
                $zip->addFile($file_log_path, basename($file_log_path));
                $zip->close();
                $result = true;
            }
        } else if (is_dir($dir)) {
            //Création de l'archive
            if ($zip->open($filezip_path, ZipArchive::CREATE) === TRUE) {
                $zip->addFile($file_log_path, basename($file_log_path));
                $zip->close();
                $result = true;
            }
        }

        if ($result == true) {
            //log_message('debug', __METHOD__ . '(' . $file_log_path . ',' . $dir . ') : Ouverture de l\'archive ' . $filezip_path . ' et ajout du fichier log ' . $file_log_path);
        } else {
            //log_message('debug', __METHOD__ . '(' . $file_log_path . ',' . $dir . ') : Echec ouverture de l\'archive ' . $filezip_path . ' et de l\'ajout du fichier log ' . $file_log_path);
        }

        return $result;
    }
}
