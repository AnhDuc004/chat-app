<?php

namespace App\Http\Requests\Chat;

use App\Http\Requests\BaseFormRequest;

class CreateConversationRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'receiver_id' => 'required|integer|exists:users,id|not_in:' . auth()->id(),
        ];
    }
}
