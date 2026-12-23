<?php
// =============================================
// app/Models/ScanLog.php
// =============================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class ScanLog extends Model
{
    use Prunable;

    public $timestamps = false;

    protected $fillable = [
        'qr_code_id', 'scanned_at', 'user_agent', 'ip_address', 'device_type',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }

    public static function record(QrCode $qr, \Illuminate\Http\Request $request): void
    {
        $ua = $request->userAgent() ?? '';
        $device = 'desktop';
        if (preg_match('/(android|iphone|ipad|mobile)/i', $ua)) $device = 'mobile';
        elseif (preg_match('/tablet/i', $ua)) $device = 'tablet';

        static::create([
            'qr_code_id'  => $qr->id,
            'scanned_at'  => now(),
            'user_agent'  => substr($ua, 0, 255),
            'ip_address'  => $request->ip(),
            'device_type' => $device,
        ]);
    }

    /** Suppression automatique après 12 mois (politique de confidentialité). */
    public function prunable()
    {
        return static::where('scanned_at', '<', now()->subMonths(12));
    }

    /**
     * Adresse IP masquée, pour l'affichage aux établissements et les exports :
     * 197.159.12.34 → 197.159.x.x ; IPv6 → 4 premiers groupes.
     */
    public function getMaskedIpAttribute(): ?string
    {
        $ip = $this->ip_address;
        if (!$ip) return null;
        if (str_contains($ip, ':')) {
            return implode(':', array_slice(explode(':', $ip), 0, 4)) . ':…';
        }
        $p = explode('.', $ip);
        return count($p) === 4 ? "{$p[0]}.{$p[1]}.x.x" : null;
    }
}
