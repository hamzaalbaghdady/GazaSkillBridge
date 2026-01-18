<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CountryResource;
use App\Models\Country;
use App\Traits\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CountryController extends Controller
{
    use Response;
    public function index(Request $request)
    {
        // Cache popular countries for 1 week
        if ($request->has('popular') && !$request->has('search')) {
            $countries = Cache::remember('countries.popular', 604800, function () {
                $popularCodes = ['US', 'GB', 'CA', 'AU', 'IN', 'DE', 'FR', 'BR', 'NG', 'KE'];
                return Country::whereIn('iso2', $popularCodes)
                    ->active()
                    ->orderByRaw('FIELD(iso2, ?)', [implode(',', $popularCodes)])
                    ->get();
            });

            return $this->success(CountryResource::collection($countries));
        }

        // Build query
        $query = Country::query()->active();

        // Search by name or ISO code
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('iso2', 'like', "{$search}%")
                  ->orWhere('iso3', 'like', "{$search}%");
            });
        }

        // Filter by currency
        if ($request->has('currency')) {
            $query->where('currency', 'like', "%{$request->currency}%");
        }

        // Order by
        $orderBy = $request->get('order_by', 'name');
        $orderDir = $request->get('order_dir', 'asc');
        $query->orderBy($orderBy, $orderDir);

        // Paginate or get all
        if ($request->has('paginate') && $request->paginate === 'false') {
            $countries = $query->get();
        } else {
            $countries = $query->paginate($request->per_page ?? 50);
        }

        return $this->success(CountryResource::collection($countries));
    }

    public function show(Country $country)
    {
        return $this->success(new CountryResource($country));
    }

    public function currencies()
    {
        $currencies = Cache::remember('countries.currencies', 604800, function () {
            return Country::active()
                ->whereNotNull('currency')
                ->select('currency', 'currency_symbol')
                ->distinct()
                ->orderBy('currency')
                ->get()
                ->map(function ($country) {
                    return [
                        'name' => $country->currency,
                        'symbol' => $country->currency_symbol,
                    ];
                });
        });

        return $this->success($currencies);
    }

    public function timezones(Country $country)
    {
        return $this->success([
            'country' => $country->name,
            'timezones' => $country->timezones ?? [],
        ]);
    }
}
