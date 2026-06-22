<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Delete existing admin if any
        Admin::where('email', 'admin@sarahs.com')->delete();
        
        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@sarahs.com',
            'password' => Hash::make('admin123'),
        ]);
        
        $this->command->info('✅ Admin user created successfully!');
        $this->command->info('📧 Email: admin@sarahs.com');
        $this->command->info('🔑 Password: admin123');
    }
}