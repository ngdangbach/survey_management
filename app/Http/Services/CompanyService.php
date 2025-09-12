<?php

namespace App\Http\Services;

use App\Http\Repositories\Contracts\CompanyRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class CompanyService
{
    protected CompanyRepositoryInterface $companyRepository;

    public function __construct(CompanyRepositoryInterface $companyRepository)
    {
        $this->companyRepository = $companyRepository;
    }

    public function createCompany(array $data)
    {
        $data['submitter_id'] = Auth::id();
        return $this->companyRepository->create($data);
    }

    public function getCompaniesWithSearch(?string $search, int $perPage = 10)
    {
        return $this->companyRepository->searchAndPaginate($search, $perPage);
    }
}
