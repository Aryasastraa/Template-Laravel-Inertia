<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Role\Services\RoleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** Menguji modul starter: Auth (login/logout), Role, dan User. */
final class AuthModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite(); // test tidak membutuhkan hasil `npm run build`
    }

    private function userWith(string ...$permissions): User
    {
        $user = User::factory()->create();

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::findOrCreate($permission, 'web');
        }
        $user->givePermissionTo($permissions);

        return $user;
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_login_success_and_failure(): void
    {
        $user = User::factory()->create(['password' => 'rahasia-123']);

        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia-123'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_role_pages_require_permission(): void
    {
        $this->actingAs(User::factory()->create())->get('/role')->assertForbidden();
    }

    public function test_role_crud_and_guards(): void
    {
        $admin = $this->userWith('role.view', 'role.create', 'role.update', 'role.delete');
        $this->actingAs($admin);

        $this->post('/role', ['name' => 'kasir', 'permissions' => ['role.view']])->assertRedirect('/role');
        $role = Role::findByName('kasir', 'web');
        $this->assertTrue($role->hasPermissionTo('role.view'));

        $this->put("/role/{$role->id}", ['name' => 'kasir-senior', 'permissions' => []])->assertRedirect('/role');
        $this->assertSame('kasir-senior', $role->fresh()->name);

        $this->post('/role', ['name' => 'x', 'permissions' => ['permission.tidak.ada']])->assertSessionHasErrors('permissions.0');

        $role->users()->attach($admin);
        $this->delete("/role/{$role->id}")->assertSessionHas('error');
        $role->users()->detach($admin);
        $this->delete("/role/{$role->id}")->assertSessionHas('success');
        $this->assertNull(Role::query()->find($role->id));

        $super = app(RoleService::class)->ensureSuperAdmin();
        $this->delete("/role/{$super->id}")->assertForbidden();
    }

    public function test_super_admin_bypasses_permissions(): void
    {
        $user = User::factory()->create();
        $user->assignRole(app(RoleService::class)->ensureSuperAdmin());

        $this->actingAs($user)->get('/role')->assertOk();
        $this->actingAs($user)->get('/user')->assertOk();
    }

    public function test_user_create_and_update_with_roles(): void
    {
        $admin = $this->userWith('user.view', 'user.create', 'user.update');
        Role::findOrCreate('kasir', 'web');
        $this->actingAs($admin);

        $this->post('/user', ['name' => 'Budi', 'email' => 'budi@example.test', 'password' => 'rahasia-123', 'roles' => ['kasir']])
            ->assertRedirect('/user');
        $budi = User::query()->where('email', 'budi@example.test')->firstOrFail();
        $this->assertTrue($budi->hasRole('kasir'));

        $this->put("/user/{$budi->id}", ['name' => 'Budi S', 'email' => 'budi@example.test', 'password' => '', 'roles' => []])
            ->assertRedirect('/user');
        $this->assertSame('Budi S', $budi->fresh()->name);
        $this->assertFalse($budi->fresh()->hasRole('kasir'));
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('rahasia-123', $budi->fresh()->password));
    }

    public function test_setting_page_is_open_for_any_logged_in_user_but_not_guests(): void
    {
        $this->get('/setting')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())->get('/setting')->assertOk();
    }
}
