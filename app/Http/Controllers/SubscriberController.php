<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubscriberRequest;
use App\Http\Requests\UpdateSubscriberRequest;
use App\Models\Subscriber;

class SubscriberController extends Controller
{
    /**
     * Administrator view for listing subscribers.
     */
    public function index()
    {
        //
        $subscribers = Subscriber::all();

        return view('subscribers.index', compact('subscribers'));
    }

    /**
     * Administrator action for storing a new subscriber.
     *
     * POST /subscribers
     */
    public function store(StoreSubscriberRequest $request)
    {
        // Validate and extract the email from the request.
        $email = $request->validated()->only('email');
        $subscriptionId = uniqid(); // Generate a unique subscription ID

        Subscriber::create([
            'email' => $email,
            'subscription_id' => $subscriptionId,
        ]);

        return response()->json([
            'message' => 'Subscriber created successfully.',
        ]);
    }

    public function update(UpdateSubscriberRequest $request, Subscriber $subscriber)
    {
        // Update the subscriber with validated data.
        $subscriber->update($request->validated());

        return response()->json([
            'message' => 'Subscriber updated successfully.',
        ]);
    }
}
