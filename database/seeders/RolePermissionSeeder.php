<?php

// database/seeders/RolePermissionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Crear permisos
        $permissions = [
            // Usuarios
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            
            // Cursos
            'courses.view',
            'courses.create',
            'courses.edit',
            'courses.delete',
            
            // Secciones
            'sections.manage',
            
            // Videos
            'videos.manage',
            
            // Preguntas
            'questions.manage',
            
            // Evaluaciones
            'evaluations.view',
            'evaluations.grade',
            
            // Asignación de cursos
            'courses.assign',
            
            // Ver reportes
            'reports.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);

        }

        // Crear roles y asignar permisos
        
        // ADMINISTRADOR - Acceso total
        $adminRole = Role::firstOrCreate(['name' => 'administrador']);
        $adminRole->givePermissionTo(Permission::all());

        // INSTRUCTOR - Puede ver y gestionar contenido
        $instructorRole = Role::create(['name' => 'instructor']);
        $instructorRole->givePermissionTo([
            'courses.view',
            'courses.create',
            'courses.edit',
            'sections.manage',
            'videos.manage',
            'questions.manage',
            'evaluations.view',
            'reports.view',
        ]);

        // COLABORADOR - Solo acceso a sus cursos
        $colaboradorRole = Role::create(['name' => 'colaborador']);
        $colaboradorRole->givePermissionTo([
            'courses.view',
        ]);

        // Crear usuarios de ejemplo
        
        // Usuario Administrador
        $admin = User::create([
            'name' => 'Administrador Sistema',
            'email' => 'admin@empresa.com',
            'password' => Hash::make('12345678'), // DNI de ejemplo: 12345678
            'is_active' => true,
        ]);
        $admin->assignRole('administrador');

        // Usuario Colaborador 1
        $colaborador1 = User::create([
            'name' => 'Juan Pérez García',
            'email' => 'juan.perez@empresa.com',
            'password' => Hash::make('12345678'), // DNI de ejemplo: 45678901
            'is_active' => true,
        ]);
        $colaborador1->assignRole('colaborador');

        // Usuario Colaborador 2
        $colaborador2 = User::create([
            'name' => 'María González López',
            'email' => 'maria.gonzalez@empresa.com',
            'password' => Hash::make('12345678'), // DNI de ejemplo: 56789012
            'is_active' => true,
        ]);
        $colaborador2->assignRole('colaborador');

        // Usuario Colaborador 3
        $colaborador3 = User::create([
            'name' => 'Carlos Rodríguez Martínez',
            'email' => 'carlos.rodriguez@empresa.com',
            'password' => Hash::make('12345678'), // DNI de ejemplo: 67890123
            'is_active' => true,
        ]);
        $colaborador3->assignRole('colaborador');

        // Usuario Instructor 1
        $instructor1 = User::create([
            'name' => 'Ana Martínez Silva',
            'email' => 'ana.martinez@empresa.com',
            'password' => Hash::make('12345678'), // DNI de ejemplo: 78901234
            'is_active' => true,
        ]);
        $instructor1->assignRole('instructor');

        // Usuario Instructor 2
        $instructor2 = User::create([
            'name' => 'Luis Fernández Torres',
            'email' => 'luis.fernandez@empresa.com',
            'password' => Hash::make('12345678'), // DNI de ejemplo: 89012345
            'is_active' => true,
        ]);
        $instructor2->assignRole('instructor');

        $this->command->info('✓ Roles y permisos creados correctamente');
        $this->command->info('✓ 6 usuarios de ejemplo creados');
        $this->command->info('');
        $this->command->info('CREDENCIALES DE ACCESO:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('Administrador:');
        $this->command->info('  Email: admin@empresa.com');
        $this->command->info('  DNI: 12345678');
        $this->command->info('');
        $this->command->info('Colaboradores:');
        $this->command->info('  juan.perez@empresa.com     | DNI: 12345678');
        $this->command->info('  maria.gonzalez@empresa.com | DNI: 12345678');
        $this->command->info('  carlos.rodriguez@empresa.com | DNI: 12345678');
        $this->command->info('');
        $this->command->info('Instructores:');
        $this->command->info('  ana.martinez@empresa.com   | DNI: 12345678');
        $this->command->info('  luis.fernandez@empresa.com | DNI: 12345678');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}