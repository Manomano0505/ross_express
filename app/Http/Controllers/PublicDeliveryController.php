<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Domain\Services\DeliveryService;
use App\Domain\Services\PaymentService;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PublicDeliveryController extends Controller
{
    public function create()
    {
        return view('delivery.delivery-create');
    }

    public function store(Request $request, DeliveryService $deliveryService, PaymentService $paymentService)
    {   
        $rules = [
            'pickup_address'  => ['required','string'],
            'dropoff_address' => ['required','string'],
            'package_type' => ['required','string','in:documents,nourriture,fragile,autre'],
            'package_description' => ['nullable','string'],
        
            'recipient_name'  => ['required','string'],
            'recipient_email' => ['required','email'],
            'recipient_phone' => ['required','string','regex:/^\+22901\d{8}$/'],
            'recipient_address' => ['nullable','string'],
        
            'payer' => ['required','in:SENDER,RECIPIENT'],
            'reason' => ['nullable','string'],
            'accept_terms' => ['required'],
        ];
        
        if (!auth()->check()) {
            $rules['sender_name']  = ['required','string'];
            $rules['sender_email'] = ['required','email'];
            $rules['sender_phone'] = ['required','string','regex:/^\+22901\d{8}$/'];
            $rules['sender_address'] = ['nullable','string'];
            $rules['access_mode'] = ['required','in:GUEST,AUTO_ACCOUNT'];
        
            if ($request->access_mode === 'AUTO_ACCOUNT') {
                $rules['sender_email'][] = 'unique:users,email';
                $rules['sender_phone'][] = 'unique:users,phone';
            }
        }
        
        $data = $request->validate($rules,[
        
            // Livraison
            'pickup_address.required'  => "L'adresse de départ est obligatoire.",
            'dropoff_address.required' => "L'adresse d'arrivée est obligatoire.",
        
            // Colis
            'package_type.required' => "Veuillez sélectionner un type de colis.",
            'package_type.in'       => "Le type de colis sélectionné est invalide.",
        
            // Expéditeur
            'sender_name.required'  => "Le nom de l'expéditeur est obligatoire.",
            'sender_email.required' => "L'email de l'expéditeur est obligatoire.",
            'sender_email.email'    => "L'email de l'expéditeur doit être valide.",
            'sender_email.unique'   => "Cet email expéditeur est déjà utilisé.",
            'sender_phone.required' => "Le téléphone de l'expéditeur est obligatoire.",
            'sender_phone.unique'   => "Ce téléphone expéditeur est déjà utilisé.",
            'sender_phone.regex'   => "Le numéro doit être au format +229 01 XX XX XX XX.",
        
            // Destinataire
            'recipient_name.required'  => "Le nom du destinataire est obligatoire.",
            'recipient_email.required' => "L'email du destinataire est obligatoire.",
            'recipient_email.email'    => "L'email du destinataire doit être valide.",
            'recipient_email.unique'   => "Cet email destinataire est déjà utilisé.",
            'recipient_phone.required' => "Le téléphone du destinataire est obligatoire.",
            'recipient_phone.unique'   => "Ce téléphone destinataire est déjà utilisé.",
            'recipient_phone.regex'   => "Le numéro doit être au format +229 01 XX XX XX XX.",
        
            // Paiement
            'payer.required' => "Veuillez indiquer qui paie la livraison.",
            'payer.in'       => "La valeur sélectionnée pour le paiement est invalide.",
        
            // Accès
            'access_mode.required' => "Veuillez choisir un mode d'accès.",
            'access_mode.in'       => "Le mode d'accès sélectionné est invalide.",
        
            // Conditions
            'accept_terms.required' => "Vous devez accepter les conditions générales.",
        ]);
        
        if (auth()->check()) {
            $user = auth()->user();
        
            $data['sender_name'] = $user->name;
            $data['sender_email'] = $user->email;
            $data['sender_phone'] = $user->phone;
            $data['sender_address'] = $user->address ?? null;
        }

        $client = auth()->user();
        
        if (!auth()->check() && ($data['access_mode'] ?? null) === 'AUTO_ACCOUNT') {
            $client = User::firstOrCreate(
                ['email' => $data['sender_email']],
                [
                    'name' => $data['sender_name'],
                    'phone' => $data['sender_phone'],
                    'password' => Hash::make('11111111'),
                ]
            );
        
            $client->assignRole('Client');
        }
        
        $delivery = $deliveryService->createDelivery($data, $client);

        $flow = $paymentService->startPaymentFlow($delivery,$client);

        if ($flow['action'] === 'REDIRECT') {
            return redirect()->to($flow['url']);
        }

        return redirect()->back()->with('success', 'Demande créée. Lien de paiement envoyé au destinataire.');
        

        /*$data = $request->validate([
            'pickup_address' => ['required','string'],
            'dropoff_address' => ['required','string'],
            'package_type' => ['required','string','in:documents,nourriture,fragile,autre'],
            'package_description' => ['nullable','string'],

            'sender_name' => ['required','string'],
            'sender_email' => ['required','email'],
            'sender_phone' => ['required','string'],
            'sender_address' => ['nullable','string'],

            'recipient_name' => ['required','string'],
            'recipient_email' => ['required','email'],
            'recipient_phone' => ['required','string'],
            'recipient_address' => ['nullable','string'],

            'payer' => ['required','in:SENDER,RECIPIENT'],
            'reason' => ['nullable','string'],
            'access_mode' => ['required','in:GUEST,AUTO_ACCOUNT'],
            'accept_terms' => ['required'],
        ],
        [
            // Livraison
            'pickup_address.required'  => "L'adresse de départ est obligatoire.",
            'dropoff_address.required' => "L'adresse d'arrivée est obligatoire.",

            // Colis
            'package_type.required' => "Veuillez sélectionner un type de colis.",
            'package_type.in'       => "Le type de colis sélectionné est invalide.",

            // Expéditeur
            'sender_name.required'  => "Le nom de l'expéditeur est obligatoire.",
            'sender_email.required' => "L'email de l'expéditeur est obligatoire.",
            'sender_email.email'    => "L'email de l'expéditeur doit être valide.",
            'sender_phone.required' => "Le téléphone de l'expéditeur est obligatoire.",

            // Destinataire
            'recipient_name.required'  => "Le nom du destinataire est obligatoire.",
            'recipient_email.required' => "L'email du destinataire est obligatoire.",
            'recipient_email.email'    => "L'email du destinataire doit être valide.",
            'recipient_phone.required' => "Le téléphone du destinataire est obligatoire.",

            // Paiement
            'payer.required' => "Veuillez indiquer qui paie la livraison.",
            'payer.in'       => "La valeur sélectionnée pour le paiement est invalide.",

            // Accès
            'access_mode.required' => "Veuillez choisir un mode d'accès.",
            'access_mode.in'       => "Le mode d'accès sélectionné est invalide.",

            // Conditions
            'accept_terms.required' => "Vous devez accepter les conditions générales.",
        ]);*/
    }

    public function checkout(){

        return view('checkout');
    }
}
