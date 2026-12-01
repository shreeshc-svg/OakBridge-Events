<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SponsorGroup extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    /**
     * Logo cards are one size everywhere; this only decides whether the group starts its
     * own row ('large') or may sit beside the next group. 'medium' is kept for old rows.
     */
    public const SIZES = [
        'large'  => ['label' => 'Own row', 'class' => 'col-lg-7 col-md-6 col-sm-12'],
        'small'  => ['label' => 'Can share a row', 'class' => 'col-lg-4 col-md-6 col-sm-12'],
        'medium' => ['label' => 'Can share a row', 'class' => 'col-lg-5 col-md-6 col-sm-12', 'hidden' => true],
    ];

    public function sponsors()
    {
        return $this->hasMany(Sponsor::class)->orderBy('sort_order')->orderBy('id');
    }

    public function activeSponsors()
    {
        return $this->sponsors()->where('is_active', true);
    }

    public function columnClass(): string
    {
        return self::SIZES[$this->logo_size]['class'] ?? self::SIZES['small']['class'];
    }
}
