<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Requests\Prescription\StoreDiagnosisRequest;
use App\Http\Requests\Prescription\UpdateDiagnosisRequest;
use App\Repositories\DiagnosisRepository;
use App\Services\MasterService;

class DiagnosisController extends MasterController
{
    protected string $viewPrefix = 'diagnoses';
    protected string $routePrefix = 'diagnoses';
    protected string $title = 'Diagnosis';

    public function __construct(DiagnosisRepository $repository)
    {
        parent::__construct(new MasterService($repository));
    }

    public function store(StoreDiagnosisRequest $request): mixed
    {
        return $this->performStore($request);
    }

    public function update(UpdateDiagnosisRequest $request, int $id): mixed
    {
        return $this->performUpdate($request, $id);
    }
}
