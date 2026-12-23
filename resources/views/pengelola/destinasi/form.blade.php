@extends('layouts.dashboard')
@section('title', $d->exists ? 'Ubah Destinasi' : 'Ajukan Destinasi')
@section('content')
@include('partials.destinasi-form', ['mode' => 'pengelola', 'action' => $d->exists ? route('pengelola.destinasi.update', $d) : route('pengelola.destinasi.store'), 'method' => $d->exists ? 'PUT' : 'POST'])
@endsection
