<?php
namespace App\Domain\Services;

use App\Models\User;
use App\DeliveryStatus;
use App\Models\Delivery;
use App\Models\PayementLinks;
use App\Domain\Services\DeliveryStatusService;

class PaymentService
{
    public function __construct(
        private DeliveryStatusService $statusService,
        private NotificationService $notif,
        private OtpService $otpService
    ) {}

    public function startPaymentFlow(Delivery $delivery, ?User $actor = null): array
    {
        //$checkoutUrl = $this->createCheckoutLink($delivery); 

        //$delivery->update(['status' => DeliveryStatus::AWAITING_PAYMENT->value]);

        // statut + historique
        $this->statusService->changeStatus($delivery, DeliveryStatus::AWAITING_PAYMENT);

        if ($delivery->payer === 'SENDER') {
            // payement request
            //uniquid token
            $token_link=md5(uniqid(rand()));
            // Créer un tableau avec les  clé suivants (parameters)
           
            $parameters['amount'] ='1'; //$_POST['total_somme'];   // montant de la transaction
            $parameters['currency'] = 'XOF';  // la devise utilisée
            $parameters['method'] = 'Ehopay';   // le nom de votre entreprise
            $parameters['success_url'] = 'http://127.0.0.1:8000/vote/validation?uniqueToken='.$token_link;  // url de callback sucessful
            $parameters['cancel_url'] = 'http://127.0.0.1:8000/vote/failled';    //url de callback failed
            $parameters['client_id'] = 'I7zTUlEH2y3iPOyJPVmguSKdzPIWUA';    // client id de votre compte marchand
            $parameters['client_secret'] = 'cpL66gu7gibAL3cCizof9e4oVenrjfK0SuNOFFvevajzMzbOEFDp3vsB2haUDSL4lOP3fF0cTz1wGdDanuRpiVwmak02AK6GgObs';  // client secret de votre compte marchand
            

            // Générer Url de paiement en utilisant les parametres  (LIVE)
            $endpoint = 'https://merchantapi.ehopay.com/api.php';
            $call = $endpoint . "?" . http_build_query($parameters);

            // envoyer une requête CURL or autres methods
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($ch, CURLOPT_URL, $call);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
            $response = curl_exec($ch);
            curl_close($ch);

            // $response contient la reponse du serveur avec l'url de paiement

            $dd = json_decode($response);

            // veuillez recupérer l'url de la réponse et redirigé les client vers cet url pour le paiement

            //dump($dd->{"data"}->{'url'}->{'approvedUrl'});
            // veuillez recupérer l'url de la réponse et redirigé les client vers cet url pour le paiement
            $lien = $dd->{"data"}->{'url'}->{'approvedUrl'}; 
            $grant_id = $dd->{"data"}->{'url'}->{'grant_id'}; 
            $token = $dd->{"data"}->{'url'}->{'urltoken'}; 
            $transactionuuid = $dd->{"data"}->{'url'}->{'transactionuuid'}; 
            
            //redirection

            $payement_link=PayementLinks::create([
                'grant_id'=>$grant_id,
                'token'=>$token,
                'transactionuuid'=>$transactionuuid,
                'token_link'=>$token_link,
                'delivery_id'=>$delivery->id,
                'user_id'=>$actor?->id,
            ]);
            
            // UI doit rediriger l'expéditeur
            return ['action' => 'REDIRECT', 'url' => $lien];
        }

        // payer = recipient => on envoie lien au destinataire
        $this->notif->sendPaymentLink($delivery->recipient_phone, $lien);

        return ['action' => 'LINK_SENT'];
    }

    public function markPaymentAsPaid(Delivery $delivery, ?string $pspRef = null): void
    {
        $delivery->update([
            'payment_status' => 'PAID',
        ]);

         // statut + historique
        $this->statusService->changeStatus($delivery, DeliveryStatus::VALIDATED);

        // OTP envoyé uniquement au destinataire après paiement OK
        $this->otpService->generateAndSendToRecipient($delivery);
    }

    private function createCheckoutLink(Delivery $delivery): string
    {
        return config('ross.checkout_base_url') . '?ref=' . $delivery->reference;
    }
}
