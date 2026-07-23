<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;

class ContactAdminController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function index(): JsonResponse
    {
        $messages = Contact::orderBy('created_at', 'desc')->get();
        return response()->json($messages);
    }

    public function markAsRead(string $id): JsonResponse
    {
        $contact = Contact::findOrFail($id);
        $this->contactService->markAsRead($contact);
        return response()->json(['success' => true]);
    }

    public function destroy(string $id): JsonResponse
    {
        $contact = Contact::findOrFail($id);
        $this->contactService->deleteMessage($contact);
        return response()->json(['success' => true]);
    }
}
