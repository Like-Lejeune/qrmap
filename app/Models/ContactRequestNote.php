<?php
// app/Models/ContactRequestNote.php — un échange avec un prospect
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactRequestNote extends Model
{
    protected $fillable = ['user_id', 'body', 'status'];

    /** Un nouvel échange repousse la suppression automatique (3 ans après le dernier). */
    protected $touches = ['contactRequest'];

    public function contactRequest()
    {
        return $this->belongsTo(ContactRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
