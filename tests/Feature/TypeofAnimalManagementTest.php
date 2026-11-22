<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TypeofAnimalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_access_jenis_hewan_management_page(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($user)->get(route('data-jenis-hewan'));

        $response->assertOk();
    }

    public function test_super_admin_can_access_jenis_hewan_management_page(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($user)->get(route('data-jenis-hewan'));

        $response->assertOk();
    }
}
