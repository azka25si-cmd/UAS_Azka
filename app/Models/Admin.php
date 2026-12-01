<?php
namespace App\Models;

use App\Mail\PasswordReset;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\URL;

class Admin extends Authenticatable
{
    protected $table = 'admins';

    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'username',
        'password',
        'nama_admin',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function reservasis()
    {
        return $this->hasMany(
            Reservasi::class,
            'id_admin',
            'id_admin'
        );
    }
    public function getRouteKeyName(): string
    {
        return 'id_admin';
    }

    public function sendResetLinkNotification($token)
    {
        $url = URL::temporarySignedRoute(
            'password.reset',
            now()->addMinutes(60),
            ['token' => $token]
        );

        Mail::to($this->email)->send(new PasswordReset($token, $this->email, 'admin'));
    }
}
