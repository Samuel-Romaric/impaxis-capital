<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

#[Fillable(['name', 'firstname', 'email', 'password', 'is_blocked', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, InteractsWithMedia, SoftDeletes;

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

    public function isBlocked() 
    {
        if ($this->is_blocked === 0) {
            return true;
        }

        return false;
    }

    public function getStatus() 
    {
        if ($this->isBlocked()) {
            return "Bloqué";
        }

        return "Actif";
    }

    public function isAdmin() 
    {
        if ($this->role === "admin") {
            return true;
        }

        return false;
    }

    public function getRole() 
    {
        if ($this->isAdmin()) {
            return "Administrateur";
        }

        return "Utilisateur";
    }

    public function posts() 
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    public function deleteMediaImage()
    {
        $this->clearMediaCollection('avatar');
    }

    public function getAvatartFullUrl()
    {
        if (is_null($this->getFirstMedia('avatar'))) {
            return asset('/dashboard/assets/images/default-avatar.jpeg');
        }

        return $this->getFirstMedia('avatar')->getFullUrl();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->useFallbackUrl('/dashboard/assets/images/default-avatar.jpeg')
            ->useFallbackPath(public_path('/dashboard/assets/images/default-avatar.jpeg'))
            ->singleFile();
    }
}
