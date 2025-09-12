<?php

namespace App\Http\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Company;

interface CompanyRepositoryInterface
{
    public function create(array $data): Company;

    public function searchAndPaginate(?string $search, int $perPage = 10): LengthAwarePaginator;
}