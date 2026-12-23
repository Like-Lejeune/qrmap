<?php
// app/Models/ContactRequest.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class ContactRequest extends Model
{
    use Prunable;

    public const SUBJECTS = [
        'demo'         => 'Demande de démo',
        'diagnostic'   => 'Diagnostic de mon bâtiment',
        'signaletique' => 'Signalétique',
        'partenariat'  => 'Partenariat ou presse',
        'contact'      => 'Autre question',
    ];

    public const BUILDING_TYPES = [
        'Hôpital ou clinique', 'Administration', 'Banque', 'Université ou école',
        'Centre commercial', 'Hôtel', 'Événement (salon, foire)', 'Autre',
    ];

    protected $fillable = [
        'subject', 'name', 'organization', 'phone', 'email', 'building_type',
        'message', 'simulation', 'source', 'status',
    ];

    protected $casts = ['simulation' => 'array'];

    /** Suppression 3 ans après le dernier échange (politique de confidentialité). */
    public function prunable()
    {
        return static::where('updated_at', '<', now()->subYears(3));
    }

    public function getSubjectLabelAttribute(): string
    {
        return self::SUBJECTS[$this->subject] ?? $this->subject;
    }
}
