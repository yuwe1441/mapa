<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'barangays';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'code',
        'name'
    ];
    
    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;



    /**
     * Get all cases for this barangay
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function cases()
    {
        return $this->hasMany(\App\Models\CaseModel::class, 'case_designation');
    }
    
    /**
     * Get all barangays ordered by name.
     *
     * @param  bool  $withTrashed
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getForDropdown($withTrashed = false)
    {
        $query = self::query();
        
        if ($withTrashed) {
            $query->withTrashed();
        }
        
        return $query->orderBy('name')->pluck('name', 'id');
    }
}
