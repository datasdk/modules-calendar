@extends('layouts.app')

@section('actions')
    <a href="{{ route('calendar.create') }}" class="btn btn-primary">Opret kalenderbegivenhed</a>
@endsection

@section('content')
    <livewire:table :config="Modules\Calendar\Tables\CalendarTable::class" />
@endsection