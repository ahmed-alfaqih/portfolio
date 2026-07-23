<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function store(ContactFormRequest $request): JsonResponse
    {
        $contact = $this->contactService->storeContactMessage(
            $request->validated(),
            $request->ip()
        );

        return response()->json([
            'success' => true,
            'message' => 'Your message has been sent successfully to Ahmed.',
            'contact_id' => $contact->id,
        ], 201);
    }
}
