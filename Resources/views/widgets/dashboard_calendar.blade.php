<div>
    <div class="row">

        <!-- Venstre kolonne: Seneste events -->
        <div class="col-md-6 mb-4">
            <div class="shadow-sm border rounded-3 bg-white">
                <div class="bg-white border-bottom p-3 rounded-top">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-calendar-alt me-2"></i> Seneste Kalenderposter
                    </h5>
                </div>

                <ul class="list-group list-group-flush">
                    @forelse ($latestEvents as $event)
                        <li class="list-group-item py-2 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-dark">
                                        <span class="me-2"
                                              style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $event['color'] }}">
                                        </span>
                                        {{ $event['title'] }}
                                    </div>

                                    <div class="text-muted small">
                                        {{ $event['type'] }}
                                        @if($event['user_name'])
                                            · {{ $event['user_name'] }}
                                        @endif
                                    </div>
                                </div>

                                @if($event['link'])
                                    <a href="{{ $event['link'] }}" class="btn btn-sm btn-outline-dark">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4 border-0">
                            Ingen kalenderposter
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Højre kolonne: Statistik -->
        <div class="col-md-6 mb-4">
            <div class="shadow-sm border rounded-3 bg-white">
                <div class="bg-white border-bottom p-3 rounded-top">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-chart-pie me-2"></i> Kalenderstatistik
                    </h5>
                </div>

                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between border-0">
                        <strong>Total events</strong>
                        <span class="badge bg-light text-dark border">
                            {{ number_format($totalEvents, 0, ',', '.') }}
                        </span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between border-0">
                        <strong>Aktive events</strong>
                        <span class="badge bg-light text-dark border">
                            {{ number_format($activeEvents, 0, ',', '.') }}
                        </span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between border-0">
                        <strong>Denne måned</strong>
                        <span class="badge bg-light text-dark border">
                            {{ number_format($eventsCreatedThisMonth, 0, ',', '.') }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>

@push('styles')
<style>
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
</style>
@endpush
