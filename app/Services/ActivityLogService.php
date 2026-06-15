<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogService
{
    public static function log(
        string $action,
        ?string $description = null,
        ?User $user = null,
        ?string $referenceType = null,
        ?int $referenceId = null
    ): ActivityLog {
        $user = $user ?? auth()->user();

        return ActivityLog::create([
            'organization_id' => $user?->organization_id,
            'user_id' => $user?->id,
            'action' => $action,
            'description' => $description,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
        ]);
    }

    public static function login(User $user): ActivityLog
    {
        return self::log('login', "User {$user->name} login", $user);
    }

    public static function logout(User $user): ActivityLog
    {
        return self::log('logout', "User {$user->name} logout", $user);
    }

    public static function loanApproval(string $loanRef, string $status, User $approver): ActivityLog
    {
        return self::log(
            "loan-{$status}",
            "Pengurus {$approver->name} {$status} pinjaman {$loanRef}",
            $approver,
            'loan',
        );
    }

}