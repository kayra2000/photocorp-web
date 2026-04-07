@extends('api.layout.app')
@section('content')

<style>
  .card-premium {
    border-radius: 15px;
    transition: all 0.3s ease;
  }
  .card-premium:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
  }
  .header-premium {
    background: #f8f9fa;
    border-bottom: 2px solid #edf2f9;
    padding: 1.25rem;
    border-top-left-radius: 15px !important;
    border-top-right-radius: 15px !important;
  }
  .header-premium h6 {
    font-weight: 700;
    color: #334155;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .bg-light-success { background: #e0f2f1; }
  .bg-light-warning { background: #fff3e0; }
  .bg-light-info { background: #e3f2fd; }
  .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
</style>

<div class="page-header mt-0">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12">
        <ul class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">{{ $breadcrumbTitle }}</li>
        </ul>
        <h4 class="mb-0">Welcome back! 👋</h4>
        <p class="text-muted">Here's a summary of your events and payments.</p>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Top Stat Cards -->
  <div class="col-md-4">
    <div class="card card-premium border-0 shadow-sm overflow-hidden">
      <div class="card-body p-4">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-light-info text-info me-3">
            <i class="fas fa-file-invoice-dollar fa-lg"></i>
          </div>
          <div>
            <p class="text-muted mb-0 small uppercase fw-bold">Total Bill</p>
            <h3 class="mb-0">₹{{ number_format($paymentChart['total']) }}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card card-premium border-0 shadow-sm overflow-hidden">
      <div class="card-body p-4">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-light-success text-success me-3">
            <i class="fas fa-cash-register fa-lg"></i>
          </div>
          <div>
            <p class="text-muted mb-0 small uppercase fw-bold">Advance Paid</p>
            <h3 class="mb-0 text-success">₹{{ number_format($paymentChart['advance']) }}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card card-premium border-0 shadow-sm overflow-hidden">
      <div class="card-body p-4">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-light-warning text-warning me-3">
            <i class="fas fa-exclamation-circle fa-lg"></i>
          </div>
          <div>
            <p class="text-muted mb-0 small uppercase fw-bold">Balance Due</p>
            <h3 class="mb-0 text-danger">₹{{ number_format($paymentChart['balance']) }}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Event Details & Payment Chart -->
  <div class="col-xl-8 col-lg-7">
    <div class="card card-premium border-0 shadow-sm mb-4">
      <div class="card-header header-premium d-flex justify-content-between align-items-center">
        <h6 class="mb-0">My Booked Events</h6>
        <a href="{{ route('api.customer.events') }}" class="btn btn-sm btn-primary">View Report</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="bg-light">
              <tr>
                <th class="ps-4">Event ID</th>
                <th>Type</th>
                <th>Estimated Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($customerEventList as $event)
                <tr>
                  <td class="ps-4 fw-bold text-primary">{{ $event->event_id }}</td>
                  <td>{{ $event->eventName->name ?? 'N/A' }}</td>
                  <td>
                    @if(count($event->getCeremonyData) > 0)
                      {{ date('d M, Y', strtotime($event->getCeremonyData->min('ceremony_start_date'))) }}
                    @else
                      ---
                    @endif
                  </td>
                  <td>
                    @if($event->balance_amount <= 0)
                      <span class="badge bg-light-success text-success rounded-pill px-3">Paid Full</span>
                    @else
                      <span class="badge bg-light-warning text-warning rounded-pill px-3">Pending</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center py-5">No events found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Image Details / Gallery -->
    <div class="card card-premium border-0 shadow-sm">
      <div class="card-header header-premium">
        <h6 class="mb-0">My Event Galleries 📸</h6>
      </div>
      <div class="card-body p-4">
        <div class="row g-3">
          @forelse($customerImagesData as $gallery)
            <div class="col-md-6 col-xl-4">
              <div class="border rounded p-3 d-flex align-items-center">
                <div class="avatar-sm bg-light-info text-info rounded me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                  <i class="fas fa-images"></i>
                </div>
                <div class="flex-grow-1 overflow-hidden">
                  <h6 class="mb-0 text-truncate">{{ $gallery->event->eventName->name ?? 'Gallery' }}</h6>
                  <small class="text-muted">{{ count($gallery->eventImages) }} Photos</small>
                </div>
                <a href="{{ route('api.getUploadedImage.show', ['event_id' => $gallery->event_id]) }}" class="btn btn-icon btn-sm btn-info ms-2">
                  <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div>
          @empty
            <div class="col-12 text-center py-4 text-muted">No galleries available yet.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <!-- Summary & Recent Payments -->
  <div class="col-xl-4 col-lg-5">
    <div class="card card-premium border-0 shadow-sm mb-4">
      <div class="card-header header-premium">
        <h6 class="mb-0">Bill Overview</h6>
      </div>
      <div class="card-body">
        <div style="height: 250px;">
          <canvas id="paymentPieChart"></canvas>
        </div>
        <div class="mt-4">
          <div class="d-flex justify-content-between mb-2">
            <span><i class="fas fa-circle text-primary me-2"></i>Paid</span>
            <span class="fw-bold">₹{{ number_format($paymentChart['advance']) }}</span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span><i class="fas fa-circle text-danger me-2"></i>Remaining</span>
            <span class="fw-bold">₹{{ number_format($paymentChart['balance']) }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="card card-premium border-0 shadow-sm">
      <div class="card-header header-premium">
        <h6 class="mb-0">Recent Payments</h6>
      </div>
      <div class="card-body p-0">
        <div class="list-group list-group-flush">
          @forelse($customerPaymentsData->sortByDesc('created_at')->take(5) as $pay)
            <div class="list-group-item p-3 border-0 border-bottom">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="mb-0">₹{{ number_format($pay->advanced_taken) }}</h6>
                  <small class="text-muted">{{ $pay->created_at->format('d M, Y') }}</small>
                </div>
                <span class="badge bg-light-success text-success">Confirmed</span>
              </div>
            </div>
          @empty
            <div class="p-4 text-center text-muted">No payment history.</div>
          @endforelse
        </div>
        @if(count($customerPaymentsData) > 0)
          <div class="p-3 text-center">
            <a href="{{ route('api.customer.payments') }}" class="btn btn-sm btn-outline-primary w-100">View All Transactions</a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const pctx = document.getElementById('paymentPieChart').getContext('2d');
    const paymentData = @json($paymentChart);
    
    new Chart(pctx, {
      type: 'doughnut',
      data: {
        labels: ['Paid', 'Balance'],
        datasets: [{
          data: [paymentData.advance, paymentData.balance],
          backgroundColor: ['#4099ff', '#FF5370'],
          hoverOffset: 4,
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '75%',
        plugins: {
          legend: { display: false }
        }
      }
    });
  });
</script>

@endsection
