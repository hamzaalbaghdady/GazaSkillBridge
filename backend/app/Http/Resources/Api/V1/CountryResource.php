<?php

// app/Http/Resources/V1/CountryResource.php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'iso2' => $this->iso2,
            'iso3' => $this->iso3,
            'phone_code' => $this->phone_code,
            'currency' => $this->currency,
            'currency_symbol' => $this->currency_symbol,
            'timezones' => $this->when($request->has('with_timezones'), $this->timezones),
            'latitude' => $this->when($request->has('with_coordinates'), $this->latitude),
            'longitude' => $this->when($request->has('with_coordinates'), $this->longitude),
            'flag_emoji' => $this->flag_emoji,
            'flag_url' => $this->flag_url,
            'primary_timezone' => $this->when($request->has('with_timezones'), $this->primary_timezone),
        ];
    }
}
