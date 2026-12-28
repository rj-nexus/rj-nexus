<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $roleId = DB::table('rj_roles')
            ->where('slug', 'super-admin')
            ->value('id');

        if (!$roleId) {
            $roleId = DB::table('rj_roles')
                ->whereIn('slug', ['admin', 'super_admin'])
                ->value('id');
        }

        if (!$roleId) {
            return;
        }

        $userIds = DB::table('users')
            ->whereIn('role', ['admin', 'super-admin', 'super_admin'])
            ->pluck('id');

        if ($userIds->isEmpty()) {
            return;
        }

        $rows = [];

        foreach ($userIds as $userId) {
            $exists = DB::table('rj_user_role')
                ->where('user_id', $userId)
                ->where('role_id', $roleId)
                ->exists();

            if (!$exists) {
                $rows[] = [
                    'user_id' => $userId,
                    'role_id' => $roleId,
                ];
            }
        }

        if (!empty($rows)) {
            DB::table('rj_user_role')->insert($rows);
        }
    }

    public function down(): void
    {
    }
};