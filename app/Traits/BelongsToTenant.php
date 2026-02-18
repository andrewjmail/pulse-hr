<?php 

namespace App\Traits;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (app()->bound('currentCompany')) {
                $builder->where('company_id', app('currentCompany')->id);
            }
        });

        // 2. AUTO-SAVE: Every time you create a new record, 
        // the company_id is set automatically.
        static::creating(function ($model) {
            if (app()->bound('currentCompany')) {
                $model->company_id = app('currentCompany')->id;
            }
        });
    }

    /**
     * Relationship back to the Company.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}