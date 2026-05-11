@extends('layouts.app')

@section('content')
<div class="container">

    <div class="content-header mb-3">
        <h1>Vis aftale</h1>
        <a href="{{ route('calendar.index') }}" class="btn btn-secondary">Tilbage</a>
    </div>

    <table class="table table-bordered">
        <tbody>
            <tr>
                <th width="200">Navn</th>
                <td>{{ $calendar->title }}</td>
            </tr>
            <tr>
                <th>Beskrivelse</th>
                <td>{{ $calendar->description }}</td>
            </tr>
            <tr>
                <th>Link</th>
                <td>
                    @if($calendar->link)
                        <a href="{{ $calendar->link }}" target="_blank">{{ $calendar->link }}</a>
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <th>Aktiv</th>
                <td>{{ $calendar->active ? 'Ja' : 'Nej' }}</td>
            </tr>
            <tr>
                <th>Fra</th>
                <td>{{ optional($calendar->data)['from'] ? \Carbon\Carbon::parse($calendar->data['from'])->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            <tr>
                <th>Til</th>
                <td>{{ optional($calendar->data)['to'] ? \Carbon\Carbon::parse($calendar->data['to'])->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            <tr>
                <th>Oprettet</th>
                <td>{{ $calendar->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Sidst opdateret</th>
                <td>{{ $calendar->updated_at->format('d/m/Y H:i') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="mt-3">
        <a href="{{ route('calendar.edit', $calendar->id) }}" class="btn btn-primary">Rediger</a>
        <form action="{{ route('calendar.destroy', $calendar->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Er du sikker på, du vil slette aftalen?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Slet</button>
        </form>
    </div>

</div>
@endsection
