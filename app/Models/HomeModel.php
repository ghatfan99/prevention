<?php

namespace App\Models;

/**
 * HomeModel
 * 
 * Classe gérant les données de Home.
 * 
 */
class HomeModel extends BaseModel
{
    
    /**
     * getUserLocal
     * 
     * obtenir des données de l'utilisateur pour vérifier la connexion
     *
     * @param  mixed $identifiant
     * @param  mixed $motdepasse
     * @return mixed
     */
    public function getUserLocal($identifiant, $motdepasse)
    {
        //log_message('debug', 'line ' . __LINE__ . ' ' . __CLASS__ . ':' . __METHOD__ . '( ' . $identifiant . ', )');

        //number
        $number = 0;
        //secure param
        $secured_identifiant = securestring($identifiant);
        $secured_motdepasse = securestring($motdepasse);
        //url API
        $url =  $this->getSiloseUrl() . '/verif_login/' . $secured_identifiant;
        //$url =  $this->getSiloseUrl() . '/info_prof/exact/login_labo/' . $secured_identifiant;
        //recuperation des donnees json
        $output = $this->getDataCURL($url);
        //vérification du tableau json
        if ($this->checkInStringIsJsonArray($output) == false) {
            $output = $this->convertInStringIsJsonArray($output);
        }
        $output_personnes_final = [];
        $json = json_decode($output);
        if (!empty($json)) {
            foreach ($json as $key => $tbvalue) {
                if (!isset($tbvalue->id_personne)) {
                    return \json_encode($json);
                }
                $id_personne = $tbvalue->id_personne;
                //url API
                $url_personnes = $this->getSiloseUrl() . '/personnes/exact/id_personne/' . $id_personne;
                //recuperation des donnees json
                $output_personnes =  $this->getDataCURL($url_personnes);
                //vérification du tableau json
                if ($this->checkInStringIsJsonArray($output_personnes) == false) {
                    $output_personnes = $this->convertInStringIsJsonArray($output_personnes);
                }
                $output_personnes_final = array_merge(json_decode($output_personnes, true), $output_personnes_final);
            }
            return json_encode($output_personnes_final);
        } //fin if (!empty($json)) {
    }

    

// #################
}
