<?php

namespace Database\Seeders;

use App\Models\Hospital;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $sentosa = Hospital::where('name', 'RS Contoh Sentosa')->firstOrFail();

        $this->makeUser('Admin Contoh', 'admin@aksessehat.test', 'admin');
        $this->makeUser('Petugas Contoh', 'petugas@aksessehat.test', 'petugas', $sentosa->id);
        $pendamping = $this->makeUser('Pendamping Contoh', 'pendamping@aksessehat.test', 'pendamping');

        // Data demo fiktif untuk latihan tim
        $patient = Patient::firstWhere('name', 'Pasien Contoh');

        if (! $patient) {
            $patient = new Patient(['name' => 'Pasien Contoh', 'birth_date' => '1995-05-17']);
            $patient->created_by = $pendamping->id;
            $patient->save();
        }

        $patient->caregivers()->syncWithoutDetaching([$pendamping->id]);

        $patient->communicationProfile()->updateOrCreate([], [
            'disability_types' => ['tuli'],
            'preferred_methods' => ['bisindo', 'tulisan'],
            'needs_interpreter' => true,
            'needs_companion' => false,
            'notes' => 'Data contoh fiktif.',
        ]);

        $visit = $patient->visits()->firstOrCreate(
            ['hospital_id' => $sentosa->id, 'department' => 'Poli Umum'],
            ['scheduled_at' => now()->addDays(3), 'status' => 'terjadwal']
        );

        $visit->serviceRequests()->firstOrCreate(
            ['type' => 'juru_bahasa_isyarat'],
            ['status' => 'diminta']
        );
    }

    private function makeUser(string $name, string $email, string $role, ?int $hospitalId = null): User
    {
        $user = User::firstOrNew(['email' => $email]);

        $user->forceFill([
            'name' => $name,
            'role' => $role,
            'hospital_id' => $hospitalId,
            'password' => 'password',
            'email_verified_at' => now(),
        ])->save();

        return $user;
    }
}