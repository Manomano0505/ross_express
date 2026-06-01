<?php

namespace App\Http\Controllers;

use App\DeliveryStatus;
use App\Models\Delivery;
use App\Models\Payement;
use Illuminate\Http\Request;
use App\Models\PayementLinks;
use App\Domain\Services\PaymentService;

class VueController extends Controller
{
    public function apply(){

        return view('apply');
    }

    public function about(){

        return view('about');
    }

    public function dashboard(){
        return view('dashboard');
    }

    public function payement_validation(Request $request,PaymentService $paymentService){
        $token_link=substr($request->query('uniqueToken'), 0, 32);

        $catchPaiement=PayementLinks::where('token_link',$token_link)->first();

        if ($catchPaiement->status==0) {
            
            if (Payement::where([['grant_id',$catchPaiement->grant_id],['token',$catchPaiement->token],['transactionuuid',$catchPaiement->transactionuuid],['token_link',$catchPaiement->token_link]])->count()==0) {
                
                $url = "https://ehopay.com/api/verification-payment/".$catchPaiement->grant_id."/".$catchPaiement->token."/".$catchPaiement->transactionuuid;
                $res = file_get_contents($url);
                $result = json_decode($res);
                $etat = $result->{"data"}->{'status'}; 

                //if paiement failled
                if($etat == "FAILED")
                {
                  ?>
                    <div id="error-box">
                      <div class="dot"></div>
                      <div class="dot two"></div>
                      <div class="face2">
                        <div class="eye"></div>
                        <div class="eye right"></div>
                        <div class="mouth sad"></div>
                      </div>
                      <div class="shadow move"></div>
                      <div class="message"><h1 class="alert">Désolé !</h1><p>Votre paiement a échoué.</div>
                      <a href="index.php"><button class="button-box"><h1 class="red">Réessayer</h1></button></a>
                    </div>
                  <?php  
                }else{

                    //save payement
                    $payement=Payement::create($catchPaiement->toArray());

                    //update payement link status
                    $catchPaiement->status=!$catchPaiement->status;
                    $catchPaiement->save();

                    //mark deliveries as paid
                    $delivery = Delivery::find($payement->delivery->id);
                    
                    $flow = $paymentService->markPaymentAsPaid($delivery);

                    //redirect to success page
                    return redirect('/');
                }
            }
        }
    }
}
