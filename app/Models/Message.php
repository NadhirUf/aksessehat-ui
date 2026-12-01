<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['phrase_template_id', 'body'];

    public static function createForVisit(Visit $visit, User $sender, ?int $phraseTemplateId, ?string $body): self
    {
        if ($phraseTemplateId && ! filled($body)) {
            $body = PhraseTemplate::query()->findOrFail($phraseTemplateId)->text;
        }

        $message = new self([
            'phrase_template_id' => $phraseTemplateId,
            'body' => $body,
        ]);
        $message->visit_id = $visit->id;
        $message->user_id = $sender->id;
        $message->save();

        return $message;
    }

    public function senderLabelFor(User $viewer): string
    {
        if ((int) $this->user_id === (int) $viewer->id) {
            return 'Anda';
        }

        $roleLabel = match ($this->user->role) {
            'pasien' => 'Pasien',
            'pendamping' => 'Pendamping',
            'petugas' => 'Petugas',
            default => ucfirst($this->user->role),
        };

        return "{$roleLabel} — {$this->user->name}";
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function phraseTemplate(): BelongsTo
    {
        return $this->belongsTo(PhraseTemplate::class);
    }
}