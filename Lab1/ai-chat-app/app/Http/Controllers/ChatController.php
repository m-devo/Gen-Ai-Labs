<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Services\AIService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(private AIService $aiService)
    {
    }

    public function index()
    {
        $conversations = auth()->user()->conversations()
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('chat.index', [
            'conversations' => $conversations,
            'models' => $this->aiService->getAvailableModels(),
        ]);
    }

    public function create()
    {
        $conversation = auth()->user()->conversations()->create([
            'title' => 'New Conversation',
            'model' => 'gpt-4o-mini',
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $conversations = auth()->user()->conversations()
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('chat.show', [
            'conversation' => $conversation->load('messages'),
            'models' => $this->aiService->getAvailableModels(),
            'conversations' => $conversations,
        ]);
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        $this->authorize('view', $conversation);

        $request->validate([
            'message' => 'required|string|max:5000',
            'model' => 'required|string|in:gpt-4o-mini,huggingface,gemini',
        ]);

        $result = $this->aiService->sendMessage(
            $conversation,
            $request->message,
            $request->model
        );

        if ($result['success']) {
            // Update conversation title if needed
            if ($conversation->title === 'New Conversation') {
                $conversation->update([
                    'title' => substr($request->message, 0, 50) . '...',
                    'model' => $request->model,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $result['message']->id,
                    'role' => 'assistant',
                    'content' => $result['content'],
                    'created_at' => $result['message']->created_at,
                ],
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Failed to send message',
        ], 400);
    }

    public function delete(Conversation $conversation)
    {
        $this->authorize('delete', $conversation);

        $conversation->messages()->delete();
        $conversation->delete();

        return redirect()->route('chat.index');
    }

    public function models()
    {
        return response()->json($this->aiService->getAvailableModels());
    }
}
