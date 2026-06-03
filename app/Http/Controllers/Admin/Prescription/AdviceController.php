<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Requests\Prescription\StoreAdviceRequest;
use App\Http\Requests\Prescription\UpdateAdviceRequest;
use App\Repositories\AdviceRepository;
use App\Services\MasterService;

class AdviceController extends MasterController
{
    protected string $viewPrefix = 'advices';
    protected string $routePrefix = 'advices';
    protected string $title = 'Advice';

    public function __construct(AdviceRepository $repository)
    {
        parent::__construct(new MasterService($repository));
    }

    public function store(StoreAdviceRequest $request): mixed
    {
        return $this->performStore($request);
    }

    public function update(UpdateAdviceRequest $request, int $id): mixed
    {
        return $this->performUpdate($request, $id);
    }
}
