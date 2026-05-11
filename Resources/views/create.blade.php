@extends('layouts.app')

@section('content')
<div>
    <div class="content-header mb-3">
        <h1>Opret aftale</h1>
    </div>

    <form method="POST" action="{{ route('calendar.store') }}">
        @csrf

        <table class="table">
            <thead>
                <tr><th colspan="2">Aftale</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td width="150">Navn</td>
                    <td>
                        <input type="text" class="form-control" name="title" value="{{ old('title') }}">
                    </td>
                </tr>
                <tr>
                    <td>Beskrivelse</td>
                    <td>
                        <textarea class="form-control" rows="4" name="description">{{ old('description') }}</textarea>
                    </td>
                </tr>
                <tr>
                    <td>Link</td>
                    <td>
                        <input type="text" class="form-control" name="link" value="{{ old('link') }}">
                    </td>
                </tr>
                <tr>
                    <td>Aktiv</td>
                    <td>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="active" id="active" value="1" checked>
                            <label class="form-check-label" for="active">Aftalen er aktiv</label>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="table">
            <thead>
                <tr><th colspan="2">Dato</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td width="150">Fra</td>
                    <td>
                        <input type="datetime-local" class="form-control" name="available[from]" 
                               value="{{ old('available.from') }}">
                    </td>
                </tr>
                <tr>
                    <td>Til</td>
                    <td>
                        <input type="datetime-local" class="form-control" name="available[to]" 
                               value="{{ old('available.to') }}" >
                    </td>
                </tr>
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary">Opret aftale</button>
        <a href="{{ route('calendar.index') }}" class="btn btn-secondary">Tilbage</a>
    </form>
</div>
@endsection
