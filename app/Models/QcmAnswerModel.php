<?php

namespace App\Models;

use CodeIgniter\Model;

class QcmAnswerModel extends Model
{
    protected $table      = 'qcm_answers';
    protected $primaryKey = 'id';

    protected $allowedFields = ['submission_id','question_id','choice_id'];

    protected $useTimestamps = false;
}