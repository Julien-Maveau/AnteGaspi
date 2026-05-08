<?php
namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class SupportController extends Controller
{
    public function index() {
        return view('support.index');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        SupportTicket::create(array_merge($data, [
            'user_id' => Auth::id(),
            'status'  => 'open',
        ]));

        // Envoi email de confirmation (non bloquant)
        try {
            Mail::raw("Nouveau ticket support de {$data['name']} ({$data['email']}) :\n\n{$data['message']}",
                fn($m) => $m->to(config('mail.from.address'))->subject('[Support] ' . $data['subject'])
            );
        } catch (\Exception $e) {}

        return back()->with('success', __('messages.support_sent'));
    }
}
