@extends('layouts.app')

@section('title', 'Tes ' . $testLabel)
@section('test_shell', '1')

@section('content')
@include('test.partials.psychological-take')
@endsection
