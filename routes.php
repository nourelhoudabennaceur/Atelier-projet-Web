<?php
/** Routes conservées pour le travail individuel : Utilisateurs + Démarches. */
return [
    'dashboard' => ['DashboardController', 'index'],
    'users' => ['UserController', 'index'],
    'users-create' => ['UserController', 'create'],
    'users-update' => ['UserController', 'update'],
    'users-toggle' => ['UserController', 'toggleActive'],
    'demarches' => ['DemarchesController', 'index'],
];
