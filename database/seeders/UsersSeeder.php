<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    protected string $pw = 'Hades666';

    protected string $email = 'kees.hessels@gmail.com';

    public function users(): array
    {
        $users = [];
        // note: permissions and roles are defined in the constants file

        $user['name'] = 'KC Hessels';
        $user['status'] = 'active';
        $user['whatsapp_number'] = '+506 61073424';
        $user['email_verified_at'] = Carbon::now()->toIso8601String();
        $user['email'] = $this->email;
        $user['password'] = Hash::make($this->pw);
        $user['super_admin'] = true;
        $user['roles'] = config('constants.roles');
        $user['permissions'] = config('constants.permissions');
        $users[] = $user;

        $user['name'] = 'single product user';
        $user['status'] = 'active';
        $user['whatsapp_number'] = '+506 61073424';
        $user['email_verified_at'] = Carbon::now()->toIso8601String();
        $user['email'] = 'spu@myshop.com';
        $user['password'] = Hash::make($this->pw);
        $user['super_admin'] = false;
        $user['roles'] = [['name' => 'single product user']];

        $users[] = $user;

        $user['name'] = 'multiple product user';
        $user['status'] = 'active';
        $user['whatsapp_number'] = '+506 63249284';
        $user['email_verified_at'] = Carbon::now()->toIso8601String();
        $user['email'] = 'mpu@hotmail.com';
        $user['password'] = Hash::make($this->pw);
        $user['super_admin'] = false;
        $user['roles'] = [['name' => 'multiple product user']];

        $users[] = $user;

        $user['name'] = 'corporate product user';
        $user['status'] = 'active';
        $user['whatsapp_number'] = '+506 63249284';
        $user['email_verified_at'] = Carbon::now()->toIso8601String();
        $user['email'] = 'cpu@hotmail.com';
        $user['password'] = Hash::make($this->pw);
        $user['super_admin'] = false;
        $user['roles'] = [['name' => 'corporate product user']];

        $users[] = $user;

        $user['name'] = 'distributor';
        $user['status'] = 'active';
        $user['whatsapp_number'] = '+506 63249284';
        $user['email_verified_at'] = Carbon::now()->toIso8601String();
        $user['email'] = 'distributor@hotmail.com';
        $user['password'] = Hash::make($this->pw);
        $user['super_admin'] = false;
        $user['roles'] = [['name' => 'distributor']];

        $users[] = $user;
        return $users;
    }

    public function run(): void
    {
        $superAdminPassword = $this->command->ask('Set admin password', $this->pw);
        $superAdminEmail = $this->command->ask('Set admin email', $this->email);
        $this->command->info('Credentials for Kees Hessels ( '.$superAdminEmail.' ): '.$superAdminPassword);
        $this->command->info('*******');

        foreach ($this->users() as $aUser) {
            if ($aUser['super_admin']) {
                $aUser['email'] = $superAdminEmail;
                $aUser['password'] = Hash::make($superAdminPassword);
            }
            $roles = $aUser['roles'];
            $permissions = [];
            if (! empty($aUser['permissions'])) {
                $permissions = $aUser['permissions'];

            }
            unset($aUser['permissions']);
            unset($aUser['roles']);
            unset($aUser['super_admin']);
            $user = User::create($aUser);
            foreach ($roles as $role) {
                $user->assignRole($role['name']);
            }
            foreach ($permissions as $permission) {
                $user->givePermissionTo($permission);
            }
        }
    }
}
