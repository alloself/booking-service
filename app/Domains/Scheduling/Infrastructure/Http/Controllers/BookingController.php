<?php

declare(strict_types=1);

namespace App\Domains\Scheduling\Infrastructure\Http\Controllers;

use App\Domains\Scheduling\Application\Booking\BookSlotAction;
use App\Domains\Scheduling\Application\Booking\CancelBookingAction;
use App\Domains\Scheduling\Application\Query\ClientBookingsQuery;
use App\Domains\Scheduling\Domain\Booking\BookingId;
use App\Domains\Scheduling\Infrastructure\Http\Requests\BookSlotRequest;
use App\Domains\Scheduling\Infrastructure\Http\Resources\ClientBookingResource;
use App\Domains\SharedKernel\Infrastructure\Http\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

final readonly class BookingController
{
    public function __construct(
        private CurrentUser $currentUser,
        private ClientBookingsQuery $clientBookings,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ClientBookingResource::collection($this->clientBookings->all($this->currentUser->id()));
    }

    public function store(BookSlotRequest $request, string $token, BookSlotAction $bookSlot): JsonResponse
    {
        $bookingId = $bookSlot->handle($this->currentUser->id(), $token, $request->startsAt());

        return $this->booking($bookingId)->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function cancel(string $bookingId, CancelBookingAction $cancelBooking): ClientBookingResource
    {
        $id = BookingId::fromString($bookingId);
        $cancelBooking->handle($this->currentUser->id(), $id);

        return $this->booking($id);
    }

    private function booking(BookingId $id): ClientBookingResource
    {
        return new ClientBookingResource($this->clientBookings->get($this->currentUser->id(), $id));
    }
}
