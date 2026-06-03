<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Requests\Prescription\StoreMedicineRequest;
use App\Http\Requests\Prescription\UpdateMedicineRequest;
use App\Repositories\MedicineRepository;
use App\Services\MasterService;

class MedicineController extends MasterController
{
    protected string $viewPrefix = 'medicines';
    protected string $routePrefix = 'medicines';
    protected string $title = 'Medicine';

    public function __construct(MedicineRepository $repository)
    {
        parent::__construct(new MasterService($repository));
    }

    public function store(StoreMedicineRequest $request): mixed
    {
        return $this->performStore($request);
    }

    public function update(UpdateMedicineRequest $request, int $id): mixed
    {
        return $this->performUpdate($request, $id);
    }
}
