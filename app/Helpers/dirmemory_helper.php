<?php

if (!function_exists('getTempFilePath')) {

    /**
     * getTempFilePath
     * 
     * obtenir le path du fichier "tmp" . $source . ".php" au dossier writable/TempMemory/
     *
     * @param  mixed $source
     * @return string
     */
    function getTempFilePath($source)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $source . ' )');

        return getTempMemoryDirPath() . "tmp" . $source . ".php";
    }

    /**
     * getTempMemoryDirPath
     * 
     * obtenir le path du dossier writable/TempMemory/
     *
     * @return string
     */
    function getTempMemoryDirPath()
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( )');

        return  WRITEPATH . 'TempMemory' . DIRECTORY_SEPARATOR;
    }

    /**
     * deleteTempFile
     * 
     * supprimer un fichier temporaire "tmp" . $source . ".php" dans le dossier writable/TempMemory/
     *
     * @param  mixed $source
     * @return void
     */
    function deleteTempFile($source)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $source . ' )');

        //fichier 
        $file_to_supp = getTempFilePath($source);
        if (file_exists($file_to_supp)) {
            // Modification de l'umask
            $fichier_cree_droit = $file_to_supp;
            umask(0000);
            if (file_exists($fichier_cree_droit)) {
                chmod($fichier_cree_droit, 0777);
            }
            // r�initailisation de l'umask dans sa valeur initiale.
            umask(0022);
            //suppression du fichier
            chmod(dirname($file_to_supp), 0777);
            @unlink($file_to_supp);
            chmod(dirname($file_to_supp), 0755);
        }
    }
}
