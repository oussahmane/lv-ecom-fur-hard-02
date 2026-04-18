<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    /**
     * Display a listing of messages (Admin).
     */
    public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->get();
        return MessageResource::collection($messages);
    }

    /**
     * Store a newly created message (Public).
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $message = Message::create($request->all());

        return response()->json([
            'message' => 'Your message has been sent successfully. Our team will contact you soon.',
            'data' => new MessageResource($message)
        ], 201);
    }

    /**
     * Display the specified message (Admin).
     */
    public function show(Message $message)
    {
        if ($message->status === 'unread') {
            $message->update(['status' => 'read']);
        }
        return new MessageResource($message);
    }

    /**
     * Update the status of a message (Admin).
     */
    public function updateStatus(Request $request, Message $message)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:unread,read,replied',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $message->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Message status updated successfully.',
            'data' => new MessageResource($message)
        ]);
    }

    /**
     * Remove the specified message (Admin).
     */
    public function destroy(Message $message)
    {
        $message->delete();
        return response()->json(['message' => 'Message deleted successfully.']);
    }
}
