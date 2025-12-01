<!-- header Start -->

@extends('api.layout.app')
@section('content')

<!-- Your dashboard content goes here -->

<!-- header End -->
<style>
  .chart-container {
  position: relative;
  width: 100%;
  height: 200px;
}
</style>



<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12">
        <ul class="breadcrumb">

          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page"><a href="javascript: void(0)">{{ $breadcrumbTitle }}</a></li>
        </ul>
      </div>
      @include('api.layout.alerts')
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-6 col-xxl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="flex-shrink-0">
            <h6 class="mb-0">Crew Type</h6>
          </div>
        </div>
        <div class="bg-body p-3 mt-3 rounded">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <canvas id="crewTypePieChart" width="200" height="200"></canvas>
            </div>
            <div class="flex-grow-1 ms-3">
              <ul class="chart-labels">
                <li><span class="color-box" style="background-color: #FF6384;"></span> Photographer</li>
                <li><span class="color-box" style="background-color: #36A2EB;"></span> Assistant</li>
                <li><span class="color-box" style="background-color: #FFCE56;"></span> Editor</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-xxl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="flex-shrink-0">
            <h6 class="mb-0">Editor Type</h6>
          </div>
        </div>
        <div class="bg-body p-3 mt-3 rounded">
          <div class="d-flex align-items-center">
            <div class="flex-shrink-0">
              <canvas id="editorPieChart" width="200" height="200"></canvas>
            </div>
            <div class="flex-grow-1 ms-3">
              <ul class="chart-labels">
                <li><span class="color-box" style="background-color: #FF0000;"></span> Photo Editor</li>
                <li><span class="color-box" style="background-color: #008000;"></span> Video Editor</li>
                <li><span class="color-box" style="background-color: #FFA500;"></span> Graphic Designer</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-xxl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="flex-shrink-0">
            Order Booking
          </div>
          <div class="">
            <label for="fields">Fields:</label>
            <select id="fields" name="fields">
              <option value="">Select</option>
              <option value="event">Event</option>
              <option value="ceremony">Ceremony</option>
              <option value="state">State</option>
              <option value="city">City</option>
              <option value="month">Month</option>
              <option value="year">Year</option>
              <option value="status">Status</option>
            </select>
          </div>
        </div>
        <div class="bg-body p-3 mt-3 rounded">
          <!-- <div class="">
            <canvas id="orderBookingBarChart" width="400" height="200"></canvas>
          </div> -->
          <div class="chart-container" style="position: relative; height:200px;">
            <canvas id="orderBookingBarChart"></canvas>
          </div>

        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-xxl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="flex-shrink-0">

          </div>
          <div class="flex-grow-1 ms-3">
            <h6 class="mb-0">Collection Day Wise / Month Wise</h6>
          </div>
        </div>
        <div class="bg-body p-3 mt-3 rounded">
          <div class="">
            <canvas id="myLineChart" width="400" height="200"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-xxl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="flex-shrink-0">

          </div>
          <div class="flex-grow-1 ms-3">
            <h6 class="mb-0">Total Collection</h6>
          </div>
        </div>
        <div class="bg-body p-3 mt-3 rounded">
          <div class="">
            <canvas id="totalCollectionBarChart" width="400" height="200"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-xxl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="flex-shrink-0">

          </div>
          <div class="flex-grow-1 ms-3">
            <h6 class="mb-0">Crew Rating</h6>
          </div>
        </div>
        <div class="bg-body p-3 mt-3 rounded">
          <div class="">
            <canvas id="crewRatingBarChart" width="400" height="200"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-xxl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="flex-shrink-0">
          </div>
          <div class="flex-grow-1 ms-3">
            <h6 class="mb-0">Ceremony Wise Booking</h6>
          </div>
          <div class="">
            <label for="monthSelect">Month Select:</label>
            <select id="monthSelect" name="monthSelect">
            </select>
          </div>
        </div>
        <div class="bg-body p-3 mt-3 rounded">
          <div class="">
            <canvas id="enquiryQuotationBooking"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-xxl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="flex-shrink-0">
          </div>
          <div class="flex-grow-1 ms-3">
            <h6 class="mb-0">Potential Business Comming(Next 12 Months) </h6>
          </div>
          <div class="">
            <label for="nextMonthSelect">Month Select:</label>
            <select id="nextMonthSelect" name="nextMonthSelect">
            </select>
          </div>
        </div>
        <div class="bg-body p-3 mt-3 rounded">
          <div class="">
            <canvas id="potentialBusiness"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Monthly Revenue</h5>
      </div>
      <div class="card-body">
        <h5 class="text-end my-2">5.44% <span class="badge bg-success">+2.6%</span> </h5>
        <div id="customer-rate-graph"></div>
      </div>
    </div>
  </div>
</div>
<!-- [ Main Content ] end -->

<!-- [ Main Content ] end -->




<!-- Footer Start -->
@endsection
<!-- Footer End -->