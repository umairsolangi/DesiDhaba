@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Pending Sellers Only -->
        <div class="col-12 mb-4">
            <div class="data-card h-100">
                <div class="data-card-header">
                    <h5 class="data-card-title">
                        <i class="fas fa-user-check text-warning me-2"></i>Pending Seller Approvals
                    </h5>
                </div>
                <div class="data-card-body">
                    @if(count($pendingSellers) > 0)
                        <ul class="seller-list">
                            @foreach($pendingSellers as $seller)
                            <li class="seller-item">
                                <div class="seller-avatar">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($seller->name) }}&background=4e73df&color=fff" alt="{{ $seller->name }}">
                                </div>
                                <div class="seller-info">
                                    <h6 class="seller-name">{{ $seller->name }}</h6>
                                    <p class="seller-email">{{ $seller->email }}</p>
                                </div>
                                <div class="ms-auto d-flex align-items-center">
                                    <span class="status-badge status-pending me-3">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                    <div class="d-flex">
                                        <form action="{{ route('admin.approveSeller', $seller->id) }}" method="POST" class="me-2 approval-form approve-form" data-entity-type="Seller">
                                            @csrf
                                            <button type="submit" class="action-btn approve" data-bs-toggle="tooltip" title="Approve Seller">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.rejectSeller', $seller->id) }}" method="POST" class="approval-form reject-form" data-entity-type="Seller">
                                            @csrf
                                            <button type="submit" class="action-btn reject" data-bs-toggle="tooltip" title="Reject Seller">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="data-card-empty">
                            <i class="fas fa-check-circle"></i>
                            <p>No pending sellers</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Generate a report function
    function generateReport() {
        toast.info('Generating report...', 'Report');
        
        // Simulate report generation
        setTimeout(() => {
            toast.success('Report generated successfully!', 'Report');
        }, 2000);
    }
</script>
@endsection