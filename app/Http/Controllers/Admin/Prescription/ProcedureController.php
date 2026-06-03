<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Requests\Prescription\StoreProcedureRequest;
use App\Http\Requests\Prescription\UpdateProcedureRequest;
use App\Repositories\ProcedureRepository;
use App\Services\MasterService;

class ProcedureController extends MasterController
{
    protected string $viewPrefix = 'procedures';
    protected string $routePrefix = 'procedures';
    protected string $title = 'Procedure';

    public function __construct(ProcedureRepository $repository)
    {
        parent::__construct(new MasterService($repository));
    }

    public function store(StoreProcedureRequest $request): mixed
    {
        return $this->performStore($request);
    }

    public function update(UpdateProcedureRequest $request, int $id): mixed
    {
        return $this->performUpdate($request, $id);
    }
}
