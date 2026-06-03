<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Requests\Prescription\StoreFollowUpRequest;
use App\Http\Requests\Prescription\UpdateFollowUpRequest;
use App\Repositories\FollowUpRepository;
use App\Services\MasterService;

class FollowUpController extends MasterController
{
    protected string $viewPrefix = 'follow-ups';
    protected string $routePrefix = 'follow-ups';
    protected string $title = 'Follow Up';

    public function __construct(FollowUpRepository $repository)
    {
        parent::__construct(new MasterService($repository));
    }

    public function store(StoreFollowUpRequest $request): mixed
    {
        return $this->performStore($request);
    }

    public function update(UpdateFollowUpRequest $request, int $id): mixed
    {
        return $this->performUpdate($request, $id);
    }
}
