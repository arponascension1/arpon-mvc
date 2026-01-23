<?php

namespace App\Models;

use Arpon\Auth\Authenticatable;
use Arpon\Auth\CanResetPassword;
use Arpon\Auth\MustVerifyEmail;
use Arpon\Notifications\Notifiable;

use DateTime;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $avatar
 * @property string|null $remember_token
 * @property DateTime|null $email_verified_at
 * @property DateTime $created_at
 * @property DateTime $updated_at
 *
 */
class User extends Authenticatable
{
    use MustVerifyEmail,
        Notifiable,
        CanResetPassword;

    protected array $fillable = [
        'name',
        'email',
        'password',
    ];
    protected array $hidden = [
        'password',
        'remember_token'
    ];
}
