<?php

use App\DeliveryStatus;
use App\Livewire\ChangePassword;
use App\Livewire\PersonnalInfos;
use App\Livewire\Users\EditUser;
use App\Livewire\Users\ShowUser;
use App\Livewire\Users\UsersList;
use App\Livewire\Users\CreateUser;
use App\Livewire\Courier\CourierList;
use App\Livewire\Courier\CourierShow;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VueController;
use App\Livewire\Delivery\AdminShowDelivery;
use App\Livewire\Candidature\CandidatureList;
use App\Livewire\Delivery\AdminDeliveriesList;
use App\Livewire\Delivery\CourierShowDelivery;
use App\Livewire\Candidature\CandidaturesSaved;
use App\Livewire\Delivery\CustomerShowDelivery;
use App\Livewire\Delivery\CourierDeliveriesList;
use App\Livewire\Delivery\CustomerDeliveriesList;
use App\Livewire\Delivery\CustomerCreateDelivery;
use App\Http\Controllers\PublicDeliveryController;
use App\Http\Controllers\CourierDeliveryController;
use App\Http\Controllers\PaymentsWebhookController;
use App\Livewire\Candidature\CandidatureValidation;

Auth::routes();

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/apply',[VueController::class,'apply'])->name('apply');
Route::get('/about',[VueController::class,'about'])->name('about');

Route::get('/delivery/new', [PublicDeliveryController::class, 'create'])->name('delivery.new');
Route::get('/checkout', [PublicDeliveryController::class, 'checkout'])->name('delivery.checkout');
Route::post('/delivery', [PublicDeliveryController::class, 'store'])->name('delivery.store');

/*
|--------------------------------------------------------------------------
| Routes authentifiées
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    //route pour valider le payement
    Route::get('livraison/validation',[VueController::class,'payement_validation']);

    /*
    |--------------------------------------------------------------------------
    | Dashboard + paramètres perso
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [VueController::class, 'dashboard'])->name('dashboard');

    Route::get('/modifier-mot-de-passe', ChangePassword::class)->name('changePassword');

    Route::get('/modifier-infos-personnelles', PersonnalInfos::class)->name('changePersonnalInfos');

    /*
    |--------------------------------------------------------------------------
    | Administration
    |--------------------------------------------------------------------------
    */
    Route::prefix('administration/')
        ->as('administration.')
        ->middleware(['role:SuperAdmin|Admin|Support'])
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Candidatures
            |--------------------------------------------------------------------------
            */
            Route::prefix('candidatures/')
                ->as('candidatures.')
                ->group(function () {
                    Route::get('liste', CandidatureList::class)
                        ->name('candidatureList');

                    Route::get('sauvegardees', CandidaturesSaved::class)
                        ->name('candidaturesSaved');

                    Route::get('validation/{courier_application:id}', CandidatureValidation::class)
                        ->name('candidatureValidation');
                });

            /*
            |--------------------------------------------------------------------------
            | Utilisateurs
            |--------------------------------------------------------------------------
            */
            Route::prefix('utilisateurs/')
                ->as('users.')
                ->group(function () {
                    Route::get('liste', UsersList::class)
                        ->name('usersList');

                    Route::get('ajouter-un-utilisateur', CreateUser::class)
                        ->name('createUser');

                    Route::get('modifier-un-utilisateur/{user:id}', EditUser::class)
                        ->name('editUser');

                    Route::get('voir-un-utilisateur/{user:id}', ShowUser::class)
                        ->name('showUser');
                });

            /*
            |--------------------------------------------------------------------------
            | Livreurs
            |--------------------------------------------------------------------------
            */
            Route::prefix('livreurs/')
                ->as('couriers.')
                ->group(function () {
                    Route::get('liste', CourierList::class)
                        ->name('couriersList');

                    Route::get('voir-un-livreur/{user:id}', CourierShow::class)
                        ->name('courierShow');
                });

            /*
            |--------------------------------------------------------------------------
            | Livraisons admin
            |--------------------------------------------------------------------------
            */
            Route::prefix('livraisons/')
                ->as('deliveries.')
                ->group(function () {
                    Route::get('liste', AdminDeliveriesList::class)
                        ->name('adminDeliveriesList');

                    Route::get('voir-une-livraison/{delivery:id}', AdminShowDelivery::class)
                        ->name('adminShowDelivery');
                });
        });

    /*
    |--------------------------------------------------------------------------
    | Espace livreur
    |--------------------------------------------------------------------------
    */
    Route::prefix('livreur/')
        ->as('courier.')
        ->middleware(['role:Courier'])
        ->group(function () {

        Route::prefix('livraisons/')
            ->as('deliveries.')
            ->group(function () {
                Route::get('liste', CourierDeliveriesList::class)
                    ->name('courierDeliveriesList');

                Route::get('voir-une-livraison/{delivery:id}', CourierShowDelivery::class)
                    ->name('courierShowDelivery');
            });

        Route::post('deliveries/{delivery}/status', [CourierDeliveryController::class, 'updateStatus'])
            ->name('deliveries.updateStatus');

        Route::post('deliveries/{delivery}/confirm', [CourierDeliveryController::class, 'confirmOtp'])
            ->name('deliveries.confirmOtp');
    });

    /*
    |--------------------------------------------------------------------------
    | Espace client
    |--------------------------------------------------------------------------
    */
    Route::prefix('client/')
        ->as('client.')
        ->group(function () {

        Route::prefix('livraisons/')
            ->as('deliveries.')
            ->group(function () {
                Route::get('demander-livraison', CustomerCreateDelivery::class)->name('customerCreateDelivery');
                Route::get('liste', CustomerDeliveriesList::class)
                    ->name('clientDeliveriesList');

                Route::get('voir-une-livraison/{delivery:id}', CustomerShowDelivery::class)
                    ->name('clientShowDelivery');
            });
    });

});

