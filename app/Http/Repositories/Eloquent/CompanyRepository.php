<?php

namespace App\Http\Repositories\Eloquent;

use App\Models\Company;
use App\Http\Repositories\Contracts\CompanyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CompanyRepository implements CompanyRepositoryInterface
{
    public function create(array $data): Company
    {
        return Company::create($data);
    }

    public function searchAndPaginate(?string $search, int $perPage = 10): LengthAwarePaginator
    {
        $query = Company::query();

        if (!empty($search)) {
            $query->where('company_name', 'like', "%{$search}%");
        }

        return $query->orderBy('id', 'desc')->paginate($perPage);
    }
}
