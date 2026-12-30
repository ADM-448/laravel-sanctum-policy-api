<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmployeeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_employee_with_company(): void
    {
        $company = Company::create(['name' => 'InTalenti']);
        $user = User::factory()->create(['company_id' => $company->id]);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/employees', [
            'company_id' => $company->id,
            'name' => 'Ademar',
            'email' => 'ademar@exemplo.com',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Ademar')
            ->assertJsonPath('data.company.id', $company->id)
            ->assertJsonPath('data.company.name', 'InTalenti');

        $this->assertDatabaseHas('employees', [
            'email' => 'ademar@exemplo.com',
            'company_id' => $company->id,
        ]);
    }

    public function test_cannot_create_employee_with_invalid_company(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/employees', [
            'company_id' => 999,
            'name' => 'Sem Empresa',
            'email' => 'sem@exemplo.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['company_id']);
    }

    public function test_can_list_employees_with_company_loaded(): void
    {
        $company = Company::create(['name' => 'TalentiPro']);
        $user = User::factory()->create(['company_id' => $company->id]);
        Sanctum::actingAs($user);

        Employee::create([
            'company_id' => $company->id,
            'name' => 'Maria',
            'email' => 'maria@exemplo.com',
        ]);

        $response = $this->getJson('/api/employees');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email', 'company' => ['id', 'name']],
                ],
                'links',
                'meta',
            ])->assertJsonPath('data.0.company.name', 'TalentiPro');
    }

    public function test_listing_employees_avoids_n_plus_one_queries(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $company = Company::create(['name' => "Empresa {$i}"]);
            Employee::create([
                'company_id' => $company->id,
                'name' => "Funcionario {$i}",
                'email' => "func{$i}@exemplo.com",
            ]);
        }

        Sanctum::actingAs(User::factory()->create());

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->getJson('/api/employees');

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertOk()
            ->assertJsonCount(5, 'data');

        $this->assertLessThanOrEqual(3, count($queries));
    }

    public function test_can_update_employee_keeping_same_email(): void
    {
        $company = Company::create(['name' => 'InTalenti']);
        $user = User::factory()->create(['company_id' => $company->id]);
        Sanctum::actingAs($user);

        $employee = Employee::create([
            'company_id' => $company->id,
            'name' => 'Nome Antigo',
            'email' => 'mesmo@exemplo.com',
        ]);

        $response = $this->patchJson("/api/employees/{$employee->id}", [
            'name' => 'Nome Novo',
            'email' => 'mesmo@exemplo.com',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Nome Novo')
            ->assertJsonPath('data.email', 'mesmo@exemplo.com');
    }

    public function test_can_delete_employee(): void
    {
        $company = Company::create(['name' => 'InTalenti']);
        $user = User::factory()->create(['company_id' => $company->id]);
        Sanctum::actingAs($user);

        $employee = Employee::create([
            'company_id' => $company->id,
            'name' => 'Saindo',
            'email' => 'saindo@exemplo.com',
        ]);

        $response = $this->deleteJson("/api/employees/{$employee->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('employees', [
            'id' => $employee->id,
        ]);
    }

    public function test_unauthenticated_user_cannot_access_employees(): void
    {
        $this->getJson('/api/employees')->assertStatus(401);
    }

    public function test_user_cannot_update_employee_from_another_company(): void
    {
        $companyA = Company::create(['name' => 'Empresa A']);
        $companyB = Company::create(['name' => 'Empresa B']);

        $userFromA = User::factory()->create(['company_id' => $companyA->id]);
        $employeeFromB = Employee::create([
            'company_id' => $companyB->id,
            'name' => 'Carlos',
            'email' => 'carlos@empresab.com',
        ]);

        Sanctum::actingAs($userFromA);

        $this->patchJson("/api/employees/{$employeeFromB->id}", [
            'name' => 'Hackeado',
        ])->assertStatus(403);
    }
}
