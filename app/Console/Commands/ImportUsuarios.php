<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Persona;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class ImportUsuarios extends Command
{
    protected $signature = 'import:usuarios {file}'; // Archivo como argumento
    protected $description = 'Importa usuarios desde un archivo CSV';

    public function handle()
    {
        $filePath = $this->argument('file'); // Ruta del archivo
        if (!file_exists($filePath)) {
            $this->error("El archivo no existe: {$filePath}");
            return;
        }

        // Abrir el archivo
        $file = fopen($filePath, 'r');
        if (!$file) {
            $this->error("No se pudo abrir el archivo.");
            return;
        }

        $rowCount = 0;
        while (($data = fgetcsv($file, 0, ';')) !== false) {
            $rowCount++;

            // Validar que tenga todas las columnas esperadas
            if (count($data) < 5) {
                $this->warn("Fila {$rowCount} con formato incorrecto. Saltada.");
                continue;
            }

            try {
                [$paterno, $materno, $nombres, $usuario, $clave] = $data;

                // Crear nueva persona
                $lastIdP = Persona::max('id');
                $newIdP = $lastIdP ? $lastIdP + 1 : 1;

                $persona = new Persona();
                $persona->id = $newIdP;
                $persona->nombres = $nombres;
                $persona->paterno = $paterno;
                $persona->materno = $materno;
                $persona->nrodocumento = $usuario; // Suponiendo que "usuario" es único
                $persona->save();

                // Crear nuevo usuario
                $lastId = User::max('id');
                $newId = $lastId ? $lastId + 1 : 1;

                $user = new User();
                $user->id = $newId;
                $user->name = $usuario;
                $user->password = Hash::make($clave);
                $user->per_id = $newIdP;

                // Asignar rol
                $role = Role::where('name', 'USUARIO')->first();
                if ($role) {
                    $user->roles()->sync($role->id);
                }
                $user->save();

                $this->info("Usuario '{$usuario}' importado con éxito.");
            } catch (\Exception $e) {
                $this->error("Error en la fila {$rowCount}: {$e->getMessage()}");
            }
        }

        fclose($file);
        $this->info("Importación completada. Total filas procesadas: {$rowCount}");
    }
}
