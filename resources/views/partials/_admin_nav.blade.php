<div class="page-sidebar-inner slimscroll">
    <ul class="accordion-menu">
            <li class="sidebar-title">
                Général
            </li>
            <li class="{{ setMenuClass('home','active-page') }}">
                <a href="{{ route('home') }}" wire:navigate class="{{ setMenuActive('home') }}"><i class="material-icons-outlined">dashboard</i>Dashboard</a>
            </li>
            <li class="{{ setMenuClass('admin.usersList','active-page') }}">
                <a href="#" class="{{ setMenuActive('admin.usersList') }}" wire:navigate><i class="material-icons-outlined">account_circle</i>Profiles</a>
            </li>
            <li class="{{ setMenuClass('admin.identifiant','active-page') }}">
                <a href="#" class="{{ setMenuActive('admin.identifiantList') }}" wire:navigate><i class="material-icons-outlined">map</i>Suivi démo</a>
            </li>

            @role('Courier')
                <li class="sidebar-title">
                    Courier
                </li>
                <li class="{{ setMenuClass('courier.deliveries','active-page') }}">
                    <a href="{{ route('courier.deliveries.courierDeliveriesList') }}"><i class="material-icons-outlined">local_shipping</i>Livraison
                        @if ($assignedDeliveries>0)
                            <span class="badge badge-primary ml-3">{{$assignedDeliveries}}</span>
                        @endif
                    </a>
                </li>
            @endrole

            
                <li class="sidebar-title">
                    Client
                </li>
                <li class="{{ setMenuClass('client.deliveries.customerCreateDelivery','active-page') }}">
                    <a href="{{ route('client.deliveries.customerCreateDelivery') }}" wire:navigate class="{{ setMenuActive('client.deliveries.customerCreateDelivery') }}"><i class="material-icons-outlined">add_box</i>Créer Livraison</a>
                </li>
                <li class="{{ setMenuClass('client.deliveries.clientDeliveriesList','active-page') }}">
                    <a href="{{ route('client.deliveries.clientDeliveriesList') }}" wire:navigate class="{{ setMenuActive('hom') }}"><i class="material-icons-outlined">history_toggle_off</i>Mes livraisons</a>
                </li>

            @hasanyrole('SuperAdmin|Admin|Support')
                <li class="sidebar-title">
                    Administration
                </li>
                <li class="{{ setMenuClass('administration.users','active-page') }}">
                    <a href="#"><i class="material-icons-outlined">groups</i>Utilisateurs<i class="material-icons has-sub-menu">add</i></a>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('administration.users.createUser') }}" wire:navigate  class="{{ setMenuActive('administration.users.createUser') }}">Créer un utilisateur</a>
                        </li>
                        <li>
                            <a href="{{ route('administration.users.usersList') }}" wire:navigate  class="{{ setMenuActive('administration.users.usersList') }}">Liste des users</a>
                        </li>
                    </ul>
                </li>
                <li class="{{ setMenuClass('administration.deliveries','active-page') }}">
                    <a href="{{ route('administration.deliveries.adminDeliveriesList') }}" wire:navigate class="{{ setMenuActive('administration.deliveries') }}"><i class="material-icons-outlined">checklist</i>Livraisons</a>
                </li>
                <li class="{{ setMenuClass('administration.candidatures','active-page') }}">
                    <livewire:counter.candidature-counter/>
                    <ul class="sub-menu">
                        <li>
                            <a href="{{ route('administration.candidatures.candidatureList') }}" wire:navigate  class="{{ setMenuActive('administration.candidatures.candidatureList') }}">Liste des candidatures</a>
                        </li>
                        <li>
                            <a href="{{ route('administration.candidatures.candidaturesSaved') }}" wire:navigate class="{{ setMenuActive('administration.candidatures.candidaturesSaved') }}">Candidatures sauvegardées</a>
                        </li>
                    </ul>
                </li>
                <li class="{{ setMenuClass('administration.couriers','active-page') }}">
                    <a href="{{ route('administration.couriers.couriersList') }}" wire:navigate class="{{ setMenuActive('administration.couriers.couriersList') }}"><i class="material-icons-outlined">directions_bike</i>Livreurs</a>
                </li>
            @endhasanyrole
           
            {{--<li class="sidebar-title">
                Courier
            </li>
            <li class="{{ setMenuClass('cc.','active-page open') }}">
                <a href="#"><i class="material-icons">add_location</i>Location
                    <i class="material-icons has-sub-menu">add</i>
                </a>

                <ul class="sub-menu">
                    <li>
                        <a href="#" class="{{ setMenuActive('admin.arrondissementsList') }}">Liste des arrondissements</a>
                    </li>
                    <li>
                        <a href="#" class="{{ setMenuActive('admin.quartiersList') }}">Liste des quartiers</a>
                    </li>
                </ul>
            </li>--}}
        
        <li class="sidebar-title">
            Paramètres
        </li>
        <li class="{{ setMenuClass('changePersonnalInfos','active-page') }}">
            <a href="{{ route('changePersonnalInfos') }}" class="{{ setMenuActive('changePersonnalInfos') }}" wire:navigate><i class="material-icons-outlined">settings</i>Infos personnelles</a>
        </li>
        <li class="{{ setMenuClass('changePassword','active-page') }}">
            <a href="{{ route('changePassword') }}" class="{{ setMenuActive('changePassword') }}" wire:navigate><i class="material-icons-outlined">lock</i>Sécurité</a>
        </li>
        <li class="{{ setMenuClass('at.','active-page') }}">
            <a href="javascript:void(0)"  onclick="event.preventDefault();getElementById('logoutForm').submit()" ><i class="material-icons-outlined">logout</i>Déconnexion</a>
        </li>
        <li>
            <a href="#"><i class="material-icons">access_time</i>Change Log</a>
        </li>
    </ul>
</div>