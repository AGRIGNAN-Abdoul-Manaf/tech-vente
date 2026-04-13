<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // On permet à n'importe quel utilisateur connecté (Admin ou Vendeur) de passer, 
        // ou on peut restreindre à auth()->user()->role === 'admin'
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock_alert' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,jfif|max:4096',
        ];
    }
    
    /**
     * Personnalisation des messages d'erreur en français
     */
    public function messages(): array
    {
        return [
            'stock.integer' => 'Le stock doit être un nombre entier (pas de décimale).',
            'price.numeric' => 'Le prix doit être un nombre valide.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'Format image refusé (seuls jpeg, png, jpg, gif, webp, jfif acceptés).',
        ];
    }
}
