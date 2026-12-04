<?php

namespace App\Models;
use App\Models\Scatergory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'image',
        'excerpt',
        'body',
        'user_id',
        'meta_title',
        'meta_description',
        'meta_keyword',
        'featured',
        'published',
        'disable_comment',
        'views',
        'timeline',
        'date',
        'end_time',
        'venue',
        'agenda_file',
        'seat_target',
    ];

    // protected $casts = [
    //     'timeline' => 'array'
    // ];

    protected $casts = [
        'date' => 'datetime',
        'report_visible' => 'boolean',
        'show_schedule_button' => 'boolean',
        'report_updated_at' => 'datetime',
    ];


    public function bookings()
    {
        return $this->hasMany(Booking::class, 'service_id');
    }

    /** Sessions in the Admin > Events > Schedules format (see App\Support\Schedule). */
    public function sessions(): array
    {
        return \App\Support\Schedule::sessions($this->timeline);
    }

    public function scategories()
    {
        return $this->belongsToMany(Scategory::class);
    }



    // ------------------------------------------------------------ report

    /** Where the stored report PDF lives (outside the web-readable folders). */
    public function reportPath(): ?string
    {
        return $this->report_file ? storage_path('app/event-reports/' . basename($this->report_file)) : null;
    }

    public function hasReportFile(): bool
    {
        return $this->report_file && is_file($this->reportPath());
    }

    /** The Report button's target for visitors: the view-only viewer for a PDF, else the link. */
    public function reportLink(): ?string
    {
        if (! $this->report_visible) {
            return null;
        }
        if ($this->hasReportFile()) {
            return route('event.report', $this->slug);
        }

        return $this->report_url ?: null;
    }

    public function reportLabel(): string
    {
        return $this->report_label ?: 'Report';
    }
}
