<?php

namespace App\Http\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Survey;
interface SurveyRepositoryInterface
{
    public function create(array $data): Survey;

    public function searchAndPaginate(?string $search, int $perPage = 10): LengthAwarePaginator;
}