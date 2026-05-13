<?php

namespace Tests\Unit;

use App\Models\Service;
use PHPUnit\Framework\TestCase;

class ServiceTest extends TestCase
{
    public function test_service_has_name()
    {
        $service = new Service([
            'name' => 'Hair Cut Premium'
        ]);

        $this->assertEquals(
            'Hair Cut Premium',
            $service->name
        );
    }
}