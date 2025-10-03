<?php

namespace App\Http\Repositories\Eloquent;

use App\Models\Survey;
use App\Http\Repositories\Contracts\SurveyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SurveyRepository implements SurveyRepositoryInterface
{
    public function create(array $data): Survey
    {
        return Survey::create($data);
    }

    public function searchAndPaginate(?string $search, int $perPage = 10): LengthAwarePaginator
    {
        $query = Survey::query();

        if (!empty($search)) {
            $query->where('title', 'like', "%{$search}%");
        }

        return $query->orderBy('id', 'desc')->paginate($perPage);
    }
}
