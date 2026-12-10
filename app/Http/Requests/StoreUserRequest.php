<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use Closure;
use OpenPGP;
use OpenPGP_Message;
use OpenPGP_PublicKeyPacket;


class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'public_key' => ['required',
        
        function (string $attribute, mixed $value, Closure $fail) {
 try {
                        $decoded = OpenPGP::unarmor(trim($value), 'PGP PUBLIC KEY BLOCK');

                        if (! $decoded) {
                            $fail('Le format ASCII armored de la clé PGP est invalide.');
                            return;
                        }

                        $message = OpenPGP_Message::parse($decoded);

                        foreach ($message->packets as $packet) {
                            if ($packet instanceof OpenPGP_PublicKeyPacket) {
                                return; // Clé publique trouvée, validation réussie
                            }
                        }

                        $fail('Ce bloc PGP ne contient pas de clé publique valide.');
                    } 
                    
catch (\Throwable $e) {
                        $fail('La clé publique PGP est corrompue ou illisible.');
                    }
                },
         'unique:users,public_key', 'string', 'max:2048'],
           // 'pseudo' => 'required|string',
           /** 'password' => Password::min(8)
                         *->letters()
                         *->mixedCase()
                         *->numbers()
                         *->symbols()
                                       **/ 
        ];
                 
    }
}