/*Route::group(['middleware' => 'auth'], function() {

    //candidature
    Route::group(['prefix' => 'administration/','as'=>'administration.'], function() {
        Route::group(['prefix' => 'candidatures/','as'=>'candidatures.'], function() {
            Route::get('liste', CandidatureList::class)->name('candidatureList');
            Route::get('sauvegardées', CandidaturesSaved::class)->name('candidaturesSaved');
            Route::get('validation/{courier_application:id}/', CandidatureValidation::class)->name('candidatureValidation');
        });
        Route::group(['prefix' => 'utilisateurs/','as'=>'users.'], function() {
            Route::get('liste', UsersList::class)->name('usersList');
            Route::get('ajouter-un-utilisateur', CreateUser::class)->name('createUser');
            Route::get('modifier-un-utilisateur/{user:id}/', EditUser::class)->name('editUser');
            Route::get('voir-un-utilisateur/{user:id}/', ShowUser::class)->name('showUser');
        });
        Route::group(['prefix' => 'livreurs/','as'=>'couriers.'], function() {
            Route::get('liste', CourierList::class)->name('couriersList');
            Route::get('voir-un-livreur/{user:id}/', CourierShow::class)->name('courierShow');
        });
        Route::group(['prefix' => 'livraisons/','as'=>'deliveries.'], function() {
            Route::get('liste', AdminDeliveriesList::class)->name('adminDeliveriesList');
            Route::get('voir-une-livraison/{delivery:id}/', AdminShowDelivery::class)->name('adminShowDelivery');
        });
    });

    Route::group(['prefix' => 'Livreur','as'=>'courier.'], function() {
        Route::group(['prefix' => 'livraisons/','as'=>'deliveries.'], function() {
            Route::get('liste', CourierDeliveriesList::class)->name('courierDeliveriesList');
            Route::get('voir-une-livraison/{delivery:id}/', CourierShowDelivery::class)->name('courierShowDelivery');
        });
    });
    Route::get('/modifier-mot-de-passe', ChangePassword::class)->name('changePassword');
    Route::get('/modifier-infos-personnelles', PersonnalInfos::class)->name('changePersonnalInfos');

    // Webhook PSP (paiement confirmé) - URL appelée par le prestataire
    Route::post('/payments/webhook', [PaymentsWebhookController::class, 'handle'])->name('payments.webhook');

    // Livreur
    Route::post('/courier/deliveries/{delivery}/status', [CourierDeliveryController::class, 'updateStatus']);
    Route::post('/courier/deliveries/{delivery}/confirm', [CourierDeliveryController::class, 'confirmOtp']);

    //Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/dashboard', [VueController::class,'dashboard'])->name('dashboard');
});*/
