@extends('layouts.erreur')
@section('code', '403')
@section('title', 'Accès refusé')
@section('message', $exception->getMessage() ?: "Vous n'avez pas les droits nécessaires pour accéder à cette page.")
