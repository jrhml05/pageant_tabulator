<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'panel',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isJudge(): bool
    {
        return $this->role === 'judge';
    }

    /**
     * Judges in seat order: reports label them Judge 1, 2, ... by account creation. With a panel
     * (a stage key from config/pageant.php), only the judges who score that stage.
     */
    public function scopeJudges(Builder $query, ?string $panel = null): Builder
    {
        return $query->where('role', 'judge')
            ->when($panel, fn (Builder $query) => $query->where('panel', $panel))
            ->orderBy('id');
    }

    public function panelLabel(): ?string
    {
        return $this->panel ? config("pageant.stages.{$this->panel}") : null;
    }
}
