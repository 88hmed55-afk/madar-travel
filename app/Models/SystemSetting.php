<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'is_encrypted',
        'updated_by',
    ];

    protected $casts = [
        'is_encrypted' => 'boolean',
    ];

    /**
     * Keep the stored value consistent with the is_encrypted flag on save.
     */
    protected static function booted(): void
    {
        static::saving(function (self $setting): void {
            $value = $setting->attributes['value'] ?? null;

            if ($value === null) {
                return;
            }

            $isEncrypted = (bool) ($setting->attributes['is_encrypted'] ?? false);

            try {
                Crypt::decryptString($value);
                $alreadyEncrypted = true;
            } catch (DecryptException $exception) {
                $alreadyEncrypted = false;
            }

            if ($isEncrypted && ! $alreadyEncrypted) {
                $setting->attributes['value'] = Crypt::encryptString($value);
            } elseif (! $isEncrypted && $alreadyEncrypted) {
                $setting->attributes['value'] = Crypt::decryptString($value);
            }
        });
    }

    /**
     * Decrypt the stored value when the setting is flagged as encrypted.
     */
    public function getValueAttribute($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ((bool) ($this->attributes['is_encrypted'] ?? false)) {
            try {
                return Crypt::decryptString($value);
            } catch (DecryptException $exception) {
                return (string) $value;
            }
        }

        return (string) $value;
    }

    /**
     * Encrypt the value before storing it when the setting is flagged as encrypted.
     */
    public function setValueAttribute($value): void
    {
        if ($value === null) {
            $this->attributes['value'] = null;

            return;
        }

        $value = (string) $value;

        if ((bool) ($this->attributes['is_encrypted'] ?? false)) {
            $value = Crypt::encryptString($value);
        }

        $this->attributes['value'] = $value;
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
