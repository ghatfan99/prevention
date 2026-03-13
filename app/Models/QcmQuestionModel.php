<?php

namespace App\Models;

use CodeIgniter\Model;

class QcmQuestionModel extends Model
{
    protected $table      = 'qcm_questions';
    protected $primaryKey = 'id';

    protected $allowedFields = ['question_text','is_active'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getActiveWithChoices(): array
    {
        $questions = $this->where('is_active', true)
            ->orderBy('id', 'ASC')
            ->findAll();

        if (!$questions) return [];

        $choiceModel = new QcmChoiceModel();
        $choices = $choiceModel->orderBy('id', 'ASC')->findAll();

        // Index choices by question_id
        $byQ = [];
        foreach ($choices as $c) {
            $byQ[$c['question_id']][] = $c;
        }

        foreach ($questions as &$q) {
            $q['choices'] = $byQ[$q['id']] ?? [];
        }
        unset($q);

        return $questions;
    }
}
