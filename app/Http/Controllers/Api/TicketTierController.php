<?php

namespace App\Http\Controllers\Api;

use App\Actions\TicketTier\CreateTicketTierAction;
use App\Actions\TicketTier\DeleteTicketTierAction;
use App\Actions\TicketTier\PublishTicketTierAction;
use App\Actions\TicketTier\UpdateTicketTierAction;
use App\Data\TicketTier\CreateTicketTierData;
use App\Data\TicketTier\UpdateTicketTierData;
use App\Http\Resources\ApiResource;
use App\Http\Resources\TicketTierResource;
use App\Models\TicketTier;
use App\Queries\TicketTierQuery;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class TicketTierController
{
    use AuthorizesRequests;
    public function index(TicketTierQuery $query)
    {
        $this->authorize('viewAny', TicketTier::class);

        $perPage = request()->integer('per_page', 15);

        return TicketTierResource::collection($query->paginate($perPage));
    }

    public function store(CreateTicketTierData $data, CreateTicketTierAction $action)
    {
        $this->authorize('create', TicketTier::class);

        DB::beginTransaction();
        try {
            $ticketTier = $action->execute($data);
            DB::commit();

            return ApiResource::make([
                'message' => __('ticket_tiers.created'),
                'data' => new TicketTierResource($ticketTier),
            ])->response()->setStatusCode(201);
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e);
            throw new \Exception(__('api.error.generic'));
        }
    }

    public function show(TicketTier $ticketTier)
    {
        $this->authorize('view', $ticketTier);

        return new TicketTierResource($ticketTier);
    }

    public function update(UpdateTicketTierData $data, TicketTier $ticketTier, UpdateTicketTierAction $action)
    {
        $this->authorize('update', $ticketTier);

        DB::beginTransaction();
        try {
            $ticketTier = $action->execute($ticketTier, $data);
            DB::commit();

            return new ApiResource([
                'message' => __('ticket_tiers.updated'),
                'data' => new TicketTierResource($ticketTier),
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e);
            throw new \Exception(__('api.error.generic'));
        }
    }

    public function destroy(TicketTier $ticketTier, DeleteTicketTierAction $action)
    {
        $this->authorize('delete', $ticketTier);

        DB::beginTransaction();
        try {
            $action->execute($ticketTier);
            DB::commit();

            return new ApiResource([
                'message' => __('ticket_tiers.deleted'),
                'data' => null,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e);
            throw new \Exception(__('api.error.generic'));
        }
    }

    public function publish(TicketTier $ticketTier, PublishTicketTierAction $action)
    {
        $this->authorize('publish', $ticketTier);

        DB::beginTransaction();
        try {
            $ticketTier = $action->execute($ticketTier);
            DB::commit();

            return new ApiResource([
                'message' => __('ticket_tiers.published'),
                'data' => new TicketTierResource($ticketTier),
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e);
            throw new \Exception(__('api.error.generic'));
        }
    }
}
