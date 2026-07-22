<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'username', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Dapatkan atribut yang harus di-cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Mengecek apakah user memiliki role tertentu.
     *
     * @param string|array $role
     * @return bool
     */
    public function hasRole($role): bool
    {
        if (is_array($role)) {
            return in_array($this->role, $role);
        }
        return $this->role === $role;
    }

    /**
     * Menetapkan role ke user.
     *
     * @param string $role
     * @return $this
     */
    public function assignRole(string $role): self
    {
        $this->update(['role' => $role]);
        return $this;
    }

    /**
     * Scope untuk memfilter user berdasarkan role.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $role
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Relasi ke data absensi.
     */
    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function peserta()
    {
        return $this->hasOne(Peserta::class);
    }

    public function pembimbing()
    {
        return $this->hasOne(Pembimbing::class);
    }

    /**
     * Boot model untuk mendengarkan event deleting.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            // Dapatkan semua data absensi user ini untuk menghapus file foto fisiknya
            $user->absensi()->get()->each(function ($absensi) {
                if ($absensi->clock_in_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($absensi->clock_in_photo)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($absensi->clock_in_photo);
                }
                if ($absensi->clock_out_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($absensi->clock_out_photo)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($absensi->clock_out_photo);
                }
                if ($absensi->izin_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($absensi->izin_photo)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($absensi->izin_photo);
                }
            });
        });
    }
}
