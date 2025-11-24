<h3>Nearest Colleges Results</h3>
<div class="row course_boxes">
    @forelse($colleges as $college)
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100 shadow-sm" style="border: 1px solid #ddd;">
            <div class="card-body text-center">
                @if($college->logo)
                <img src="{{ asset('storage/' . $college->logo) }}"
                     alt="{{ $college->name }}"
                     style="object-fit:contain; height:100px; width:100px; margin-bottom:10px;">
                @else
                <div style="height:100px; width:100px; background:#eee; margin:0 auto 10px; display:flex; align-items:center; justify-content:center;">No Logo</div>
                @endif

                <h5 class="card-title">{{ $college->name }}</h5>
                <p class="card-text text-muted small">{{ $college->address }}</p>

                @if(isset($college->distance))
                <p class="badge badge-info bg-info text-white">
                    {{ number_format($college->distance, 2) }} km away
                </p>
                @endif
            </div>
            <div class="card-footer bg-white border-top-0 text-center">
                <a href="/college/detail/{{ $college->id }}" class="btn btn-outline-primary btn-sm">View Details</a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center">
        <div class="alert alert-warning">No colleges found within 500km of this location.</div>
    </div>
    @endforelse
</div>
