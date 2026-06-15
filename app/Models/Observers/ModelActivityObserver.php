<?php

namespace App\Models\Observers;

use App\Models\ActivityLog;
use App\Models\Loan;
use App\Models\Saving;
use App\Models\SavingsTransaction;
use Illuminate\Database\Eloquent\Model;

class ModelActivityObserver
{
    public function created(Model $model): void
    {
        if (!auth()->check()) {
            return;
        }

        $action = $this->getAction($model, 'created');
        if (!$action) {
            return;
        }

        $user = auth()->user();

        ActivityLog::create([
            'organization_id' => $model->organization_id ?? $user->organization_id,
            'user_id' => $user->id,
            'action' => $action,
            'description' => $this->getDescription($model, 'created'),
            'reference_type' => get_class($model),
            'reference_id' => $model->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function updated(Model $model): void
    {
        if (!auth()->check()) {
            return;
        }

        $action = $this->getAction($model, 'updated');
        if (!$action) {
            return;
        }

        $user = auth()->user();

        ActivityLog::create([
            'organization_id' => $model->organization_id ?? $user->organization_id,
            'user_id' => $user->id,
            'action' => $action,
            'description' => $this->getDescription($model, 'updated'),
            'reference_type' => get_class($model),
            'reference_id' => $model->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function deleted(Model $model): void
    {
        if (!auth()->check()) {
            return;
        }

        $action = $this->getAction($model, 'deleted');
        if (!$action) {
            return;
        }

        $user = auth()->user();

        ActivityLog::create([
            'organization_id' => $model->organization_id ?? $user->organization_id,
            'user_id' => $user->id,
            'action' => $action,
            'description' => $this->getDescription($model, 'deleted'),
            'reference_type' => get_class($model),
            'reference_id' => $model->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    private function getAction(Model $model, string $event): ?string
    {
        $class = class_basename($model);

        return match (true) {
            $model instanceof Loan => "loan-{$event}",
            $model instanceof Saving => "saving-{$event}",
            $model instanceof SavingsTransaction => match ($event) {
                'created' => "savings-transaction-created",
                'updated' => "savings-transaction-updated",
                default => null,
            },
            default => strtolower($class) . "-{$event}",
        };
    }

    private function getDescription(Model $model, string $event): string
    {
        $userName = auth()->user()?->name ?? 'System';
        $className = class_basename($model);

        $identifier = match (true) {
            $model instanceof Loan => "pinjaman #{$model->id}",
            $model instanceof Saving => "simpanan {$model->type} #{$model->id}",
            $model instanceof SavingsTransaction => "transaksi simpanan #{$model->id}",
            method_exists($model, 'getDescriptionForActivity') => $model->getDescriptionForActivity(),
            default => "{$className} #{$model->id}",
        };

        $eventLabel = match ($event) {
            'created' => 'membuat',
            'updated' => 'mengubah',
            'deleted' => 'menghapus',
            default => $event,
        };

        return "{$userName} {$eventLabel} {$identifier}";
    }
}