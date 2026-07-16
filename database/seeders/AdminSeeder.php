<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Пас аз иҷрои ин сидер шумо метавонед бо
     * почта: admin@kitob.tj
     * парол: admin12345
     * ба админка ворид шавед. Ин парол-ро ҳатман иваз кунед!
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kitob.tj'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin12345'),
                'balance' => 0,
                'is_admin' => true,
            ]
        );
    }
}
