<?php

namespace Database\Seeders;

use App\Models\User;
use App\RoleName;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * No usa factories (Faker es dependencia de desarrollo y no existe en produccion).
     * La contrasena de las cuentas de ejemplo viene de la variable SEED_PASSWORD.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $password = env('SEED_PASSWORD') ?: Str::random(32);

        $this->cuenta('Test User', 'admin@example.com', $password, RoleName::Admin);
        $this->cuenta('Client User', 'client@example.com', $password, RoleName::Cliente);

        $this->call(ClassificationSeeder::class);
        $this->call(ProductSeeder::class);
    }

    private function cuenta(string $name, string $email, string $password, RoleName $role): void
    {
        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->forceFill([
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ])->save();
        } elseif (env('SEED_PASSWORD')) {
            // Si la cuenta ya existe, se le aplica la contrasena definida en SEED_PASSWORD.
            $user->forceFill(['password' => Hash::make($password)])->save();
        }

        $user->assignRole($role);
    }
}
