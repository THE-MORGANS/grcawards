<?php

namespace App\Http\Controllers;

use App\Mail\EventEnquiryReceived;
use App\Models\EventEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function show(string $key, string $page = 'home')
    {
        $event = config("events.{$key}");
        abort_unless(isset($event['pages'][$page]), 404);

        return view("{$event['views']}.{$page}", [
            'key' => $key,
            'event' => $event,
            'page' => $page,
            'seoTitle' => $event['pages'][$page][1],
            'seoDescription' => $event['pages'][$page][2],
        ]);
    }

    public function enquire(Request $request, string $key, string $type)
    {
        $form = config("events.{$key}.forms.{$type}");
        abort_unless($form, 404);

        $back = redirect()->to(route('event.show', [$key, $form['page']]) . '#form');

        $validator = validator($request->all(), $this->rules($form), [
            'interests.required' => 'Please choose at least one way to participate.',
            'privacy.accepted' => 'Please agree to the privacy policy so we can deal with your request.',
        ], array_map(fn ($field) => mb_strtolower($field[0]), $form['fields']));

        $validator->after(function ($validator) use ($request) {
            if (str_starts_with((string) $request->input('ticket'), 'Group') && (int) $request->input('delegates') < 5) {
                $validator->errors()->add('delegates', 'A group booking needs at least five delegates.');
            }
        });

        if ($validator->fails()) {
            return $back->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $columns = ['name', 'email', 'phone', 'organisation', 'job_title', 'country'];

        $details = array_filter(Arr::except($data, array_merge($columns, ['privacy'])), fn ($value) => $value !== null);

        // Hidden field, normally filled in only by bots. Browser autofill can do it
        // too, so the entry is kept and marked, never dropped.
        if ($request->filled('leave_blank')) {
            $details['possible_spam'] = true;
        }

        // Saved first, so a mail failure never loses an enquiry.
        $enquiry = EventEnquiry::create(['phone' => (string) ($data['phone'] ?? '')] + Arr::only($data, $columns) + [
            'event' => $key,
            'type' => $type,
            'details' => $details,
            'wants_updates' => $request->boolean('updates'),
        ]);

        try {
            Mail::to(config("events.{$key}.email"))->send(new EventEnquiryReceived($enquiry));
        } catch (\Throwable $e) {
            report($e);
        }

        return $back->with('enquiry_sent', $form['thanks']);
    }

    private function rules(array $form): array
    {
        $rules = ['privacy' => ['accepted']];

        foreach ($form['fields'] as $name => $field) {
            $rules[$name] = [$field[2] ? 'required' : 'nullable'];
            switch ($field[1]) {
                case 'email':
                    array_push($rules[$name], 'string', 'email', 'max:191');
                    break;
                case 'number':
                    array_push($rules[$name], 'integer', 'between:1,300');
                    break;
                case 'select':
                    $rules[$name][] = Rule::in($field[3]);
                    break;
                case 'checks':
                    $rules[$name][] = 'array';
                    $rules["{$name}.*"] = [Rule::in($field[3])];
                    break;
                default:
                    array_push($rules[$name], 'string', $field[1] === 'textarea' ? 'max:3000' : 'max:191');
            }
        }

        return $rules;
    }
}
