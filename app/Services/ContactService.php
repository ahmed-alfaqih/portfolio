<?php

namespace App\Services;

use App\Models\Contact;
use Illuminate\Support\Facades\Log;

class ContactService
{
    public function storeContactMessage(array $data, ?string $ipAddress = null): Contact
    {
        $data['ip_address'] = $ipAddress;
        $contact = Contact::create($data);

        // Simulated email notification dispatch
        Log::info("New contact form message from {$contact->email} [Subject: {$contact->subject}]");

        return $contact;
    }

    public function markAsRead(Contact $contact): Contact
    {
        $contact->update(['read' => true]);
        return $contact;
    }

    public function deleteMessage(Contact $contact): bool
    {
        return $contact->delete();
    }
}
