<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $u = User::firstOrNew(['email' => 'admin@printify.test']);
        $u->forceFill(['name' => 'Admin Printify', 'password' => 'admin12345', 'is_admin' => true])->save();
    }
}
