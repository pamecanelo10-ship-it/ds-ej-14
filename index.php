<?php

require_once 'modelo/auto.php';
$a= new Auto ();
$a->Marca = 'Fiat';
$a->Modelo = 'Argo';
$a->Color = 'Blanco';
$a->Patente = 'AB123CD';

$a->MostrarInformacion();