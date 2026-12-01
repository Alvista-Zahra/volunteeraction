<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function eventDibuat(): HasMany
    {
        return $this->hasMany(Event::class, 'created_by', 'user_id');
    }

    public function eventDiikuti(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_registrations', 'user_id', 'event_id')->withTimestamps();
    }

    public function eventDisukai(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_likes', 'user_id', 'event_id')->withTimestamps();
    }

    public function menyukai(Event $event): bool
    {
        // Relasi dimuat sekali lalu dipakai ulang untuk semua kartu event
        return $this->eventDisukai->contains($event->event_id);
    }
}
