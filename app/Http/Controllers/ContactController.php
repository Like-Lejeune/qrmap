<?php
// app/Http/Controllers/ContactController.php
//
// GET  /contact  → formulaire (pré-rempli par ?sujet=…&message=… depuis le site)
// POST /contact  → enregistrement en base + e-mail de notification si le mail est configuré

namespace App\Http\Controllers;

use App\Http\Middleware\SiteLocale;
use App\Models\ContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show(Request $request)
    {
        $subject = $request->query('sujet');
        if (!array_key_exists($subject, ContactRequest::SUBJECTS)) {
            $subject = 'demo';
        }

        $en = SiteLocale::isEn();

        return view($en ? 'en.contact' : 'contact', [
            'subjects'      => $en ? ContactRequest::SUBJECTS_EN : ContactRequest::SUBJECTS,
            'buildingTypes' => $en ? ContactRequest::BUILDING_TYPES_EN : ContactRequest::BUILDING_TYPES,
            'subject'       => $subject,
            'prefill'       => mb_substr((string) $request->query('message', ''), 0, 2000),
            'simulation'    => mb_substr((string) $request->query('simulation', ''), 0, 2000),
        ]);
    }

    public function store(Request $request)
    {
        $en    = SiteLocale::isEn();
        $route = $en ? 'en.contact' : 'contact';

        // Pot de miel anti-robots : champ invisible qui doit rester vide
        if (filled($request->input('website'))) {
            return redirect()->route($route)->with('sent', true);
        }

        $data = $request->validate([
            'subject'       => 'required|in:' . implode(',', array_keys(ContactRequest::SUBJECTS)),
            'name'          => 'required|string|max:120',
            'organization'  => 'nullable|string|max:160',
            'phone'         => 'required|string|max:40',
            'email'         => 'nullable|email|max:160',
            'building_type' => 'nullable|string|max:60',
            'message'       => 'nullable|string|max:5000',
            'simulation'    => 'nullable|string|max:2000',
            'consent'       => 'accepted',
        ], $en ? [
            'name.required'    => 'Please enter your name.',
            'phone.required'   => 'Please enter a phone or WhatsApp number.',
            'email.email'      => 'This email address is not valid.',
            'consent.accepted' => 'Please agree that we may use this information to contact you.',
        ] : [
            'name.required'    => 'Indiquez votre nom.',
            'phone.required'   => 'Indiquez un numéro de téléphone ou WhatsApp.',
            'email.email'      => "L'adresse e-mail n'est pas valide.",
            'consent.accepted' => 'Merci d\'accepter que nous utilisions ces informations pour vous recontacter.',
        ]);

        $simulation = null;
        if (!empty($data['simulation'])) {
            $decoded = json_decode($data['simulation'], true);
            $simulation = is_array($decoded) ? $decoded : null;
        }

        $lead = ContactRequest::create([
            'subject'       => $data['subject'],
            'name'          => $data['name'],
            'organization'  => $data['organization'] ?? null,
            'phone'         => $data['phone'],
            'email'         => $data['email'] ?? null,
            'building_type' => $data['building_type'] ?? null,
            'message'       => $data['message'] ?? null,
            'simulation'    => $simulation,
            'source'        => mb_substr((string) $request->headers->get('referer'), 0, 255) ?: null,
        ]);

        // Notification par e-mail (ignorée si le mail n'est pas configuré)
        try {
            $to = config('mail.contact_to', 'contact@qrmap.app');
            $body = "Nouvelle demande QRMap — {$lead->subject_label}" . ($en ? ' (site anglais)' : '') . "\n\n"
                . "Nom : {$lead->name}\nOrganisation : {$lead->organization}\n"
                . "Téléphone : {$lead->phone}\nE-mail : {$lead->email}\n"
                . "Bâtiment : {$lead->building_type}\n\n{$lead->message}\n\n"
                . "Suivre la demande : " . route('admin.leads.show', $lead) . "\n";
            Mail::raw($body, function ($m) use ($to, $lead) {
                $m->to($to)->from(config('qrmap.noreply'), 'QRMap')
                  ->subject("[QRMap] {$lead->subject_label} — {$lead->name}");
                if ($lead->email) {
                    $m->replyTo($lead->email, $lead->name);   // « Répondre » écrit directement au prospect
                }
            });
        } catch (\Throwable $e) {
            Log::warning('Notification de contact non envoyée', ['id' => $lead->id, 'error' => $e->getMessage()]);
        }

        return redirect()->route($route)->with('sent', true);
    }
}
