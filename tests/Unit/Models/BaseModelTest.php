<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\BaseModel;

class BaseModelTest extends TestCase
{
    public function test_base_model_exists()
    {
        $this->assertTrue(class_exists(BaseModel::class));
    }
}
