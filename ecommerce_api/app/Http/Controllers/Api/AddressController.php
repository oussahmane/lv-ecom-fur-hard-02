<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressRequest;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Display a listing of the user's addresses.
     */
    public function index(Request $request): JsonResponse
    {
        $addresses = $request->user()->addresses;
        return response()->json(['data' => AddressResource::collection($addresses)]);
    }

    /**
     * Store a newly created address for the user.
     */
    public function store(AddressRequest $request): AddressResource
    {
        $address = $request->user()->addresses()->create($request->validated());
        return new AddressResource($address);
    }

    /**
     * Display the specified address.
     */
    public function show(Request $request, Address $address): AddressResource
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        return new AddressResource($address);
    }

    /**
     * Update the specified address.
     */
    public function update(AddressRequest $request, Address $address): AddressResource
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $address->update($request->validated());

        return new AddressResource($address);
    }

    /**
     * Remove the specified address.
     */
    public function destroy(Request $request, Address $address): JsonResponse
    {
        if ($address->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $address->delete();

        return response()->json(['message' => 'Address deleted successfully']);
    }
}
