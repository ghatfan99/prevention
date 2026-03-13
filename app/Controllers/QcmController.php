<?php

namespace App\Controllers;

use App\Models\QcmQuestionModel;
use App\Models\QcmSubmissionModel;
use App\Models\QcmAnswerModel;

class QcmController extends BaseController
{
    public function index()
    {
        $questions = (new QcmQuestionModel())->getActiveWithChoices();
        return view('qcm/index', ['questions' => $questions]);
    }

    public function submit()
    {
        $auth = session('auth');
        $userId = $auth['user_id'];

        $signature = trim((string) $this->request->getPost('signature_text'));
        if ($signature === '') {
            return redirect()->back()->with('error', 'Signature requise (Nom Prénom).');
        }

        $answers = (array) $this->request->getPost('answers');
        if (!$answers) {
            return redirect()->back()->with('error', 'Veuillez répondre au QCM.');
        }

        $subModel = new QcmSubmissionModel();
        $ansModel = new QcmAnswerModel();

        $db = db_connect();
        $db->transStart();

        $submissionId = $subModel->insert([
            'user_id' => $userId,
            'signature_text' => $signature,
            'submitted_at' => date('Y-m-d H:i:s'),
            'mail_status' => 'pending',
        ], true);

        foreach ($answers as $questionId => $choiceId) {
            $ansModel->insert([
                'submission_id' => $submissionId,
                'question_id' => (int) $questionId,
                'choice_id' => (int) $choiceId,
            ]);
        }

        $db->transComplete();

        // Mail: on le fait après transaction (prochaine étape)
        return redirect()->to('/')->with('success', 'QCM enregistré.');
    }
}
