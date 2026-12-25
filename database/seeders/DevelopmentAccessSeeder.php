<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Person;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DevelopmentAccessSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::query()->updateOrCreate(
            ['slug' => 'escola-demo'],
            ['name' => 'Escola de Demonstração', 'status' => 'active'],
        );

        $permissionCatalog = [
            'users.manage' => ['Gerenciar usuários', 'identity'],
            'roles.manage' => ['Gerenciar papéis e permissões', 'identity'],
            'people.view' => ['Consultar pessoas', 'people'],
            'people.manage' => ['Gerenciar pessoas', 'people'],
            'academic.manage' => ['Gerenciar estrutura acadêmica', 'academic'],
            'grades.manage' => ['Lançar e corrigir notas', 'grades'],
            'attendance.manage' => ['Registrar frequência', 'attendance'],
            'reports.review' => ['Revisar boletins', 'reports'],
            'reports.publish' => ['Publicar boletins', 'reports'],
            'documents.manage' => ['Gerenciar documentos', 'documents'],
            'documents.review' => ['Revisar documentos', 'documents'],
            'announcements.manage' => ['Publicar comunicados', 'announcements'],
        ];

        $permissions = collect($permissionCatalog)->mapWithKeys(function (array $definition, string $name) {
            return [$name => Permission::query()->updateOrCreate(
                ['name' => $name],
                ['label' => $definition[0], 'module' => $definition[1]],
            )];
        });

        $rolePermissions = [
            'admin_escolar' => array_keys($permissionCatalog),
            'secretaria' => ['users.manage', 'people.view', 'people.manage', 'academic.manage', 'reports.review', 'reports.publish', 'documents.manage', 'announcements.manage'],
            'coordenacao' => ['people.view', 'academic.manage', 'grades.manage', 'attendance.manage', 'reports.review', 'documents.review', 'announcements.manage'],
            'professor' => ['people.view', 'grades.manage', 'attendance.manage', 'documents.manage'],
            'responsavel' => [],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = Role::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'name' => $roleName],
                ['label' => str($roleName)->replace('_', ' ')->title(), 'is_system' => true],
            );

            $role->permissions()->sync($permissions->only($permissionNames)->pluck('id')->all());
        }

        $accounts = [
            ['admin@eben.test', 'Admin EBEN Demo', 'admin_escolar', 'Administrador de demonstração'],
            ['secretaria@eben.test', 'Secretaria Demo', 'secretaria', 'Secretaria de demonstração'],
            ['coordenacao@eben.test', 'Coordenação Demo', 'coordenacao', 'Coordenação de demonstração'],
            ['professor@eben.test', 'Professor Demo', 'professor', 'Professor de demonstração'],
            ['responsavel@eben.test', 'Responsável Demo', 'responsavel', 'Responsável fictício'],
        ];

        foreach ($accounts as [$email, $name, $roleName, $personName]) {
            $user = User::query()->updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('eben-demo-2026'), 'active' => true],
            );

            $tenant->users()->syncWithoutDetaching([$user->id => ['status' => 'active']]);
            $user->person()->updateOrCreate([], [
                'tenant_id' => $tenant->id,
                'full_name' => $personName,
                'email' => $email,
                'status' => 'active',
            ]);

            $role = Role::query()->where('tenant_id', $tenant->id)->where('name', $roleName)->firstOrFail();
            $user->roles()->syncWithoutDetaching([$role->id => ['tenant_id' => $tenant->id]]);
        }
    }
}
