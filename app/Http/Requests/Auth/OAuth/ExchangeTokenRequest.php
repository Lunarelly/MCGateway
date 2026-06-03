<?php

namespace App\Http\Requests\Auth\OAuth;

use App\Http\Requests\Request;
use Illuminate\Validation\Rule;

class ExchangeTokenRequest extends Request
{
    protected const string TEMPORARY_TOKEN = 'temporary_token';

    public function rules(): array
    {
        return [
            self::TEMPORARY_TOKEN => [
                'required',
                'string',
                Rule::exists('temporary_tokens', 'temporary_token')
            ]
        ];
    }

    public function getTemporaryToken(): string
    {
        return $this->input(self::TEMPORARY_TOKEN);
    }
}
