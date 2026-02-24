<?php

namespace App\Imports;

use App\Models\Persona;
use App\Models\User;
use Spatie\Permission\Models\Role;use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UsersImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // Skip the header row if it exists
        $rows = $rows->slice(1);

        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                // Ensure the row has the expected number of columns
                if (count($row) < 5) continue;

                // Create Persona
                $persona = new Persona();
                $persona->paterno = $row[0] ?? '';
                $persona->materno = $row[1] ?? '';
                $persona->nombres = $row[2] ?? '';
                $persona->nrodocumento = $this->extractDocumentNumber($row[3] ?? '');
                $persona->save();

                // Create User
                $user = new User();
                $user->name = $row[3] ?? ''; // Using document number as username
                $user->password = Hash::make($this->formatPassword($row[4] ?? ''));
                $user->per_id = $persona->id;
                
                // Assign default role
                $role = Role::where('name', 'USUARIO')->first();
                $user->save();
                if ($role) {
                    $user->roles()->sync($role->id);
                }
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // Helper method to extract document number
    private function extractDocumentNumber($input)
    {
        // Remove any non-numeric characters
        return preg_replace('/[^0-9]/', '', $input);
    }

    // Helper method to format password
    private function formatPassword($input)
    {
        // If input is a date, replace slashes and use as password
        $formattedPassword = str_replace('/', '', $input);
        
        // If password is too short, you might want to add a prefix
        return strlen($formattedPassword) < 6 ? 'User' . $formattedPassword : $formattedPassword;
    }
}