@extends('layouts.app')

@section('title', 'Status ' . $testLabel)
@section('test_shell', '1')

@section('content')
@include('test.partials.psychological-result')
@endsection
