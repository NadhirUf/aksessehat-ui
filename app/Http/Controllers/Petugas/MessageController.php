<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\StoreMessageRequest;
use App\Models\Message;
use App\Models\PhraseTemplate;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    public function store(StoreMessageRequest $request, Visit $visit): RedirectResponse
    {
        Gate::authorize('petugas.visit.message', $visit);

        $phraseId = $request->validated('phrase_template_id');
        $body = $request->validated('body');

        if ($phraseId && ! filled($body)) {
            $body = PhraseTemplate::query()->findOrFail($phraseId)->text;
        }

        $message = new Message([
            'phrase_template_id' => $phraseId,
            'body' => $body,
        ]);
        $message->visit_id = $visit->id;
        $message->user_id = $request->user()->id;
        $message->save();

        return redirect()
            ->route('petugas.kunjungan.show', $visit)
            ->with('status', 'Pesan berhasil dikirim.');
    }
}
