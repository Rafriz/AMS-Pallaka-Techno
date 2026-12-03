<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OutgoingLetterController extends Controller
{
    public function create(): View
    {
        return view('outgoing-letters.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reference_number' => ['nullable', 'string', 'max:100'],
            'reference_date' => ['nullable', 'date'],
            'category' => ['required', 'string', 'max:100'],
            'confidentiality' => ['required', 'string', 'max:100'],
            'urgency' => ['required', 'string', 'max:100'],
            'template' => ['nullable', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:50000'],
            'main_unit' => ['required', 'string', 'max:150'],
            'main_recipient' => ['required', 'string', 'max:150'],
            'copy_unit' => ['nullable', 'string', 'max:150'],
            'copy_recipient' => ['nullable', 'string', 'max:150'],
            'verifier' => ['required', 'string', 'max:150'],
            'signatory' => ['required', 'string', 'max:150'],
            'delivery_method' => ['required', Rule::in(['electronic', 'courier', 'qr_code', 'physical'])],
            'schedule_date' => ['nullable', 'date'],
            'schedule_time' => ['nullable', 'date_format:H:i'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx'],
            'action' => ['required', Rule::in(['draft', 'send'])],
        ]);

        $attachmentPath = $request->file('attachment')?->store('outgoing-letters', 'public');
        $number = 'SK/' . now()->format('Y') . '/' . Str::upper(Str::random(8));
        $status = $data['action'] === 'draft' ? 'draft' : 'pending';

        Letter::create([
            'type' => 'outgoing',
            'number' => $number,
            'reference_number' => $data['reference_number'] ?? null,
            'reference_date' => $data['reference_date'] ?? null,
            'subject' => Str::limit(trim(strip_tags($data['body'])), 250, ''),
            'document_date' => now()->toDateString(),
            'status' => $status,
            'category' => $data['category'],
            'confidentiality' => $data['confidentiality'],
            'urgency' => $data['urgency'],
            'template' => $data['template'] ?? null,
            'body' => $data['body'],
            'attachment_path' => $attachmentPath,
            'main_unit' => $data['main_unit'],
            'main_recipient' => $data['main_recipient'],
            'copy_unit' => $data['copy_unit'] ?? null,
            'copy_recipient' => $data['copy_recipient'] ?? null,
            'verifier' => $data['verifier'],
            'signatory' => $data['signatory'],
            'delivery_method' => $data['delivery_method'],
            'schedule_date' => $data['schedule_date'] ?? null,
            'schedule_time' => $data['schedule_time'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('outgoing-letters.create')
            ->with('status', $data['action'] === 'draft'
                ? 'Draft surat keluar berhasil disimpan.'
                : 'Surat keluar berhasil disimpan dan siap diproses.')
            ->with('letter_number', $number);
    }
}
