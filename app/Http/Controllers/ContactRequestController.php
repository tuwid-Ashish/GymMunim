<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

/**
 * Saves "Request a call" leads from the public site.
 *
 * They go to storage/leads, not the database, because the demo database is erased every night.
 */
class ContactRequestController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        // Bots fill the hidden field; answer as if it worked.
        if ($request->filled('website')) {
            return to_route('site.contact')->with('sent', true);
        }

        $lead = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'gym' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9][0-9 \-]{8,15}$/'],
            'city' => ['required', 'string', 'max:100'],
            'members' => ['required', Rule::in(['Under 100', '100 to 300', '300 to 1000', 'More than 1000'])],
            'message' => ['nullable', 'string', 'max:1000'],
        ], ['phone.regex' => 'Enter a mobile number with at least 9 digits.']);

        $this->store($lead);
        $this->notify($lead);

        return to_route('site.contact')->with('sent', true);
    }

    /** @param array<string, string|null> $lead */
    private function store(array $lead): void
    {
        $path = config('demo.leads_path');
        File::ensureDirectoryExists(dirname($path));

        $row = [now('Asia/Kolkata')->format('Y-m-d H:i'), $lead['name'], $lead['gym'], $lead['phone'], $lead['city'], $lead['members'], $lead['message'] ?? ''];
        // Stop spreadsheet programs from running a submitted value as a formula.
        $row = array_map(fn (string $value): string => preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value, $row);

        $file = fopen($path, 'a');
        flock($file, LOCK_EX);
        if (fstat($file)['size'] === 0) {
            fputcsv($file, ['Received (IST)', 'Name', 'Gym', 'Phone', 'City', 'Members', 'Message'], escape: '');
        }
        fputcsv($file, $row, escape: '');
        fclose($file);
    }

    /** @param array<string, string|null> $lead */
    private function notify(array $lead): void
    {
        $to = config('demo.lead_email');

        if (blank($to)) {
            return;
        }

        try {
            // The demo forces the default mailer to "log", so name SMTP explicitly.
            Mail::mailer('smtp')->raw(
                collect($lead)->map(fn (?string $value, string $key): string => ucfirst($key).': '.$value)->implode("\n"),
                fn ($mail) => $mail->to($to)->subject('GymMunim call request from '.$lead['gym']),
            );
        } catch (Throwable $exception) {
            // The request is already saved; an email problem must not lose it.
            report($exception);
        }
    }
}
