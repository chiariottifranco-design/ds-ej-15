<?php

require_once 'modelo/alumno.php';

$a = new Alumno();

$a->Nombre = 'Franco';
$a->Apellido = 'Chiariotti';
$a->Curso= 'Segundo';
$a->Division = 'A';

$a->MostrarAlumno();