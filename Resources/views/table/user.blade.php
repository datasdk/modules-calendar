@if($user)
    @php
        $address = $user->address()->first();
        $addressText = $address ? "{$address->street}, {$address->post_code} {$address->city}" : '-';
        $modalId = 'userModal' . $user->id;
    @endphp

    <!-- Trigger -->
    <a href="#" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
        {{ $user->first_name }} {{ $user->last_name }}
    </a>

    <!-- Modal -->
    <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modalId }}Label">
                        Brugeroplysninger: {{ $user->first_name }} {{ $user->last_name }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Luk"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted" width="120">Fornavn:</td>
                            <td>{{ $user->first_name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Efternavn:</td>
                            <td>{{ $user->last_name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email:</td>
                            <td><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Telefon:</td>
                            <td>{{ $user->contact->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Adresse:</td>
                            <td>{{ $addressText }}</td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Luk</button>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">Rediger</a>
                </div>
            </div>
        </div>
    </div>
@endif
