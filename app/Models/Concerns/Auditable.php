<?php

namespace App\Models\Concerns;

use App\Support\Audit;

/**
 * Pasang trait ini di model supaya setiap create / update / delete
 * otomatis tercatat di audit trail beserta nilai lama dan barunya.
 *
 * Model bisa mengatur:
 *   protected string $auditCategory = 'room';
 *   protected array $auditExclude = ['last_login_at'];
 *   public function auditLabel(): string { return 'Kamar ' . $this->name; }
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            Audit::log('created', $model->auditCategory(), 'Menambahkan ' . $model->auditLabel(), $model,
                collect($model->getAttributes())->map(fn ($v) => ['old' => null, 'new' => $v])->all());
        });

        static::updated(function ($model) {
            $changes = [];
            foreach ($model->getChanges() as $field => $new) {
                $changes[$field] = ['old' => $model->getOriginal($field), 'new' => $new];
            }
            unset($changes['updated_at']);
            foreach ($model->auditExcludedFields() as $field) {
                unset($changes[$field]);
            }

            if ($changes) {
                Audit::log('updated', $model->auditCategory(), 'Mengubah ' . $model->auditLabel(), $model, $changes);
            }
        });

        static::deleted(function ($model) {
            Audit::log('deleted', $model->auditCategory(), 'Menghapus ' . $model->auditLabel(), $model,
                collect($model->getAttributes())->map(fn ($v) => ['old' => $v, 'new' => null])->all());
        });
    }

    public function auditCategory(): string
    {
        return property_exists($this, 'auditCategory') ? $this->auditCategory : 'content';
    }

    /** Field yang perubahannya tidak perlu dicatat (mis. last_login_at). */
    public function auditExcludedFields(): array
    {
        return property_exists($this, 'auditExclude') ? $this->auditExclude : [];
    }

    public function auditLabel(): string
    {
        return class_basename($this) . ' #' . $this->getKey();
    }
}
