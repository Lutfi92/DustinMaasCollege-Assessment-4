<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Catalogus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Database wordt gevuld met testdata...');
        $this->command->newLine();

        // Verwijder bestaande test user als die er al is
        User::where('email', 'jd@maascollege.nl')->delete();

        // Maak test user aan
        User::create([
            'name' => 'John Doe',
            'email' => 'jd@maascollege.nl',
            'password' => Hash::make('MijnDevelopmentOpdracht0@!'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Test gebruiker aangemaakt:');
        $this->command->info('   Email: jd@maascollege.nl');
        $this->command->info('   Wachtwoord: MijnDevelopmentOpdracht0@!');
        $this->command->newLine();

        // Maak 15 extra random users aan
        $this->command->info('👥 Extra gebruikers aanmaken...');
        User::factory()->count(15)->create();
        $this->command->info('✅ 15 extra gebruikers aangemaakt');
        $this->command->newLine();

        // Maak 75 catalogus items aan (ruim meer dan 50)
        $this->command->info('📦 Catalogus items aanmaken...');
        Catalogus::factory()->count(75)->create();
        $this->command->info('✅ 75 catalogus items aangemaakt');
        $this->command->newLine();

        // Samenvattingen
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('📊 Database gevuld met:');
        $this->command->info('   • ' . User::count() . ' gebruikers');
        $this->command->info('   • ' . Catalogus::count() . ' catalogus items');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}
