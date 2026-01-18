<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'iso2', 'iso3', 'phone_code', 'currency',
        'currency_symbol', 'timezones', 'latitude', 'longitude', 'is_active'
    ];

    protected $casts = [
        'timezones' => 'array',
        'is_active' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    // Accessors
    public function flagEmoji(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->iso2ToEmoji($this->iso2)
        );
    }

    public function flagUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => "https://flagcdn.com/w40/{$this->iso2}.png"
        );
    }

    public function primaryTimezone(): Attribute
    {
        return Attribute::make(
            get: fn () => !empty($this->timezones) ? $this->timezones[0] : null
        );
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithCurrency($query, $currencyName)
    {
        return $query->where('currency', 'like', "%{$currencyName}%");
    }

    // Helper Methods
    private function iso2ToEmoji(string $iso2): string
    {
        // Converts ISO2 to flag emoji (e.g., US → 🇺🇸)
        $iso2 = strtoupper($iso2);
        return implode('', array_map(function ($char) {
            return mb_chr(127397 + ord($char));
        }, str_split($iso2)));
    }

    // Relationships
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
