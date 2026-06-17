@include('partials.delete-modal', [
    'itemId' => $per->idpersoneria,
    'destroyAction' => 'PersoneriaController@destroy',
    'entityName' => 'Personeria'
])
