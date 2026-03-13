<?php

namespace App\Models;

use CodeIgniter\Model;

class QcmChoiceModel extends Model
{
    protected $table      = 'qcm_choices';
    protected $primaryKey = 'id';

    protected $allowedFields = ['question_id','choice_text','is_correct'];

    protected $useTimestamps = false;
}
