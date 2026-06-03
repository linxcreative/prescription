<?php

namespace App\Repositories;

use App\Models\FollowUp;

class FollowUpRepository extends MasterRepository
{
    public function __construct()
    {
        parent::__construct(new FollowUp);
    }
}
