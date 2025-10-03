<?php

namespace App\Http\Services;

use App\Http\Repositories\Contracts\SurveyRepositoryInterface;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class SurveyService
{
    protected SurveyRepositoryInterface $surveyRepository;

    public function __construct(SurveyRepositoryInterface $surveyRepository)
    {
        $this->surveyRepository = $surveyRepository;
    }

    public function createSurvey(array $data)
    {
        $data['user_id'] = Auth::id();
        return $this->surveyRepository->create($data);
    }

    public function getSurveysWithSearch(?string $search, int $perPage = 10)
    {
        return $this->surveyRepository->searchAndPaginate($search, $perPage);
    }
}
