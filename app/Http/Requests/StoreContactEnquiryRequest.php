<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactEnquiryRequest extends FormRequest
{
    /**
     * Allowed country options displayed in the contact form dropdown.
     *
     * @var list<string>
     */
    public const ALLOWED_COUNTRIES = [
        'India',
        'United States',
        'United Kingdom',
        'United Arab Emirates',
        'Singapore',
        'Germany',
        'Australia',
        'Thailand',
        'Indonesia',
        'Other',
    ];

    /**
     * Allowed nature of enquiry options displayed in the contact form dropdown.
     *
     * @var list<string>
     */
    public const ALLOWED_ENQUIRY_NATURES = [
        'Product Information',
        'Sample Request',
        'Technical Support',
        'Application Guidance',
        'Distributor / Business Enquiry',
        'Other',
    ];

    /**
     * Common disposable or temporary email domains blocked from submissions.
     *
     * @var list<string>
     */
    private const DISPOSABLE_EMAIL_DOMAINS = [
        'mailinator.com',
        'tempmail.com',
        'temp-mail.org',
        'guerrillamail.com',
        '10minutemail.com',
        'yopmail.com',
        'trashmail.com',
        'fakeinbox.com',
        'throwawaymail.com',
        'sharklasers.com',
        'getnada.com',
        'maildrop.cc',
        'dispostable.com',
    ];

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize incoming form inputs before validation runs.
     */
    protected function prepareForValidation(): void
    {
        $singleLineFields = [
            'name',
            'company',
            'email',
            'phone',
            'city',
            'state',
            'country',
            'nature_of_enquiry',
            'product_category',
            'printing_technology',
            'application_requirement',
        ];

        $normalized = [];
        foreach ($singleLineFields as $field) {
            if ($this->has($field) && is_string($this->input($field))) {
                $cleaned = trim((string) preg_replace('/\s+/u', ' ', $this->input($field)));
                $normalized[$field] = $cleaned === '' ? null : $cleaned;
            }
        }

        if ($this->has('message') && is_string($this->input('message'))) {
            $cleanedMessage = trim($this->input('message'));
            $normalized['message'] = $cleanedMessage === '' ? null : $cleanedMessage;
        }

        if (isset($normalized['email'])) {
            $normalized['email'] = mb_strtolower($normalized['email']);
        }

        $this->merge($normalized);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Hidden anti-bot honeypot field
            'website' => ['nullable', 'max:0'],

            'name' => [
                'required',
                'string',
                'min:2',
                'max:120',
                'regex:/^[\p{L}][\p{L}\s.\'\-]{1,119}$/u',
                'not_regex:/(.)\1{4,}/u',
            ],
            'company' => [
                'nullable',
                'string',
                'min:2',
                'max:150',
                'regex:/[\p{L}\p{N}]/u',
                'not_regex:/https?:\/\/|www\.|<[^>]+>/i',
                'not_regex:/(.)\1{5,}/u',
            ],
            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                'regex:/^[^@\s]+@[^@\s]+\.[a-zA-Z]{2,}$/',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $email = mb_strtolower((string) $value);
                    $parts = explode('@', $email, 2);
                    if (count($parts) !== 2) {
                        $fail('Please enter a valid email address.');

                        return;
                    }

                    [$local, $domain] = $parts;

                    foreach (self::DISPOSABLE_EMAIL_DOMAINS as $blockedDomain) {
                        if ($domain === $blockedDomain || str_ends_with($domain, '.'.$blockedDomain)) {
                            $fail('Please use a valid business or personal email address rather than a disposable email.');

                            return;
                        }
                    }

                    $junkPairs = ['test@test.com', 'asdf@asdf.com', 'qwerty@qwerty.com', 'aaa@aaa.com'];
                    if (in_array($email, $junkPairs, true) || preg_match('/^(.)\1{4,}$/', $local) === 1) {
                        $fail('Please enter a genuine email address.');
                    }
                },
            ],
            'phone' => [
                'required',
                'string',
                'max:25',
                'regex:/^\+?[\d\s\-()]{7,25}$/',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $digitsOnly = preg_replace('/\D+/', '', (string) $value) ?? '';
                    $length = strlen($digitsOnly);

                    if ($length < 7 || $length > 15) {
                        $fail('Please enter a valid phone number containing 7 to 15 digits.');

                        return;
                    }

                    $dummySequences = ['1234567', '12345678', '123456789', '1234567890', '0123456789', '9876543210'];
                    if (preg_match('/^(\d)\1{6,}$/', $digitsOnly) === 1 || in_array($digitsOnly, $dummySequences, true)) {
                        $fail('Please enter a valid contact phone number.');
                    }
                },
            ],
            'city' => [
                'required',
                'string',
                'min:2',
                'max:120',
                'regex:/^(?=.*\p{L}.*\p{L})[\p{L}\s.\'\-,&\/]{2,120}$/u',
                'not_regex:/(.)\1{4,}/u',
            ],
            'state' => [
                'required',
                'string',
                'min:2',
                'max:120',
                'regex:/^(?=.*\p{L}.*\p{L})[\p{L}\s.\'\-,&\/]{2,120}$/u',
                'not_regex:/(.)\1{4,}/u',
            ],
            'country' => [
                'required',
                'string',
                'max:120',
                Rule::in(self::ALLOWED_COUNTRIES),
            ],
            'nature_of_enquiry' => [
                'required',
                'string',
                'max:120',
                Rule::in(self::ALLOWED_ENQUIRY_NATURES),
            ],
            'product_category' => [
                'nullable',
                'string',
                'min:2',
                'max:255',
                'regex:/[\p{L}\p{N}]/u',
                'not_regex:/https?:\/\/|www\.|<[^>]+>/i',
            ],
            'printing_technology' => [
                'nullable',
                'string',
                'min:2',
                'max:255',
                'regex:/[\p{L}\p{N}]/u',
                'not_regex:/https?:\/\/|www\.|<[^>]+>/i',
            ],
            'application_requirement' => [
                'required',
                'string',
                'min:3',
                'max:500',
                'regex:/\p{L}.*\p{L}/u',
                'not_regex:/https?:\/\/|www\.|<[^>]+>/i',
                'not_regex:/(.)\1{6,}/u',
                $this->spamContentRule(),
            ],
            'message' => [
                'nullable',
                'string',
                'min:5',
                'max:5000',
                'regex:/\p{L}.*\p{L}/u',
                'not_regex:/https?:\/\/|www\.|<[^>]+>|\[url=/i',
                'not_regex:/(.)\1{7,}/u',
                $this->spamContentRule(),
            ],
            'privacy_agreed' => ['accepted'],
        ];
    }

    /**
     * Get custom validation error messages for contact form fields.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website.max' => 'Unable to process this submission.',
            'name.regex' => 'Please enter your full name using letters only.',
            'name.not_regex' => 'Please enter a valid full name.',
            'company.not_regex' => 'Company name cannot contain URLs or HTML.',
            'email.regex' => 'Please enter a valid email address with a domain name.',
            'phone.regex' => 'Please enter a valid phone number using digits, spaces, +, -, or parentheses.',
            'city.regex' => 'Please enter a valid city name.',
            'city.not_regex' => 'Please enter a valid city name.',
            'state.regex' => 'Please enter a valid state name.',
            'state.not_regex' => 'Please enter a valid state name.',
            'country.in' => 'Please select a valid country from the list.',
            'nature_of_enquiry.in' => 'Please select a valid nature of enquiry from the list.',
            'product_category.not_regex' => 'Product category cannot contain URLs or HTML.',
            'printing_technology.not_regex' => 'Printing technology cannot contain URLs or HTML.',
            'application_requirement.regex' => 'Please describe your application or requirement in words.',
            'application_requirement.not_regex' => 'Links, HTML, or repeated junk characters are not allowed in this field.',
            'message.regex' => 'Please enter a meaningful enquiry message.',
            'message.not_regex' => 'Links, HTML, or repeated junk characters are not allowed in the message.',
        ];
    }

    /**
     * Reject common unsolicited spam phrases in enquiry text fields.
     */
    private function spamContentRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $text = mb_strtolower((string) $value);
            if (preg_match('/\b(viagra|cialis|casino|crypto\s+airdrop|buy\s+backlinks|seo\s+agency|adult\s+dating)\b/i', $text) === 1) {
                $fail('Your submission appears to contain prohibited promotional content.');
            }
        };
    }
}
