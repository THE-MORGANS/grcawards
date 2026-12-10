<?php

namespace App\Http\Controllers;

use App\Mail\RemiderMail;
use App\Models\SummitRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ReminderController extends Controller
{

    public function emailPage()
    {
        return view('contents.admin.emails', ['registered' => SummitRegistration::distinct()->count('email')]);
    }

    public function sendEmail(Request $request)
    {
        $data = $request->validate([
            'to' => ['required', 'in:list,registered'],
            'emails' => ['required_if:to,list', 'nullable', 'string'],
            'subject' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], ['emails.required_if' => 'Enter at least one email address.']);

        if ($data['to'] === 'registered') {
            $people = SummitRegistration::whereNotNull('email')->get()->unique(fn ($p) => strtolower(trim($p->email)))
                ->mapWithKeys(fn ($p) => [trim($p->email) => trim($p->first_name . ' ' . $p->last_name)]);
        } else {
            $people = collect(preg_split('/[\s,;]+/', $data['emails'], -1, PREG_SPLIT_NO_EMPTY))->unique()->mapWithKeys(fn ($email) => [$email => null]);
            $bad = $people->keys()->reject(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL));
            if ($bad->isNotEmpty()) {
                return back()->withInput()->withErrors(['emails' => 'Not a valid email address: ' . $bad->implode(', ')]);
            }
        }

        $mail = ['subject' => $data['subject'], 'content' => $data['content']];
        if ($request->hasFile('attachment')) {
            $mail['attachment'] = $request->file('attachment')->getRealPath();
        }

        $failed = [];
        foreach ($people as $email => $name) {
            try {
                Mail::to($email)->send(new RemiderMail($name ? $mail + ['name' => $name] : $mail));
            } catch (\Exception $e) {
                report($e);
                $failed[] = $email;
            }
        }

        $sent = count($people) - count($failed);

        return $failed
            ? back()->withInput()->with('danger', "Sent to {$sent}. Could not send to: " . implode(', ', $failed))
            : back()->with('success', "Email sent to {$sent} " . ($sent === 1 ? 'person.' : 'people.'));
    }
}
