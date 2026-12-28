<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        ContactMessage::create($request->validated());

        return redirect()
            ->route('contact')
            ->with('status', __('আপনার বার্তা পৌঁছেছে। আমাদের টিম ২৪ ঘণ্টার মধ্যে যোগাযোগ করবে।'));
    }
}
