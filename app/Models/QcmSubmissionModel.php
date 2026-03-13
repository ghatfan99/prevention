<?php

namespace App\Models;

use CodeIgniter\Model;

class QcmSubmissionModel extends Model
{
    protected $table      = 'qcm_submissions';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id','signature_text','submitted_at','mail_status','mail_sent_at','mail_error'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
