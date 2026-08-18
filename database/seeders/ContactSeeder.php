<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        Contact::create([
            'prenom' => 'Awa',
            'nom' => 'Diop',
            'email' => 'awa.diop@example.com',
            'telephone' => '+221 77 000 00 01'
        ]);

        Contact::create([
            'prenom' => 'Mamadou',
            'nom' => 'Fall',
            'email' => 'mamadou.fall@example.com',
            'telephone' => '+221 76 000 00 02'
        ]);

        Contact::create([
            'prenom' => 'Fatou',
            'nom' => 'Ndiaye',
            'email' => 'fatou.ndiaye@example.com',
            'telephone' => '+221 78 000 00 03'
        ]);
    }
}