<?php

namespace App\Queries;

use App\Models\TicketTier;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;

class TicketTierQuery extends QueryBuilder
{
    public function __construct(?Request $request = null)
    {
        parent::__construct(TicketTier::query()->latest(), $request);

        $this->allowedFilters([
            AllowedFilter::exact('event_id'),
            AllowedFilter::callback('channel', fn ($query, $value) => $query->availableOnChannel($value)),
            AllowedFilter::scope('active'),
        ])
            ->allowedSorts(['name', 'price', 'created_at'])
            ->allowedIncludes(['event'])
            ->defaultSort('-created_at');
    }

    public static function make(): self
    {
        return app(static::class);
    }
}
