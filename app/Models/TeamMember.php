<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'avatar',
        'tagline',
        'linkedIn',
    ];

    public function getName(): string
    {
        return $this->name;
    }

    public function getAvatar(): string
    {
        return $this->avatar;
    }

    public function getTagline(): string
    {
        return $this->tagline;
    }

    public function getLinkedIn(): string
    {
        return $this->linkedIn;
    }
}
