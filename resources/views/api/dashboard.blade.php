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

<style>
  #abc {
    display: none;
  }

  #crewTypePieChart {
    max-width: 200px;
    max-height: 200px;
  }

  .pc-submenu {
    list-style-type: none;
    padding-left: 0;
  }

  .pc-submenu .pc-item {
    margin: 0;
  }

  .hide-sidebar {
    display: none;
  }

  .header-icon-container {
    display: block;
  }





  .card-equal-height {
    height: 100%;
    min-height: 300px;
  }

  .chart-container canvas {
    max-width: 100%;
    height: auto;
  }

  .color-box {
    display: inline-block;
    width: 12px;
    height: 12px;
    margin-right: 8px;
    border-radius: 2px;
  }

  .chart-labels {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .chart-labels li {
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    font-size: 0.9rem;
  }

  @media (max-width: 768px) {
    .card-equal-height {
      min-height: 350px;
      margin-bottom: 1rem;
    }

    .chart-container {
      height: 200px;
    }
  }

  @media (max-width: 576px) {
    .card-equal-height {
      min-height: 320px;
    }

    .chart-container {
      height: 180px;
    }
  }

  .form-select {
    min-width: 120px;
  }

  .card-body {
    display: flex;
    flex-direction: column;
  }

  .bg-body {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .card-header-monthly {
    background: #DFF2E3;
    background: linear-gradient(135deg, rgba(223, 242, 227, 0.24) 0%, rgba(223, 242, 227, 1) 54%);
    border-radius: 12px 12px 0 0;
    padding: 15px;
    border: none;
  }

  .card-header-monthly h5 {
    margin: 0;
    font-weight: 600;
    font-size: 1.2rem;
  }

  .card-body-monthly {
    padding: 30px;
  }

  .stats-container {
    display: flex;
    justify-content: space-around;
    margin-bottom: 30px;
    flex-wrap: wrap;
  }

  .stat-item {
    text-align: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    margin: 5px;
    flex: 1;
    min-width: 150px;
  }

  .stat-value {
    font-size: 1.5rem;
    font-weight: bold;
    color: #667eea;
  }

  .stat-label {
    font-size: 0.9rem;
    color: #6c757d;
    margin-top: 5px;
  }

  .chart-container-monthy {
    position: relative;
    height: 400px;
    margin-top: 20px;
  }

  .controls {
    margin-bottom: 20px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  .btn-custom {
    background: #DFF2E3;
    background: radial-gradient(circle, rgba(223, 242, 227, 0.24) 0%, rgba(197, 237, 206, 1) 0%);
    border: none;

    padding: 8px 16px;
    border-radius: 6px;
    transition: all 0.3s ease;
  }

  .btn-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }

  .btn-custom.active {
    background: #35c656;
  }

  @media (max-width: 768px) {
    .stats-container {
      flex-direction: column;
    }

    .controls {
      justify-content: center;
    }
  }

  .header-crew-type {
    background: #DFF2E3;
    background: linear-gradient(135deg, rgba(223, 242, 227, 0.24) 0%, rgba(223, 242, 227, 1) 54%);
    /* color: white; */
  }

  .header-editor-type {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
  }

  .header-order-booking {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
  }

  .header-collection-day {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
  }

  .header-total-collection {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: white;
  }

  .header-crew-rating {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    color: #333;
  }

  .header-ceremony-booking {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    color: #333;
  }

  .header-potential-business {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    color: #333;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 20px;
  }

  .stat-card {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 6px;
    text-align: center;
  }

  .stat-value {
    font-size: 24px;
    font-weight: bold;
    color: #007bff;
  }

  .stat-label {
    color: #666;
    font-size: 14px;
    margin-top: 5px;
  }
</style>
<div class="page-header">
  <div class="page-block">
    <div class="row align-items-center">
      <div class="col-md-12">
        <ul class="breadcrumb mb-3">

          <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page"><a href="javascript: void(0)">{{ $breadcrumbTitle }}</a></li>
        </ul>
      </div>
      @include('api.layout.alerts')
      @if(session('error'))
      <script>
        document.addEventListener('DOMContentLoaded', function() {
          showAlert('danger', `{!! session('error') !!}`);
        });
      </script>
      @endif
    </div>
  </div>
</div>
<div class="row g-3">
  @if(session('company_id') !='10')
    <div class="col-12 col-md-6 col-xl-4 col-xxl-4">
      <div class="card card-equal-height">
        <div class="card-header header-crew-type">
          <div class="d-flex align-items-center p-2">
            <div class="flex-shrink-0">
              <h6 class="mb-0">Crew Type</h6>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="bg-body p-3 rounded">
            <div class="row align-items-center">
              <div class="col-6">
                <div class="chart-container">
                  <canvas id="crewTypePieChart"></canvas>
                </div>
              </div>
              <div class="col-6">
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

    <div class="col-12 col-md-6 col-xl-4 col-xxl-4">
      <div class="card card-equal-height">
        <div class="card-header header-crew-type">
          <div class="d-flex align-items-center p-2">
            <div class="flex-shrink-0">
              <h6 class="mb-0">Editor Type</h6>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="bg-body p-3 rounded">
            <div class="row align-items-center">
              <div class="col-6">
                <div class="chart-container">
                  <canvas id="editorPieChart"></canvas>
                </div>
              </div>
              <div class="col-6">
                <ul class="chart-labels">
                  <li><span class="color-box" style="background-color: #4BC0C0;"></span> Photo Editor</li>
                  <li><span class="color-box" style="background-color: #9966ff;"></span> Video Editor</li>
                  <li><span class="color-box" style="background-color: #36a2eb;"></span> Graphic Designer</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-4 col-xxl-4">
      <div class="card card-equal-height">
        <div class="card-header header-crew-type ">
          <div class="d-flex align-items-center justify-content-between p-1">
            <div class="flex-shrink-0">
              <h6 class="mb-0">Order Booking</h6>
            </div>
            <div class="flex-shrink-0">
              <select id="fields" name="fields" class="form-select form-select-sm">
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
        </div>
        <div class="card-body">
          <div class="bg-body p-3 rounded">
            <div class="chart-container">
              <canvas id="orderBookingBarChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-4 col-xxl-4">
      <div class="card card-equal-height">
        <div class="card-header header-crew-type ">
          <div class="d-flex align-items-center p-2">
            <div class="flex-grow-1">
              <h6 class="mb-0">Collection Day Wise / Month Wise</h6>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="bg-body p-3 rounded">
            <div class="chart-container">
              <canvas id="myLineChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-4 col-xxl-4">
      <div class="card card-equal-height">
        <div class="card-header header-crew-type ">
          <div class="d-flex align-items-center p-2">
            <div class="flex-grow-1">
              <h6 class="mb-0">Total Collection</h6>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="bg-body p-3 rounded">
            <div class="chart-container">
              <canvas id="totalCollectionBarChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-4 col-xxl-4">
      <div class="card card-equal-height">
        <div class="card-header header-crew-type ">
          <div class="d-flex align-items-center p-2">
            <div class="flex-grow-1">
              <h6 class="mb-0">Crew Rating</h6>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="bg-body p-3 rounded">
            <div class="chart-container">
              <canvas id="crewRatingBarChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-4 col-xxl-4">
      <div class="card card-equal-height ">
        <div class="card-header header-crew-type ">
          <div class="d-flex align-items-center justify-content-between">

            <h6 class="mb-0">Ceremony Wise Booking</h6>
            <div class="flex-shrink-0">
              <select id="ceremonyBookingSelect" name="monthSelect" class="form-select form-select-sm">
                <option value="">Select Month</option>
              </select>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="bg-body p-3 rounded">
            <div class="chart-container">
              <canvas id="ceremonyBookingChart"></canvas>
            </div>
          </div>
        </div>
        <!-- <div class="stats-grid" id="ceremonyBookingStats"></div> -->
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-4 col-xxl-4">
      <div class="card card-equal-height ">
        <div class="card-header header-crew-type ">
          <div class="d-flex align-items-center justify-content-between">
            <div class="flex-grow-1 mb-2 mb-md-0">
              <h6 class="mb-0">Potential Business Coming </br>(Next 12 Months)</h6>
            </div>
            <div class="flex-shrink-0">
              <select id="potentialBusinessSelect" name="monthSelect" class="form-select form-select-sm">
                <option value="">Select Month</option>
              </select>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="bg-body p-3 rounded">
            <div class="chart-container">
              <canvas id="potentialBusinessChart"></canvas>
            </div>
          </div>
        </div>
        <!-- <div class="stats-grid" id="potentialBusinessStats"></div> -->
      </div>
    </div>

  <div class="col-lg-12 mt-3">
    <div class="card">
      <div class="card-header-monthly">
        <h5 class="mb-0">Monthly Revenue <span id="year-display">2025</span><span>(In INR)</span></h5>
      </div>
      <div class="card-body-monthly">
        <div class="stats-container">
          <div class="stat-item">
            <div class="stat-value" id="total-revenue">0</div>
            <div class="stat-label">Total Revenue</div>
          </div>
          <div class="stat-item">
            <div class="stat-value" id="avg-revenue">0</div>
            <div class="stat-label">Average Monthly</div>
          </div>
          <div class="stat-item">
            <div class="stat-value" id="best-month">-</div>
            <div class="stat-label">Best Month</div>
          </div>
          <div class="stat-item">
            <div class="stat-value" id="growth-rate">0%</div>
            <div class="stat-label">Growth Rate</div>
          </div>
        </div>

        <div class="controls">
          <button class="btn btn-custom active" data-year="2025">2025</button>
          <button class="btn btn-custom" data-year="2024">2024</button>
          <button class="btn btn-custom" data-chart="line">Line Chart</button>
          <button class="btn btn-custom" data-chart="bar">Bar Chart</button>
        </div>

        <div class="chart-container-monthy">
          <canvas id="monthly-revenue"></canvas>
        </div>
      </div>
    </div>
  </div>
  @else
  <h5>Welcome to PhotoCorp</h5>
  @endif
</div>
<!-- [ Main Content ] end -->

<!-- [ Main Content ] end -->



<script>
  const data = {
    // labels: ['Photographer', 'Assistant', 'Editor'], // Crew names related to photography
    datasets: [{
      data: [300, 50, 100],
      backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
      hoverBackgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
    }]
  };

  const ctx = document.getElementById('crewTypePieChart').getContext('2d');
  new Chart(ctx, {
    type: 'pie',
    data: data,
    options: {
      responsive: true
    }
  });
</script>

<!---------------------------- Editor Type --------------------------------->
<script>
  const editorData = {
    datasets: [{
      data: [300, 50, 100],
      backgroundColor: ['#4BC0C0', '#9966ff', '#36a2eb'], // Updated colors
      hoverBackgroundColor: ['#4BC0C0', '#9966ff', '#36a2eb'] // Updated hover colors
    }]
  };

  const editorctx = document.getElementById('editorPieChart').getContext('2d');
  new Chart(editorctx, {
    type: 'pie',
    data: editorData,
    options: {
      responsive: true
    }
  });
</script>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Dummy datasets for each field
  const dataSets = {
    event: {
      labels: ['Marriage', 'Birthday Party', 'Farewell', 'Other'],
      data: [25, 25, 35, 45],
      backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']

    },
    ceremony: {
      labels: ['Ring Ceremony', 'Anniversary', 'Wedding', ' Birthday'],
      data: [10, 30, 40, 60],
      backgroundColor: ['#9966FF', '#FF6384', '#36A2EB', '#FFCE56']
    },
    state: {
      labels: ['UP', 'Delhi', 'HR'],
      data: [40, 50, 70],
      backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
    },
    city: {
      labels: ['Noida', 'Delhi', 'Gurugram'],
      data: [50, 60, 80],
      backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
    },
    month: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      data: [20, 40, 45, 48, 90, 30, 50, 80, 60, 10, 79, 90],
      backgroundColor: ['#FF6384', '#008000', '#FFCE56', '#4682B4', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#8B0000', '#4682B4', '#008000']
    },
    year: {
      labels: ['2022', '2023', '2024'],
      data: [70, 80, 100],
      backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
    },
    status: {
      labels: ['Pending', 'Completed', 'Booked'],
      data: [60, 90, 110],
      backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
    }
  };

  // Create the bar chart
  const bookingctx = document.getElementById('orderBookingBarChart').getContext('2d');
  const orderBookingChart = new Chart(bookingctx, {
    type: 'bar',
    data: {
      labels: dataSets['event'].labels, // Default to 'event' data
      datasets: [{
        label: 'Order Bookings',
        data: dataSets['event'].data, // Default to 'event' data
        backgroundColor: dataSets['event'].backgroundColor
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  // Handle select change event
  document.getElementById('fields').addEventListener('change', function() {
    const selectedField = this.value;
    if (dataSets[selectedField]) {
      orderBookingChart.data.labels = dataSets[selectedField].labels;
      orderBookingChart.data.datasets[0].data = dataSets[selectedField].data;
      orderBookingChart.data.datasets[0].backgroundColor = dataSets[selectedField].backgroundColor;
      orderBookingChart.update();
    }
  });
</script>
<!-------------------------- Line Chart ------------------------------>
<script>
  // Function to generate dynamic data (example)
  function getRandomData(numPoints) {
    const data = [];
    for (let i = 0; i < numPoints; i++) {
      data.push(Math.floor(Math.random() * 100)); // Generate random data
    }
    return data;
  }

  // Dynamic labels (for x-axis)
  const labels = ['January', 'February', 'March', 'April', 'May', 'June', 'July'];

  // Data for the line chart, using dynamic data
  const lineChartData = {
    labels: labels,
    datasets: [{
      label: 'Sales',
      data: getRandomData(labels.length), // Dynamically generated data
      fill: false,
      borderColor: 'rgb(75, 192, 192)',
      tension: 0.1
    }]
  };

  // Create the line chart
  const linechartctx = document.getElementById('myLineChart').getContext('2d');
  const myLineChart = new Chart(linechartctx, {
    type: 'line',
    data: lineChartData,
    options: {
      responsive: true,
      scales: {
        x: {
          display: true
        },
        y: {
          beginAtZero: true
        }
      }
    }
  });

  // Example: Update the chart data dynamically after 3 seconds
  setTimeout(() => {
    myLineChart.data.datasets[0].data = getRandomData(labels.length);
    myLineChart.update();
  }, 3000);
</script>

<script>
  const photocorpLabels = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September'];
  const photocorpData = [150, 60, 180, 200, 220, 250, 230, 210, 240];
  const totalCollectiondata = {
    labels: photocorpLabels,
    datasets: [{
      label: 'Total Collection (in thousands)',
      data: photocorpData,
      backgroundColor: ['#FF6384', '#008000', '#4682B4', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#8B0000', ], // Color of the bars
      borderColor: '#FF4500', // Border color of the bars
      borderWidth: 1, // Border width of the bars
    }]
  };

  // Create the bar chart
  const totalctx = document.getElementById('totalCollectionBarChart').getContext('2d');
  const photocorpBarChart = new Chart(totalctx, {
    type: 'bar',
    data: totalCollectiondata,
    options: {
      responsive: true,
      scales: {
        x: {
          display: true
        },
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
<script>
  // Data for Crew Ratings (Photocorp)
  const crewLabels = ['Ramesh', 'Kabir', 'Shohil', 'Deepak', 'Arun', 'Abhi'];
  const crewRatings = [4.5, 3.8, 4.2, 4.0, 3.5, 4.7]; // Example ratings out of 5


  // Bar chart configuration
  const crewRatingdata = {
    labels: crewLabels,
    datasets: [{
      label: 'Crew Ratings',
      data: crewRatings,
      backgroundColor: '#4BC0C0', // Teal color for bars
      borderColor: '#2A9D8F', // Darker teal for bar borders
      borderWidth: 1
    }]
  };

  // Create the bar chart
  const crewRatingctx = document.getElementById('crewRatingBarChart').getContext('2d');
  const crewRatingBarChart = new Chart(crewRatingctx, {
    type: 'bar',
    data: crewRatingdata,
    options: {
      responsive: true,
      scales: {
        x: {
          display: true,
          title: {
            display: true,
            text: 'Crew Members'
          }
        },
        y: {
          display: true,
          title: {
            display: true,
            text: 'Rating (out of 5)'
          },
          beginAtZero: true
        }
      }
    }
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Categories for all charts
    const categories = ['Birthday', 'Wedding', 'Haldi', 'Anniversary', 'Others'];

    // Color schemes for different charts
    const colorSchemes = {
      current: {
        background: [
          'rgba(255, 99, 132, 0.6)',
          'rgba(54, 162, 235, 0.6)',
          'rgba(255, 206, 86, 0.6)',
          'rgba(75, 192, 192, 0.6)',
          'rgba(153, 102, 255, 0.6)'
        ],
        border: [
          'rgba(255, 99, 132, 1)',
          'rgba(54, 162, 235, 1)',
          'rgba(255, 206, 86, 1)',
          'rgba(75, 192, 192, 1)',
          'rgba(153, 102, 255, 1)'
        ]
      },
      potential: {
        background: [
          'rgba(255, 193, 7, 0.6)',
          'rgba(40, 167, 69, 0.6)',
          'rgba(23, 162, 184, 0.6)',
          'rgba(220, 53, 69, 0.6)',
          'rgba(108, 117, 125, 0.6)'
        ],
        border: [
          'rgba(255, 193, 7, 1)',
          'rgba(40, 167, 69, 1)',
          'rgba(23, 162, 184, 1)',
          'rgba(220, 53, 69, 1)',
          'rgba(108, 117, 125, 1)'
        ]
      }
    };

    // Generate months for current year (April 2025 to March 2026)
    function generateCurrentYearMonths() {
      const months = [
        'April 2025', 'May 2025', 'June 2025', 'July 2025', 'August 2025', 'September 2025',
        'October 2025', 'November 2025', 'December 2025', 'January 2026', 'February 2026', 'March 2026'
      ];
      return months;
    }

    const currentYearMonths = generateCurrentYearMonths();

    // Data sets for the two charts
    const dataSets = {
      ceremonyBooking: {
        'April 2025': [85, 60, 72, 82, 65],
        'May 2025': [90, 130, 78, 88, 70],
        'June 2025': [95, 135, 85, 95, 75],
        'July 2025': [45, 85, 35, 42, 28],
        'August 2025': [52, 92, 40, 48, 32],
        'September 2025': [58, 98, 45, 55, 38],
        'October 2025': [65, 105, 52, 62, 45],
        'November 2025': [72, 112, 58, 68, 50],
        'December 2025': [68, 108, 55, 65, 48],
        'January 2026': [75, 115, 62, 72, 55],
        'February 2026': [82, 122, 68, 78, 60],
        'March 2026': [78, 118, 65, 75, 58]
      },
      potentialBusiness: {
        'April 2025': [105, 80, 85, 95, 72],
        'May 2025': [112, 162, 92, 102, 78],
        'June 2025': [118, 168, 98, 108, 85],
        'July 2025': [60, 110, 45, 55, 35],
        'August 2025': [68, 118, 52, 62, 40],
        'September 2025': [75, 125, 58, 68, 45],
        'October 2025': [82, 132, 65, 75, 52],
        'November 2025': [90, 140, 72, 82, 58],
        'December 2025': [85, 135, 68, 78, 55],
        'January 2026': [95, 145, 75, 85, 62],
        'February 2026': [102, 152, 82, 92, 68],
        'March 2026': [98, 148, 78, 88, 65]
      }
    };

    // Chart instances
    const chartInstances = {};

    // Initialize charts
    function initializeChart(chartId, dataSetKey, colorScheme, selectId) {
      const ctx = document.getElementById(chartId).getContext('2d');
      const select = document.getElementById(selectId);

      // Populate dropdown with current year months
      currentYearMonths.forEach(month => {
        const option = document.createElement('option');
        option.value = month;
        option.text = month;
        select.appendChild(option);
      });

      // Set default to current month if it exists, otherwise first month
      const currentDate = new Date();
      const currentMonthName = currentDate.toLocaleString('default', {
        month: 'long'
      });
      const currentYear = currentDate.getFullYear();
      const defaultMonth = currentYearMonths.find(month =>
        month.includes(currentMonthName) && month.includes(currentYear.toString())
      ) || currentYearMonths[0];

      select.value = defaultMonth;

      // Initial data
      let selectedMonth = select.value;
      let chartData = dataSets[dataSetKey][selectedMonth] || dataSets[dataSetKey][currentYearMonths[0]];

      // Create chart
      chartInstances[chartId] = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: categories,
          datasets: [{
            label: `${dataSetKey.replace(/([A-Z])/g, ' $1').replace(/^./, str => str.toUpperCase())} for ${selectedMonth}`,
            data: chartData,
            backgroundColor: colorScheme.background,
            borderColor: colorScheme.border,
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true
            }
          },
          plugins: {
            legend: {
              display: true,
              position: 'top'
            }
          }
        }
      });

      // Add event listener for dropdown change
      select.addEventListener('change', function() {
        selectedMonth = select.value;
        chartData = dataSets[dataSetKey][selectedMonth] || dataSets[dataSetKey][currentYearMonths[0]];

        chartInstances[chartId].data.datasets[0].data = chartData;
        chartInstances[chartId].data.datasets[0].label = `${dataSetKey.replace(/([A-Z])/g, ' $1').replace(/^./, str => str.toUpperCase())} for ${selectedMonth}`;
        chartInstances[chartId].update();
      });
    }

    // Initialize both charts
    initializeChart('ceremonyBookingChart', 'ceremonyBooking', colorSchemes.current, 'ceremonyBookingSelect');
    initializeChart('potentialBusinessChart', 'potentialBusiness', colorSchemes.potential, 'potentialBusinessSelect');
  });
</script>


<!-- Include the theme JavaScript -->
<script src="../assets/js/theme.js"></script>

<script>
  // Load the CustomTheme.html dynamically
  fetch('../CustomTheme.html')
    .then(response => response.text())
    .then(data => {
      document.getElementById('theme-selector').innerHTML = data;
    })
    .catch(error => console.error('Error loading CustomTheme.html:', error));
</script>
<script>
  fetch('path/to/header.html')
    .then(response => response.text())
    .then(data => {
      document.getElementById('header-container').innerHTML = data;
    });
</script>



<script>
  $(document).ready(function() {
    // Sample data for different years (converted to INR)
    const revenueData = {
      2025: {
        months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        revenue: [3750, 4333, 4000, 5083, 4583, 5583, 6000, 5750, 6166, 6500, 6833, 7083],
        expense: [2500, 2800, 2700, 3000, 3100, 3300, 3400, 3350, 3550, 3600, 3700, 3900]
      },
      2024: {
        months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        revenue: [3166, 3500, 3750, 4000, 4250, 4500, 4833, 5083, 4916, 5250, 5500, 5833],
        expense: [2200, 2400, 2600, 2800, 2900, 3050, 3100, 3200, 3150, 3300, 3450, 3600]
      }
    };

    let currentYear = 2025;
    let currentChartType = 'line';
    let chart;

    // Initialize chart
    function initChart() {
      const ctx = $('#monthly-revenue')[0].getContext('2d');
      const data = revenueData[currentYear];

      if (chart) {
        chart.destroy();
      }

      chart = new Chart(ctx, {
        type: currentChartType,
        data: {
          labels: data.months,
          datasets: [{
              label: 'Monthly Revenue',
              data: data.revenue,
              backgroundColor: currentChartType === 'line' ? 'rgba(102, 126, 234, 0.1)' : 'rgba(102, 126, 234, 0.8)',
              borderColor: '#667eea',
              borderWidth: 3,
              fill: currentChartType === 'line',
              tension: 0.4,
              pointBackgroundColor: '#667eea',
              pointBorderColor: '#fff',
              pointBorderWidth: 2,
              pointRadius: 6,
              pointHoverRadius: 8,
              pointHoverBackgroundColor: '#764ba2',
              pointHoverBorderColor: '#fff'
            },
            {
              label: 'Monthly Expense',
              data: data.expense,
              backgroundColor: currentChartType === 'line' ? 'rgba(255, 99, 132, 0.1)' : 'rgba(255, 99, 132, 0.8)',
              borderColor: '#ff6384',
              borderWidth: 3,
              fill: currentChartType === 'line',
              tension: 0.4,
              pointBackgroundColor: '#ff6384',
              pointBorderColor: '#fff',
              pointBorderWidth: 2,
              pointRadius: 6,
              pointHoverRadius: 8,
              pointHoverBackgroundColor: '#ff6384',
              pointHoverBorderColor: '#fff'
            }
          ]

        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: true,
              position: 'top',
              labels: {
                usePointStyle: true,
                padding: 20,
                font: {
                  size: 14
                }
              }
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              titleColor: '#fff',
              bodyColor: '#fff',
              borderColor: '#667eea',
              borderWidth: 1,
              cornerRadius: 6,
              displayColors: true,
              callbacks: {
                label: function(context) {
                  return 'Revenue: ₹' + context.parsed.y.toLocaleString();
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: false,
              grid: {
                color: 'rgba(0, 0, 0, 0.1)',
                drawBorder: false
              },
              ticks: {
                callback: function(value) {
                  return '₹' + (value / 100000) + 'L';
                },
                color: '#6c757d',
                font: {
                  size: 12
                }
              }
            },
            x: {
              grid: {
                display: false
              },
              ticks: {
                color: '#6c757d',
                font: {
                  size: 12
                }
              }
            }
          },
          interaction: {
            intersect: false,
            mode: 'index'
          },
          animation: {
            duration: 2000,
            easing: 'easeInOutQuart'
          }
        }
      });
    }

    // Update statistics
    function updateStats() {
      const data = revenueData[currentYear];
      const total = data.revenue.reduce((sum, val) => sum + val, 0);
      const average = total / data.revenue.length;
      const maxRevenue = Math.max(...data.revenue);
      const maxIndex = data.revenue.indexOf(maxRevenue);
      const bestMonth = data.months[maxIndex];

      // Calculate growth rate (comparing first and last month)
      const firstMonth = data.revenue[0];
      const lastMonth = data.revenue[data.revenue.length - 1];
      const growthRate = ((lastMonth - firstMonth) / firstMonth * 100).toFixed(1);

      $('#total-revenue').text('₹' + total.toLocaleString());
      $('#avg-revenue').text('₹' + Math.round(average).toLocaleString());
      $('#best-month').text(bestMonth);
      $('#growth-rate').text(growthRate + '%');
      $('#year-display').text(currentYear);
    }

    // Year button click handlers
    $('[data-year]').click(function() {
      currentYear = parseInt($(this).data('year'));
      $('[data-year]').removeClass('active');
      $(this).addClass('active');
      initChart();
      updateStats();
    });

    // Chart type button click handlers
    $('[data-chart]').click(function() {
      currentChartType = $(this).data('chart');
      $('[data-chart]').removeClass('active');
      $(this).addClass('active');
      initChart();
    });

    // Initialize everything
    initChart();
    updateStats();

    // Auto-refresh animation every 10 seconds
    setInterval(function() {
      if (chart) {
        chart.update('active');
      }
    }, 10000);
  });
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->