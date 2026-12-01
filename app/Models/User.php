<?php
namespace App\Models;

use App\Mail\PasswordReset;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\URL;

#[Fillable([
        'username',
        'nama_lengkap',
        'email',
        'no_hp',
        'password',
    ])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Relasi: User memiliki banyak Reservasi
    public function reservasis()
    {
        return $this->hasMany(
            Reservasi::class,
            'id_user',
            'id_user'
        );
    }
    public function getRouteKeyName(): string
    {
        return 'id_user';
    }

    public function sendResetLinkNotification($token)
    {
        $url = URL::temporarySignedRoute(
            'password.reset',
            now()->addMinutes(60),
            ['token' => $token]
        );

        Mail::to($this->email)->send(new PasswordReset($token, $this->email, 'user'));
    }
}
