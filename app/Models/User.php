<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
public function getAvatarUrlAttribute(): string
{
    $total = 5;
    $index = ($this->id % $total) + 1;

    $extensions = ['jpg', 'jpeg', 'png'];
    foreach ($extensions as $ext) {
        if (file_exists(public_path('images/avatars/' . $index . '.' . $ext))) {
            return asset('images/avatars/' . $index . '.' . $ext);
        }
    }

    return asset('images/avatars/default.jpg');
}
}
