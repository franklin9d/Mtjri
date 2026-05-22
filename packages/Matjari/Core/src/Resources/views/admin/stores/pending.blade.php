@extends('matjari::layouts.master')
@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-4">{{ basename(str_replace('.blade.php', '', __FILE__)) }}</h1>
    <p class="text-gray-600">هذه الصفحة قيد التطوير</p>
</div>
@endsection
