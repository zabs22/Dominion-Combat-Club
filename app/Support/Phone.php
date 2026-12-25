<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Phone numbers are stored one way (+251911234567), however they are typed.
 */
class Phone
{
    public static function normalize(?string $phone): ?string
    {
        $phone = preg_replace('/[^\d+]/', '', (string) $phone);
        $phone = preg_replace('/^00/', '+', $phone);

        // Ethiopian numbers: 0911 234567, 911 234567 or 251 911 234567
        if (preg_match('/^(?:\+?251|0)?([79]\d{8})$/', $phone, $local)) {
            return '+251'.$local[1];
        }

        return preg_match('/^\+[1-9]\d{8,14}$/', $phone) ? $phone : null;
    }

    /** Puts the stored form into the request. A number that is not valid stays as typed. */
    public static function prepare(Request $request): void
    {
        $typed = is_string($request->input('phone')) ? $request->input('phone') : '';

        $request->merge(['phone' => self::normalize($typed) ?? $typed]);
    }

    /** Rules for a new account, or for an existing one when its user id is given. */
    public static function rules(?int $ignore = null): array
    {
        return [
            'required',
            fn (string $attribute, mixed $value, \Closure $fail) => self::normalize($value) ?: $fail('Enter a full phone number, for example 0911 234 567.'),
            Rule::unique('users', 'phone')->ignore($ignore),
        ];
    }
}
