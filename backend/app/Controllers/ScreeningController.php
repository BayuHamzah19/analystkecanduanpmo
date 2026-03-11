<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\QuestionModel;
use App\Models\OptionModel;
use App\Models\ResultModel;
use App\Models\ScreeningModel;
use CodeIgniter\RESTful\ResourceController;

class ScreeningController extends ResourceController
{
    protected $format = 'json';

    public function getQuestions()
    {
        $questionModel = new QuestionModel();
        $optionModel = new OptionModel();

        $questions = $questionModel->findAll();
        foreach ($questions as &$q) {
            $q['options'] = $optionModel->where('question_id', $q['id'])->findAll();
        }

        return $this->respond($questions);
    }

    public function submit()
    {
        $answers = $this->request->getVar('answers'); // array of option IDs
        
        if (empty($answers)) {
            return $this->fail('Jawaban tidak boleh kosong.');
        }

        $totalScore = 0;
        $optionModel = new OptionModel();
        
        foreach ($answers as $optionId) {
            $option = $optionModel->find($optionId);
            if ($option) {
                $totalScore += intval($option['weight']);
            }
        }

        $resultModel = new ResultModel();
        $category = $resultModel->where('min_score <=', $totalScore)
                                ->where('max_score >=', $totalScore)
                                ->first();

        if (!$category) {
             $category = $resultModel->orderBy('max_score', 'DESC')->first();
        }

        $screeningModel = new ScreeningModel();
        $screeningModel->insert([
            'total_score' => $totalScore,
            'category'    => $category['category'],
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        return $this->respond([
            'total_score' => $totalScore,
            'result'      => $category
        ])->setHeader('Access-Control-Allow-Origin', '*');
    }
}
