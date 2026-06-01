<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use Database\Seeders\RolesAndUsersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiUserLevelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndUsersSeeder::class);
    }

    public function test_login_redirects_each_role_to_their_dashboard(): void
    {
        $credentials = [
            'superadmin@example.test' => 'super-admin.dashboard',
            'admin@example.test' => 'admin.dashboard',
            'user@example.test' => 'user.dashboard',
        ];

        foreach ($credentials as $email => $route) {
            Auth::guard('web')->logout();
            $this->flushSession();

            $response = $this->post('/login', [
                'email' => $email,
                'password' => match ($email) {
                    'superadmin@example.test' => 'SuperAdmin#12345',
                    'admin@example.test' => 'Admin#12345',
                    default => 'User#12345',
                },
            ]);

            $response->assertRedirect(route($route, absolute: false));
        }
    }

    public function test_role_middleware_blocks_wrong_dashboard_access(): void
    {
        $user = User::where('email', 'user@example.test')->firstOrFail();

        $this->actingAs($user)
            ->get(route('super-admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('user.dashboard'))
            ->assertOk();
    }

    public function test_public_contents_are_available_to_guests_but_drafts_are_hidden(): void
    {
        $admin = User::where('email', 'admin@example.test')->firstOrFail();

        $published = Content::create([
            'user_id' => $admin->id,
            'title' => 'Konten Publik',
            'slug' => 'konten-publik',
            'excerpt' => 'Ringkasan konten publik.',
            'body' => 'Isi konten publik.',
            'published_at' => now(),
        ]);

        $draft = Content::create([
            'user_id' => $admin->id,
            'title' => 'Konten Draft',
            'slug' => 'konten-draft',
            'excerpt' => 'Ringkasan konten draft.',
            'body' => 'Isi konten draft.',
        ]);

        $this->get(route('contents.public.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->get(route('contents.public.show', $published))->assertOk();
        $this->get(route('contents.public.show', $draft))->assertNotFound();
    }

    public function test_admin_can_only_manage_their_own_contents(): void
    {
        $owner = User::where('email', 'admin@example.test')->firstOrFail();
        $otherAdmin = User::factory()->create();
        $otherAdmin->assignRole('admin');

        $content = Content::create([
            'user_id' => $otherAdmin->id,
            'title' => 'Konten Admin Lain',
            'slug' => 'konten-admin-lain',
            'body' => 'Tidak boleh diedit admin lain.',
        ]);

        $this->actingAs($owner)
            ->get(route('admin.contents.edit', $content))
            ->assertForbidden();
    }

    public function test_content_changes_are_audited(): void
    {
        $admin = User::where('email', 'admin@example.test')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.contents.store'), [
                'title' => 'Konten Audit',
                'excerpt' => 'Ringkasan audit.',
                'body' => 'Isi konten audit.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.contents.index'));

        $content = Content::where('title', 'Konten Audit')->firstOrFail();

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'event' => 'content.created',
            'subject_type' => Content::class,
            'subject_id' => $content->id,
        ]);
    }

    public function test_super_admin_can_import_users_from_csv(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.test')->firstOrFail();

        $csv = implode("\n", [
            'name,email,password,role,balance',
            'Imported User,imported@example.test,Password#123,user,125000.50',
            'Imported Admin,imported-admin@example.test,Password#123,admin,250000',
            'Duplicate User,user@example.test,Password#123,user,10000',
            'Invalid Role,invalid-role@example.test,Password#123,manager,10000',
        ]);

        $response = $this->actingAs($superAdmin)
            ->post(route('super-admin.users.import'), [
                'csv_file' => UploadedFile::fake()->createWithContent('users.csv', $csv),
            ]);

        $response
            ->assertRedirect(route('super-admin.users.index'))
            ->assertSessionHas('import_report', function (array $report): bool {
                return $report['created'] === 2 && $report['skipped'] === 2;
            });

        $importedUser = User::where('email', 'imported@example.test')->firstOrFail();
        $importedAdmin = User::where('email', 'imported-admin@example.test')->firstOrFail();

        $this->assertTrue(Hash::check('Password#123', $importedUser->password));
        $this->assertTrue($importedUser->hasRole('user'));
        $this->assertSame('125000.50', $importedUser->balance);
        $this->assertTrue($importedAdmin->hasRole('admin'));
        $this->assertSame('250000.00', $importedAdmin->balance);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'event' => 'user.imported',
            'subject_type' => User::class,
            'subject_id' => $importedUser->id,
        ]);
    }

    public function test_super_admin_can_create_admin_and_user_with_balance(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.test')->firstOrFail();

        $this->actingAs($superAdmin)
            ->post(route('super-admin.users.store'), [
                'name' => 'Balanced Admin',
                'email' => 'balanced-admin@example.test',
                'password' => 'Password#123',
                'role' => 'admin',
                'balance' => '750000.75',
            ])
            ->assertRedirect(route('super-admin.users.index'));

        $admin = User::where('email', 'balanced-admin@example.test')->firstOrFail();

        $this->assertTrue($admin->hasRole('admin'));
        $this->assertSame('750000.75', $admin->balance);
    }

    public function test_super_admin_can_have_balance(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.test')->firstOrFail();

        $this->actingAs($superAdmin)
            ->post(route('super-admin.users.store'), [
                'name' => 'No Balance Super Admin',
                'email' => 'no-balance-superadmin@example.test',
                'password' => 'Password#123',
                'role' => 'super_admin',
                'balance' => '999999',
            ])
            ->assertRedirect(route('super-admin.users.index'));

        $created = User::where('email', 'no-balance-superadmin@example.test')->firstOrFail();

        $this->assertTrue($created->hasRole('super_admin'));
        $this->assertSame('999999.00', $created->balance);
    }

    public function test_super_admin_can_suspend_and_activate_user_accounts(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.test')->firstOrFail();
        $user = User::where('email', 'user@example.test')->firstOrFail();

        $this->actingAs($superAdmin)
            ->patch(route('super-admin.users.suspend', $user))
            ->assertRedirect(route('super-admin.users.index'));

        $this->assertNotNull($user->fresh()->suspended_at);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'event' => 'user.suspended',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);

        Auth::guard('web')->logout();
        $this->flushSession();

        $this->post('/login', [
            'email' => 'user@example.test',
            'password' => 'User#12345',
        ])
            ->assertSessionHasErrors([
                'email' => 'Akun Anda sedang disuspend. Hubungi administrator.',
            ]);
        $this->assertGuest();

        $this->actingAs($superAdmin)
            ->patch(route('super-admin.users.activate', $user))
            ->assertRedirect(route('super-admin.users.index'));

        $this->assertNull($user->fresh()->suspended_at);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $superAdmin->id,
            'event' => 'user.activated',
            'subject_type' => User::class,
            'subject_id' => $user->id,
        ]);

        Auth::guard('web')->logout();
        $this->flushSession();

        $this->post('/login', [
            'email' => 'user@example.test',
            'password' => 'User#12345',
        ])->assertRedirect(route('user.dashboard', absolute: false));
    }

    public function test_super_admin_cannot_suspend_their_own_account(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.test')->firstOrFail();

        $this->actingAs($superAdmin)
            ->patch(route('super-admin.users.suspend', $superAdmin))
            ->assertSessionHas('status', 'Anda tidak bisa suspend akun sendiri.');

        $this->assertNull($superAdmin->fresh()->suspended_at);
    }

    public function test_super_admin_role_cannot_be_suspended(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.test')->firstOrFail();
        $anotherSuperAdmin = User::factory()->create([
            'email' => 'another-superadmin@example.test',
        ]);
        $anotherSuperAdmin->assignRole('super_admin');

        $this->actingAs($superAdmin)
            ->patch(route('super-admin.users.suspend', $anotherSuperAdmin))
            ->assertSessionHas('status', 'Akun super admin tidak boleh disuspend.');

        $this->assertNull($anotherSuperAdmin->fresh()->suspended_at);
    }
}
