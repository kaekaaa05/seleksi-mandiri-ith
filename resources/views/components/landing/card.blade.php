<div class="card border-0 shadow-lg p-3">
    <div class="card-body text-center p-lg-5">
        <h2 class="fw-bold text-primary mb-3">{{ $title }}</h2>
        <p class="lead text-muted mb-4">{{ $description }}</p>
        <div class="d-grid d-md-block">
            <a href="{{ url($button['route']) }}" class="btn btn-primary btn-lg px-5 py-3 fw-bold rounded-pill">
                {{ $button['text'] }}
            </a>
        </div>
    </div>
</div>
