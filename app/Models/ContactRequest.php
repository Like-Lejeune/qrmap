<?php
// app/Models/ContactRequest.php
namespace App\Models;

use App\Traits\HasPublicId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class ContactRequest extends Model
{
    use HasPublicId, Prunable;

    public const STATUSES = ['new' => 'Nouvelle', 'contacted' => 'Contactée', 'won' => 'Gagnée', 'lost' => 'Perdue'];

    /** États où il n'y a plus de relance à faire. */
    public const CLOSED = ['won', 'lost'];

    protected $attributes = ['status' => 'new'];

    public const SUBJECTS = [
        'demo'         => 'Demande de démo',
        'diagnostic'   => 'Diagnostic de mon bâtiment',
        'signaletique' => 'Signalétique',
        'partenariat'  => 'Partenariat ou presse',
        'contact'      => 'Autre question',
    ];

    /** Libellés anglais (formulaire /en/contact) — mêmes clés que SUBJECTS. */
    public const SUBJECTS_EN = [
        'demo'         => 'Book a demo',
        'diagnostic'   => 'Assessment of my building',
        'signaletique' => 'Signage',
        'partenariat'  => 'Partnership or press',
        'contact'      => 'Other question',
    ];

    /** Libellés anglais des types de bâtiment ; la valeur enregistrée reste le libellé français. */
    public const BUILDING_TYPES_EN = [
        'Hôpital ou clinique'       => 'Hospital or clinic',
        'Administration'            => 'Government office',
        'Banque'                    => 'Bank',
        'Université ou école'       => 'University or school',
        'Centre commercial'         => 'Shopping mall',
        'Hôtel'                     => 'Hotel',
        'Événement (salon, foire)'  => 'Event (trade show, fair)',
        'Autre'                     => 'Other',
    ];

    public const BUILDING_TYPES = [
        'Hôpital ou clinique', 'Administration', 'Banque', 'Université ou école',
        'Centre commercial', 'Hôtel', 'Événement (salon, foire)', 'Autre',
    ];

    protected $fillable = [
        'subject', 'name', 'organization', 'phone', 'email', 'building_type',
        'message', 'simulation', 'source', 'status',
    ];

    protected $casts = ['simulation' => 'array', 'follow_up_on' => 'date'];

    /** Suppression 3 ans après le dernier échange (politique de confidentialité). */
    public function prunable()
    {
        return static::where('updated_at', '<', now()->subYears(3));
    }

    public function notes()
    {
        return $this->hasMany(ContactRequestNote::class);
    }

    /** Demandes en cours dont la date de relance est arrivée. */
    public function scopeDue($query)
    {
        return $query->whereNotIn('status', self::CLOSED)
            ->whereDate('follow_up_on', '<=', now(config('qrmap.timezone'))->toDateString());
    }

    public function getIsDueAttribute(): bool
    {
        return $this->follow_up_on && ! in_array($this->status, self::CLOSED, true)
            && $this->follow_up_on->toDateString() <= now(config('qrmap.timezone'))->toDateString();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Date de réception à l'heure de l'équipe. */
    public function getReceivedAtAttribute()
    {
        return $this->created_at->copy()->setTimezone(config('qrmap.timezone'))->locale('fr');
    }

    /** Demande envoyée depuis le site anglais. */
    public function getIsEnglishAttribute(): bool
    {
        return (bool) preg_match('~^https?://[^/]+/en(/|\?|$)~', (string) $this->source);
    }

    /** Numéro au format WhatsApp (indicatif 237 ajouté aux numéros camerounais), ou null. */
    public function getWhatsappNumberAttribute(): ?string
    {
        $raw    = trim((string) $this->phone);
        $digits = preg_replace('/\D/', '', $raw);
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } elseif (! str_starts_with($raw, '+') && preg_match('/^[26]\d{8}$/', $digits)) {
            $digits = '237' . $digits;
        }

        return preg_match('/^[1-9]\d{9,14}$/', $digits) ? $digits : null;
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (! $this->whatsapp_number) {
            return null;
        }
        $text = $this->is_english
            ? "Hello {$this->name}, this is the QRMap team. Thank you for contacting us on qrmap.app."
            : "Bonjour {$this->name}, ici l'équipe QRMap. Merci de nous avoir écrit sur qrmap.app.";

        return 'https://wa.me/' . $this->whatsapp_number . '?text=' . rawurlencode($text);
    }

    public function getSubjectLabelAttribute(): string
    {
        return self::SUBJECTS[$this->subject] ?? $this->subject;
    }
}
