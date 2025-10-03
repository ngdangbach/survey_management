<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Services\SurveyService;

class SurveyController extends Controller
{
    protected SurveyService $surveyService;

    public function __construct(SurveyService $surveyService)
    {
        $this->surveyService = $surveyService;
    }
    public function create()
    {
        $currentStep = session('current_step', 1);
        return view("surveys.create",compact('currentStep'));
    }

    public function store(Request $request)
    {
        $this->surveyService->createSurvey($request->all());
        return redirect()->route('surveys.index');
    }

    public function index(Request $request)
    {
        $surveys = $this->surveyService->getSurveysWithSearch(
            $request->input('search')
        );

        return view('surveys.index', compact('surveys'));
    }

    public function success()
    {
        return view('surveys.success');
    }
}
