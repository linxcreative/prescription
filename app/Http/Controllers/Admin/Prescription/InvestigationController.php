<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Requests\Prescription\StoreInvestigationRequest;
use App\Http\Requests\Prescription\UpdateInvestigationRequest;
use App\Repositories\InvestigationRepository;
use App\Services\MasterService;

class InvestigationController extends MasterController
{
    protected string $viewPrefix = 'investigations';
    protected string $routePrefix = 'investigations';
    protected string $title = 'Investigation';

    public function __construct(InvestigationRepository $repository)
    {
        parent::__construct(new MasterService($repository));
    }

    public function store(StoreInvestigationRequest $request): mixed
    {
        return $this->performStore($request);
    }

    public function update(UpdateInvestigationRequest $request, int $id): mixed
    {
        return $this->performUpdate($request, $id);
    }
}
