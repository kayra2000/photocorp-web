 <script src="{{ asset('assets/js/plugins/index.global.min.js')}}"></script>
 <script src="{{ asset('assets/js/plugins/sweetalert2.all.min.js')}}"></script>
 <script src="{{ asset('assets/js/pages/calendar.js')}}"></script>
 <script src="{{ asset('assets/js/plugins/apexcharts.min.js')}}"></script>
 <script src="{{ asset('assets/js/pages/dashboard-default.js')}}"></script>
 <script src="{{ asset('assets/js/plugins/popper.min.js')}}"></script>
 <script src="{{ asset('assets/js/plugins/simplebar.min.js')}}"></script>
 <script src="{{ asset('assets/js/plugins/bootstrap.min.js')}}"></script>
 <script src="{{ asset('assets/js/fonts/custom-font.js')}}"></script>
 <script src="{{ asset('assets/js/pcoded.js')}}"></script>
 <script src="{{ asset('assets/js/plugins/feather.min.js')}}"></script>
 <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

 <!-- <script>
     const table = document.getElementById("myTable");
     const headerRow = document.getElementById("headerRow");
     const bodyRows = table.querySelectorAll("tbody tr");
     const dropdown = document.getElementById("columnDropdown");

     // Generate checkboxes for each column
     Array.from(headerRow.children).forEach((th, index) => {
         const label = document.createElement("label");
         label.innerHTML = `<input type="checkbox" class="col-toggle" data-col="${index}" checked> ${th.textContent}`;
         dropdown.appendChild(label);
     });

     // Enable drag & drop for headers
     new Sortable(headerRow, {
         animation: 150,
         onEnd: function(evt) {
             const from = evt.oldIndex;
             const to = evt.newIndex;

             // Move <td> cells in each row to match header move
             bodyRows.forEach(row => {
                 const cells = Array.from(row.children);
                 const movedCell = cells[from];
                 row.removeChild(movedCell);
                 row.insertBefore(movedCell, from < to ? cells[to + 1] : cells[to]);
             });

             // Also reorder checkboxes in dropdown
             const checkboxes = Array.from(document.querySelectorAll(".col-toggle"));
             const movedLabel = checkboxes[from].parentElement;
             dropdown.removeChild(movedLabel);
             dropdown.insertBefore(movedLabel, from < to ? checkboxes[to].parentElement.nextSibling : checkboxes[to].parentElement);
         }
     });

     // Handle column hide/show toggles
     document.querySelectorAll(".col-toggle").forEach(toggle => {
         toggle.addEventListener("change", () => {
             const colIndex = parseInt(toggle.getAttribute("data-col"));
             const allRows = table.querySelectorAll("tr");
             allRows.forEach(row => {
                 if (row.children[colIndex]) {
                     row.children[colIndex].classList.toggle("hidden", !toggle.checked);
                 }
             });
         });
     });

     // Show/hide the dropdown
     const toggleBtn = document.getElementById("toggleBtn");
     const dropdownWrapper = document.getElementById("columnDropdownWrapper");

     toggleBtn.addEventListener("click", () => {
         dropdownWrapper.classList.toggle("open");
     });

     // Optional: close dropdown when clicking outside
     document.addEventListener("click", (e) => {
         if (!dropdownWrapper.contains(e.target)) {
             dropdownWrapper.classList.remove("open");
         }
     });
 </script> -->

 <script>
     sessionStorage.setItem('company_id', "{{ session('company_id') }}");
 </script>
 <script>
     document.getElementById('sidebar-hide').addEventListener('click', function(event) {
         event.preventDefault();
         var abcItem = document.getElementById('abc');
         if (abcItem.style.display === 'block') {
             abcItem.style.display = 'none';
         } else {
             abcItem.style.display = 'block';
         }
     });
 </script>
 <script>
     layout_change('light');
 </script>
 <script>
     layout_theme_contrast_change('false');
 </script>
 <script>
     change_box_container('false');
 </script>
 <script>
     layout_caption_change('true');
 </script>
 <script>
     layout_rtl_change('false');
 </script>
 <script>
     preset_change("preset-1");
 </script>
 <!-- Include the theme JavaScript -->
 <script src="{{ asset('assets/js/theme.js')}}"></script>

 <script>
     function printPage() {
         window.print();
     }
     //  fetch("{{ asset('CustomTheme.html') }}")
     //      .then(response => response.text())
     //      .then(data => {
     //          document.getElementById('theme-selector').innerHTML = data;
     //      })
     //      .catch(error => console.error('Error loading CustomTheme.html:', error));
 </script>

 <script>
     // ==============================Remark=================================

     const toggleIcon = document.getElementById('toggleIcon');
     const eyeIcon = document.querySelector('.fa-eye');
     const viewPageLink = document.getElementById('viewPage');

     if (toggleIcon) {
         toggleIcon.addEventListener('click', function() {
             toggleIcon.style.display = 'none';
             document.querySelector('.fa-eye').style.display = 'inline';
             document.getElementById('viewPage').style.display = 'inline';
         });
     }



     eyeIcon.addEventListener('click', function() {
         // Hide the eye icon and show the eye-slash icon
         eyeIcon.style.display = 'none';
         toggleIcon.style.display = 'inline'; // Show the eye-slash icon
         viewPageLink.style.display = 'none'; // Hide the view page link
     });



     document.querySelectorAll('.dd-toggle').forEach(toggle => {
         toggle.addEventListener('click', function() {
             const dropdownContent = this.nextElementSibling;
             dropdownContent.classList.toggle('show');

             const parentLi = this.closest('.side-li');
             parentLi.classList.toggle('expanded');

             if (parentLi.classList.contains('expanded')) {
                 parentLi.style.borderColor = '#5a3e7b';

                 parentLi.style.backgroundColor = '#e7f3ff';
             } else {
                 parentLi.style.borderColor = 'gainsboro';
                 parentLi.style.backgroundColor = '';
             }

             const chevron = this.querySelector('.fa-chevron-down');
             if (chevron) {
                 chevron.style.transform = dropdownContent.classList.contains('show') ? 'rotate(180deg)' : 'rotate(0deg)';
             }
         });
     });
 </script>

 <script>
     document.addEventListener("DOMContentLoaded", function() {
         document.querySelectorAll(".actionButton").forEach(button => {
             button.addEventListener("click", function(event) {
                 event.stopPropagation();

                 // Hide all menus first
                 document.querySelectorAll(".actionMenu").forEach(menu => {
                     //  menu.style.display = "none";
                 });

                 // Show the one next to this button
                 const actionMenu = this.nextElementSibling;
                 if (actionMenu) {
                     actionMenu.style.display = "block";
                 }
             });
         });

         // Hide all menus if clicked outside
         document.addEventListener("click", function() {
             document.querySelectorAll(".actionMenu").forEach(menu => {
                 menu.style.display = "none";
             });
         });

         // View, Edit, Delete actions
         //  document.querySelectorAll('.view-option').forEach(view => {
         //      view.addEventListener('click', function(event) {
         //          event.preventDefault();
         //          alert('View action triggered for ID: ' + this.dataset.id);
         //      });
         //  });

         //  document.querySelectorAll('.edit-option').forEach(edit => {
         //      edit.addEventListener('click', function(event) {
         //          event.preventDefault();
         //          alert('Do You Want to Edit: ' + this.dataset.id);
         //      });
         //  });

         $(document).on('click', '.edit-option', async function(e) {
             e.preventDefault();
             const id = $(this).data('id');
             const url = $(this).data('url');

             const confirm = await Swal.fire({
                 title: 'Edit Confirmation',
                 text: `Do you want to edit this record (ID: ${id})?`,
                 icon: 'question',
                 showCancelButton: true,
                 confirmButtonText: 'Yes, Edit',
                 cancelButtonText: 'Cancel'
             });

             if (confirm.isConfirmed) {
                 window.location.href = url;
             }
         });

         document.querySelectorAll('.delete-option').forEach(del => {
             del.addEventListener('click', function(event) {
                 event.preventDefault();
                 const row = this.closest('tr');
                 if (confirm('Are you sure you want to delete this item?')) {
                     row.remove();
                     alert('Item deleted successfully');
                 }
             });
         });
     });
 </script>
 <script>
     $(document).ready(function() {
         $("#preference1").change(function() {
             if ($(this).is(":checked")) {
                 $("#postProductionPrefer").show();
             } else {
                 $("#postProductionPrefer").hide();
             }
         });
     });
 </script>



 <script>
     document.addEventListener('DOMContentLoaded', function() {
         const latestRadio = document.getElementById('latest');
         const dataAllRadio = document.getElementById('dataAll');
         const latestDataTable = document.getElementById('latestData');
         const allDataTable = document.getElementById('allData');

         function toggleTables() {
             if (latestRadio.checked) {
                 latestDataTable.classList.add('show');
                 allDataTable.classList.remove('show');
             } else if (dataAllRadio.checked) {
                 allDataTable.classList.add('show');
                 latestDataTable.classList.remove('show');
             }
         }

         latestRadio.addEventListener('change', toggleTables);
         dataAllRadio.addEventListener('change', toggleTables);

         toggleTables();
     });
 </script>

 <script>
     $(document).ready(function() {
         $('#servicesRadio').show();
         $('#packageRadio').hide();
         $('input[name="options"]').change(function() {
             if ($(this).val() === 'services') {
                 $('#servicesRadio').show();

                 $('#packageRadio').hide();

             } else if ($(this).val() === 'package') {
                 $('#packageRadio').show();

                 $('#servicesRadio').show();
             }
         });
     });
 </script>

 <script>
     $(document).ready(function() {

         $('#packageDropdown').change(function() {
             let selectedPackage = $(this).val();
             if (selectedPackage) {
                 $('#packageDetails').show();
                 let packageData = getPackageData(selectedPackage);
                 $('#packageContent').html(packageData);
             } else {
                 $('#packageDetails').hide();
             }
         });

         function getPackageData(packageName) {
             let packageInfo = {
                 "package1": "<p><strong>Package 1</strong>: Includes X, Y, Z services. Price: $100</p>",
                 "package2": "<p><strong>Package 2</strong>: Includes A, B, C services. Price: $200</p>",
                 "package3": "<p><strong>Package 3</strong>: Includes P, Q, R services. Price: $300</p>"
             };
             return packageInfo[packageName] || "<p>No details available.</p>";
         }
     });
 </script>
 <script>
     document.addEventListener('DOMContentLoaded', function() {
         const freelanceRadio = document.getElementById('freelance');
         const salariedRadio = document.getElementById('salaried');
         const salaryDiv = document.getElementById('salaryDiv');
         const salaryLabel = document.getElementById('salaryLabel');


         function toggleSalaryInput() {
             if (salariedRadio.checked) {
                 salaryDiv.style.display = 'block';
                 salaryLabel.style.display = 'block';

             } else {
                 salaryDiv.style.display = 'none';
                 salaryLabel.style.display = 'none';

             }
         }

         freelanceRadio.addEventListener('change', toggleSalaryInput);
         salariedRadio.addEventListener('change', toggleSalaryInput);

         toggleSalaryInput();
     });
 </script>
 <script>
     document.getElementById('sidebar-hide').addEventListener('click', function(event) {
         event.preventDefault();
         var abcItem = document.getElementById('abc');
         if (abcItem.style.display === 'block') {
             abcItem.style.display = 'none';
         } else {
             abcItem.style.display = 'block';
         }
     });
 </script>

 </script>

 <!---------------------------- Crew Type --------------------------------->
 <script>
     const data = {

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
             backgroundColor: ['#FF0000', '#008000', '#FFA500'],
             hoverBackgroundColor: ['#FF6666', '#00CC00', '#FFB84D']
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


 <script>
     const dataSets = {
         event: {
             labels: ['Ring Ceremony', 'Marriage', 'Other'],
             data: [50, 30, 20],
             backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
         },
         ceremony: {
             labels: ['Birthday', 'Wedding', 'Anniversary'],
             data: [60, 40, 30],
             backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
         },
         state: {
             labels: ['State A', 'State B', 'State C'],
             data: [70, 50, 40],
             backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
         },
         city: {
             labels: ['City X', 'City Y', 'City Z'],
             data: [80, 60, 50],
             backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
         },
         month: {
             labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
             data: [90, 70, 60, 48, 90, 30, 50, 80, 60, 10, 69, 40],
             backgroundColor: ['#FF6384', '#008000', '#FFCE56', '#4682B4', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#8B0000', '#4682B4', '#008000']
         },
         year: {
             labels: ['2022', '2023', '2024'],
             data: [100, 80, 70],
             backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
         },
         status: {
             labels: ['Pending', 'Completed', 'Cancelled'],
             data: [110, 90, 60],
             backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
         }
     };

     // Create the bar chart
     const bookingctx = document.getElementById('orderBookingBarChart').getContext('2d');
     const orderBookingChart = new Chart(bookingctx, {
         type: 'bar',
         data: {
             labels: dataSets['event'].labels,
             datasets: [{
                 label: 'Order Bookings',
                 data: dataSets['event'].data,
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
             data.push(Math.floor(Math.random() * 100));
         }
         return data;
     }

     const labels = ['January', 'February', 'March', 'April', 'May', 'June', 'July'];

     const lineChartData = {
         labels: labels,
         datasets: [{
             label: 'Sales',
             data: getRandomData(labels.length),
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
     const crewLabels = ['John', 'Jane', 'Alice', 'Bob', 'Tom', 'Lisa'];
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
         // Photoshop event categories and data for each month
         const categories = ['Birthday', 'Wedding', 'Haldi', 'Anniversary', 'Others'];
         const monthlyData = {
             'January': [50, 80, 30, 40, 20],
             'February': [40, 60, 25, 35, 15],
             'March': [55, 75, 35, 45, 25],
             'April': [65, 85, 40, 50, 30],
             'May': [70, 90, 45, 55, 35],
             'June': [60, 70, 40, 50, 30],
             'July': [50, 80, 30, 40, 20],
             'August': [45, 85, 35, 60, 25],
             'September': [60, 95, 40, 70, 30],
             'October': [70, 100, 50, 75, 35],
             'November': [65, 90, 45, 65, 30],
             'December': [55, 85, 40, 60, 25],
         };

         // Get current month to last 12 months dynamically
         const currentDate = new Date();
         const months = [];
         for (let i = 0; i < 12; i++) {
             const date = new Date(currentDate.getFullYear(), currentDate.getMonth() - i, 1);
             const monthName = date.toLocaleString('default', {
                 month: 'long'
             });
             months.unshift(monthName); // Add month at the start
         }

         // Populate dropdown with months
         const monthSelect = document.getElementById('monthSelect');
         months.forEach(month => {
             const option = document.createElement('option');
             option.value = month;
             option.text = month;
             monthSelect.appendChild(option);
         });

         // Initial chart setup (with current month)
         let selectedMonth = monthSelect.value || months[0]; // Default to the first option (current month)
         let usageData = monthlyData[selectedMonth];

         // Render the bar chart
         const enquiryctx = document.getElementById('enquiryQuotationBooking').getContext('2d');
         let myBarChartEnquiry = new Chart(enquiryctx, {
             type: 'bar',
             data: {
                 labels: categories, // Photoshop categories
                 datasets: [{
                     label: `Photoshop Projects for ${selectedMonth} (Count)`,
                     data: usageData, // Data for selected month
                     backgroundColor: [
                         'rgba(255, 99, 132, 0.6)', // Birthday
                         'rgba(54, 162, 235, 0.6)', // Wedding
                         'rgba(255, 206, 86, 0.6)', // Haldi
                         'rgba(75, 192, 192, 0.6)', // Anniversary
                         'rgba(153, 102, 255, 0.6)' // Others
                     ],
                     borderColor: [
                         'rgba(255, 99, 132, 1)',
                         'rgba(54, 162, 235, 1)',
                         'rgba(255, 206, 86, 1)',
                         'rgba(75, 192, 192, 1)',
                         'rgba(153, 102, 255, 1)'
                     ],
                     borderWidth: 1
                 }]
             },
             options: {
                 scales: {
                     y: {
                         beginAtZero: true
                     }
                 }
             }
         });

         // Function to update the chart when month is selected
         monthSelect.addEventListener('change', function() {
             selectedMonth = monthSelect.value;
             usageData = monthlyData[selectedMonth]; // Get new data for selected month

             myBarChartEnquiry.data.datasets[0].data = usageData; // Update chart data
             myBarChartEnquiry.data.datasets[0].label = `Photoshop Projects for ${selectedMonth} (Count)`; // Update label
             myBarChartEnquiry.update(); // Re-render chart
         });

         // Business data for next 12 months
         const categoriesPotentialBusiness = ['Birthday', 'Wedding', 'Haldi', 'Anniversary', 'Others'];

         // Example potential business data for next 12 months (in counts)
         const potentialBusinessData = {
             'September 2024': [50, 80, 30, 40, 20],
             'October 2024': [60, 90, 35, 45, 25],
             'November 2024': [70, 100, 40, 50, 30],
             'December 2024': [55, 85, 35, 45, 25],
             'January 2025': [65, 90, 45, 55, 35],
             'February 2025': [60, 75, 40, 50, 30],
             'March 2025': [70, 95, 50, 60, 35],
             'April 2025': [80, 100, 55, 65, 40],
             'May 2025': [75, 95, 50, 60, 35],
             'June 2025': [85, 105, 60, 70, 45],
             'July 2025': [90, 110, 65, 75, 50],
             'August 2025': [95, 115, 70, 80, 55],
         };

         // Get current month and generate next 12 months dynamically
         const next12Months = [];
         for (let i = 0; i < 12; i++) {
             const date = new Date(currentDate.getFullYear(), currentDate.getMonth() + i, 1);
             const monthName = date.toLocaleString('default', {
                 month: 'long',
                 year: 'numeric'
             });
             next12Months.push(monthName); // Add month at the end
         }

         // Populate dropdown with the next 12 months
         const potentialBusinessSelect = document.getElementById('nextMonthSelect');
         next12Months.forEach(month => {
             const option = document.createElement('option');
             option.value = month;
             option.text = month;
             potentialBusinessSelect.appendChild(option);
         });

         // Initial chart setup (with the first month in the dropdown)
         let selectedPotentialMonth = potentialBusinessSelect.value || next12Months[0]; // Default to the first option (current month)
         let potentialBusinessUsageData = potentialBusinessData[selectedPotentialMonth]; // Data for selected month

         // Render the bar chart
         const potentialBusinessCtx = document.getElementById('potentialBusiness').getContext('2d');
         let potentialBusinessChart = new Chart(potentialBusinessCtx, {
             type: 'bar',
             data: {
                 labels: categoriesPotentialBusiness, // Business categories
                 datasets: [{
                     label: `Potential Business for ${selectedPotentialMonth} (Count)`,
                     data: potentialBusinessUsageData, // Data for selected month
                     backgroundColor: [
                         'rgba(255, 99, 132, 0.6)', // Birthday
                         'rgba(54, 162, 235, 0.6)', // Wedding
                         'rgba(255, 206, 86, 0.6)', // Haldi
                         'rgba(75, 192, 192, 0.6)', // Anniversary
                         'rgba(153, 102, 255, 0.6)' // Others
                     ],
                     borderColor: [
                         'rgba(255, 99, 132, 1)',
                         'rgba(54, 162, 235, 1)',
                         'rgba(255, 206, 86, 1)',
                         'rgba(75, 192, 192, 1)',
                         'rgba(153, 102, 255, 1)'
                     ],
                     borderWidth: 1
                 }]
             },
             options: {
                 scales: {
                     y: {
                         beginAtZero: true
                     }
                 }
             }
         });

         // Function to update the chart when a new month is selected
         potentialBusinessSelect.addEventListener('change', function() {
             selectedPotentialMonth = potentialBusinessSelect.value;
             potentialBusinessUsageData = potentialBusinessData[selectedPotentialMonth]; // Get new data for selected month

             potentialBusinessChart.data.datasets[0].data = potentialBusinessUsageData; // Update chart data
             potentialBusinessChart.data.datasets[0].label = `Potential Business for ${selectedPotentialMonth} (Count)`; // Update label
             potentialBusinessChart.update(); // Re-render chart
         });
     });
 </script>


 <!-- Include the theme JavaScript -->
 <script src="{{ asset('assets/js/theme.js')}}"></script>

 <script>
     // Load the CustomTheme.html dynamically
     //  fetch('../CustomTheme.html')
     //      .then(response => response.text())
     //      .then(data => {
     //          document.getElementById('theme-selector').innerHTML = data;
     //      })
     //      .catch(error => console.error('Error loading CustomTheme.html:', error));
 </script>
 <script>
     fetch('path/to/header.html')
         .then(response => response.text())
         .then(data => {
             document.getElementById('header-container').innerHTML = data;
         });
 </script>

 <script>
     function toggleCustomerFields() {
         const leadType = document.getElementById('leadType').value;
         const newCustomerFields = document.getElementById('newCustomerFields');
         const existingCustomerFields = document.getElementById('existingCustomerFields');

         if (leadType === 'newCustomer') {
             newCustomerFields.style.display = 'flex';
             newCustomerFields.querySelectorAll('input').forEach(input => input.disabled = false);

             existingCustomerFields.style.display = 'none';
             existingCustomerFields.querySelectorAll('input, select').forEach(input => input.disabled = true);

         } else if (leadType === 'existingCustomer') {
             existingCustomerFields.style.display = 'flex';
             existingCustomerFields.querySelectorAll('input, select').forEach(input => input.disabled = false);

             newCustomerFields.style.display = 'none';
             newCustomerFields.querySelectorAll('input').forEach(input => input.disabled = true);

         } else {

             newCustomerFields.style.display = 'none';
             newCustomerFields.querySelectorAll('input').forEach(input => input.disabled = true);

             existingCustomerFields.style.display = 'none';
             existingCustomerFields.querySelectorAll('input, select').forEach(input => input.disabled = true);
         }
     }

     function toggleEnquiryRows() {
         const enquiryType = document.getElementById('enquiryType').value;
         const individualRow = document.getElementById('Individual');
         const corporateRow = document.getElementById('Corporate');

         if (individualRow && corporateRow) {
             individualRow.style.display = 'none';
             corporateRow.style.display = 'none';

             if (enquiryType === 'Individual') {
                 individualRow.style.display = 'flex';
             } else if (enquiryType === 'Corporate') {
                 corporateRow.style.display = 'flex';
             }
         }

         const newCustomerVisible = document.getElementById('newCustomerFields').style.display === 'flex';
         if (newCustomerVisible) {
             const leadNameLabel = document.getElementById('lead_name_label');
             const mobileLabel = document.getElementById('lead_mobile_no_label');
             const emailLabel = document.getElementById('lead_email_id_label');

             const leadNameInput = document.getElementById('lead_name');
             const mobileInput = document.getElementById('lead_mobile_no');
             const emailInput = document.getElementById('lead_email');

             if (enquiryType === 'Individual') {
                 leadNameLabel.innerText = 'Customer Name*';
                 mobileLabel.innerText = 'Mobile No*';
                 emailLabel.innerText = 'Email ID';

                 leadNameInput.placeholder = 'Customer Name';
                 mobileInput.placeholder = 'Mobile No';
                 emailInput.placeholder = 'Email ID';
             } else if (enquiryType === 'Corporate') {
                 leadNameLabel.innerText = 'Company Name*';
                 mobileLabel.innerText = 'Contact No';
                 emailLabel.innerText = 'Email ID';

                 leadNameInput.placeholder = 'Company Name';
                 mobileInput.placeholder = 'Contact No';
                 emailInput.placeholder = 'Email ID';
             }
         }
     }

     document.addEventListener('DOMContentLoaded', function() {
         toggleCustomerFields();
         toggleEnquiryType();
         toggleEnquiryRows();

         document.getElementById('leadType').addEventListener('change', toggleCustomerFields);
         document.getElementById('enquiryType').addEventListener('change', toggleEnquiryRows);
     });
 </script>

 <script>
     function toggleEnquiryType() {
         const leadType = document.getElementById('leadType').value;
         const enquiryWrapper = document.getElementById('enquiryTypeWrapper');

         if (leadType === 'newCustomer') {
             enquiryWrapper.style.display = 'flex';
         } else {
             enquiryWrapper.style.display = 'none';
         }
     }
 </script>



 <!-- Event Section -->

 <script>
     $(document).ready(function() {
         $(".eventremark-button").click(function() {
             let queryId = $(this).data("id");
             $("#eventqueryId").text(queryId);

             let modal = new bootstrap.Modal(document.getElementById("eventremarksModal"));
             modal.show();
         });

         $("#eventRemarksForm").submit(function(e) {
             e.preventDefault();

             let remarks = $("#remarksInput").val();
             let queryId = $("#eventqueryId").text();


             let modal = bootstrap.Modal.getInstance(document.getElementById("eventremarksModal"));
             modal.hide();

             $("#remarksInput").val('');
         });
     });
 </script>

 <script>
     $(document).ready(function() {
         // Show eventRadio by default
         $('#eventRadio').show();
         $('#ceremonyRadio').hide();
         $('#packageRadio').hide();

         $('input.event_type').change(function() {
             // $('input[name="package_type"]').change(function() {
             if ($(this).val() === 'Event') {
                 $('#eventRadio').show();
                 $('#addMoreBtn').show();
                 $('#ceremonyRadio').hide();
                 $('#packageRadio').hide();
             } else if ($(this).val() === 'Ceremony') {
                 $('#ceremonyRadio').show();
                 $('#addMoreBtn').show();
                 $('#eventRadio').hide();
                 $('#packageRadio').hide();
             } else if ($(this).val() === 'Package') {
                 $('#packageRadio').show();
                 $('#addMoreBtn').hide();
                 $('#eventRadio').hide();
                 $('#ceremonyRadio').hide();
             }
         });
     });
 </script>

 <script>
     $(document).ready(function() {

         var rowCounter = $('.input-section-event').length ? $('.input-section-event').length - 1 : 0;

         function addMoreRow(buttonClicked) {

             var sectionWrapper = $(buttonClicked).closest('.section-container').find('.input-section-wrapper');
             var clonedSection = sectionWrapper.find('.input-section-event:last').clone();
             rowCounter++;
             clonedSection.attr('id', 'input' + rowCounter);
             clonedSection.find('input').val('');
             clonedSection.find('input').each(function() {
                 var originalId = $(this).attr('id');
                 if (originalId) {
                     var newId = originalId.split('-')[0] + '-' + rowCounter;
                     $(this).attr('id', newId);
                 }
             });

             clonedSection.find('.remove-btn').show();
             sectionWrapper.append(clonedSection);
         }

         $(document).on('click', '.add-more-btn', function(e) {
             e.preventDefault();
             addMoreRow(this);
         });

         $(document).on('click', '.remove-btn', function(e) {
             e.preventDefault();
             $(this).closest('.input-section-event').remove();
             if ($('.input-section-event').length === 1) {
                 location.reload();
             }
         });
     });
 </script>

 <script>
     $(document).ready(function() {

         $('#packageDropdown').change(function() {
             let selectedPackage = $(this).val();
             if (selectedPackage) {
                 $('#packageDetails').show();
                 $("#addMoreBtn").hide();
                 let packageData = getPackageData(selectedPackage);
                 $('#packageContent').html(packageData);
             } else {
                 $('#packageDetails').hide();
             }
         });

         function getPackageData(packageName) {
             let packageInfo = {
                 "package1": "<p><strong>Package 1</strong>: Includes X, Y, Z services. Price: $100</p>",
                 "package2": "<p><strong>Package 2</strong>: Includes A, B, C services. Price: $200</p>",
                 "package3": "<p><strong>Package 3</strong>: Includes P, Q, R services. Price: $300</p>"
             };
             return packageInfo[packageName] || "<p>No details available.</p>";
         }
     });



     document.getElementById("resetButton").addEventListener("click", function() {

         document.querySelectorAll("#eventRadio input").forEach(input => {
             input.value = "";
         });
         document.querySelectorAll("#ceremonyRadio input").forEach(input => {
             input.value = "";
         });
         document.querySelectorAll("#packageRadio input").forEach(input => {
             input.value = "";
         });
     });


     document.getElementById("printButton").addEventListener("click", function() {
         window.print();
     });
 </script>


 <!-- Event Quotation Section -->
 <script>
     const ceremonyQuotationOptions = {
         "Anniversary Shoot": ["Ring Ceremony", "Dinner Party"],
         "Birthday Shoots": ["Birthday party", "Cake Cutting", "Game Session"],
         "Bridal Shoots": ["Mehandi", "Haldi", "Bridal Portraits"],
         "Corporate Shoot": ["Award Function", "Annual Meet", "Team Photo"],
         "Engagement Shoots": ["Ring Exchange", "Family Portrait"],
         "Model Shoot": ["Indoor Shoot", "Outdoor Shoot", "Portfolio Session"]
     };

     function updateQuotationCeremonies() {
         const eventQuotationSelect = document.getElementById('eventNameQuotation');
         const ceremonyQuotationSelect = document.getElementById('ceremonyNameQuotation');
         const selectedQuotationEvent = eventQuotationSelect.value;

         // Clear current ceremony Quotation options
         ceremonyQuotationSelect.innerHTML = '';

         if (ceremonyQuotationOptions[selectedQuotationEvent]) {
             ceremonyQuotationOptions[selectedQuotationEvent].forEach(ceremony => {
                 const option = document.createElement('option');
                 option.value = ceremony;
                 option.text = ceremony;
                 ceremonyQuotationSelect.appendChild(option);
             });
         }
     }
 </script>
 <!-- Event Quotation Section -->



 <script>
     function fetchPincodeData(pincode) {
         if (pincode.length === 6 && /^[0-9]+$/.test(pincode)) {
             fetch(`https://api.postalpincode.in/pincode/${pincode}`)
                 .then(response => response.json())
                 .then(data => {
                     if (data[0].Status === "Success" && data[0].PostOffice.length > 0) {
                         const postOffices = data[0].PostOffice;

                         // Set state
                         const state = postOffices[0].State;
                         document.getElementById('state').value = state;

                         // Set city (first district as default)
                         const city = postOffices[0].District;
                         document.getElementById('city').value = city;

                         // Set state
                         //  const state = postOffices[0].State;
                         //  document.getElementById('state').innerHTML = `<option selected value="${state}">${state}</option>`;

                         //  // Set city options
                         //  const uniqueCities = [...new Set(postOffices.map(p => p.District))];
                         //  const citySelect = document.getElementById('city');
                         //  citySelect.innerHTML = '<option value="" disabled>Select City</option>';

                         //  uniqueCities.forEach(city => {
                         //      const selected = (city === "{{ old('city', $crew['city'] ?? '') }}") ? 'selected' : '';
                         //      citySelect.innerHTML += `<option value="${city}" ${selected}>${city}</option>`;
                         //  });

                     } else {
                         resetDropdowns();
                     }
                 })
                 .catch(error => {
                     console.error("API Error:", error);
                     resetDropdowns();
                 });
         } else {
             resetDropdowns();
         }
     }

     function resetDropdowns() {
         document.getElementById('state').innerHTML = '<option value="" disabled selected>Select State</option>';
         document.getElementById('city').innerHTML = '<option value="" disabled selected>Select City</option>';
     }

     document.addEventListener('DOMContentLoaded', function() {
         const pincodeInput = document.getElementById('pincode');

         if (pincodeInput.value.trim().length === 6) {
             fetchPincodeData(pincodeInput.value.trim());
         }

         pincodeInput.addEventListener('blur', function() {
             fetchPincodeData(this.value.trim());
         });
     });
 </script>

 <script>
     function filterSkillsByType(selectedType) {
         document.getElementById('role').value = selectedType;
         const buttons = document.querySelectorAll('.crew-skill-btn');

         buttons.forEach(button => {
             const skillType = button.getAttribute('data-type');
             const skillId = button.getAttribute('data-id');
             if (
                 (selectedType === "Both") || skillType === selectedType
             ) {
                 button.style.display = "inline-block";
             } else {
                 button.style.display = "none";
                 button.classList.remove('active');

                 // Remove hidden input if not visible
                 const skillId = button.getAttribute('data-id');
                 document.querySelectorAll(`input.skill-input[value="${skillId}"]`).forEach(i => i.remove());
             }
         });
     }


     function toggleSkill(button) {
         button.classList.toggle('active');
         const skillId = button.getAttribute('data-id');
         const selectedSkills = document.getElementById('selectedSkills');

         if (button.classList.contains('active')) {
             // Add input if not already there
             if (!document.querySelector(`input.skill-input[value="${skillId}"]`)) {
                 const hiddenInput = document.createElement('input');
                 hiddenInput.type = 'hidden';
                 hiddenInput.name = 'crew_skills[]';
                 hiddenInput.value = skillId;
                 hiddenInput.classList.add('skill-input');
                 selectedSkills.appendChild(hiddenInput);
             }
         } else {
             document.querySelectorAll(`input.skill-input[value="${skillId}"]`).forEach(i => i.remove());
         }
     }

     $(document).ready(function() {
         const selectedType = $('#crewType').val();
         filterSkillsByType(selectedType);

         $('#crewType').on('change', function() {
             filterSkillsByType(this.value);
         });

         const normalizedSkills = existingSkills.map(id => id.toString());

         // Pre-select buttons and hidden inputs
         const buttons = document.querySelectorAll('.crew-skill-btn');
         buttons.forEach(button => {
             const skillId = button.getAttribute('data-id');
             if (normalizedSkills.includes(skillId)) {
                 button.classList.add('active');

                 if (!document.querySelector(`input.skill-input[value="${skillId}"]`)) {
                     const hiddenInput = document.createElement('input');
                     hiddenInput.type = 'hidden';
                     hiddenInput.name = 'crew_skills[]';
                     hiddenInput.value = skillId;
                     hiddenInput.classList.add('skill-input');
                     document.getElementById('selectedSkills').appendChild(hiddenInput);
                 }
             }
         });
     });
 </script>



 <script>
     function enableDragDrop(zoneId, previewSelector) {
         const dropZone = document.getElementById(zoneId);
         const input = dropZone.querySelector('input[type="file"]');
         const preview = document.querySelector(previewSelector);

         // Click on drop-zone = trigger input
         dropZone.addEventListener('click', () => input.click());

         // Handle file input change
         input.addEventListener('change', () => {
             if (input.files.length > 0) {
                 showPreview(input.files[0], preview);
             }
         });

         // Drag over effect
         dropZone.addEventListener('dragover', (e) => {
             e.preventDefault();
             dropZone.classList.add('dragover');
         });

         dropZone.addEventListener('dragleave', () => {
             dropZone.classList.remove('dragover');
         });

         // Drop file
         dropZone.addEventListener('drop', (e) => {
             e.preventDefault();
             dropZone.classList.remove('dragover');

             if (e.dataTransfer.files.length > 0) {
                 input.files = e.dataTransfer.files;
                 showPreview(input.files[0], preview);
             }
         });

         function showPreview(file, previewEl) {
             if (!file || !previewEl) return;

             // If image -> show thumbnail
             if (file.type.startsWith("image/")) {
                 const reader = new FileReader();
                 reader.onload = function(e) {
                     previewEl.src = e.target.result;
                     previewEl.style.display = "block";
                 };
                 reader.readAsDataURL(file);
             } else {
                 // If not image (doc/pdf), just hide image preview
                 previewEl.style.display = "none";
             }
         }
     }

     // init for image & docs
     enableDragDrop('dropZoneImage', '.logo-preview');
     enableDragDrop('dropZoneDocs', '#crewDocPreview');
 </script>



 <script>
     window.addEventListener('DOMContentLoaded', function() {
         document.getElementById('customerType').dispatchEvent(new Event('change'));
     });

     document.getElementById('customerType').addEventListener('change', function() {
         const isCorporate = this.value === 'Corporate';

         // Toggle visibility by group
         document.getElementById('gstGroup').classList.toggle('d-none', !isCorporate);
         document.getElementById('anniversaryGroup').classList.toggle('d-none', isCorporate);
         document.getElementById('dobGroup').classList.toggle('d-none', isCorporate);

         // Update labels
         document.getElementById('customerIdLabel').textContent = isCorporate ? 'Company ID*' : 'Customer ID*';
         document.getElementById('customerNameLabel').textContent = isCorporate ? 'Company Name*' : 'Customer Name*';
         document.getElementById('customerContactLabel').textContent = isCorporate ? 'Mobile No.*' : 'Mobile No.*';
         document.getElementById('emailLabel').textContent = isCorporate ? 'Email ID' : 'Customer Email*';

         // Update placeholders
         document.getElementById('customerIdInput').placeholder = isCorporate ? 'Company ID' : 'Customer ID';
         document.getElementById('customerNameInput').placeholder = isCorporate ? 'Company Name' : 'Customer Name';
         document.getElementById('customerContactInput').placeholder = isCorporate ? 'Mobile No.*' : 'Mobile No.*';
         document.getElementById('emailInput').placeholder = isCorporate ? 'Email ID' : 'Customer Email';
     });
 </script>
 <script>
     function showAlert(type, messageHtml) {
         const iconMap = {
             success: 'fa-check-circle',
             error: 'fa-exclamation-circle',
             warning: 'fa-exclamation-triangle',
             danger: 'fa-exclamation-triangle'
         };

         const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show d-flex align-items-start gap-2 mt-2" role="alert" id="autoDismissAlert">
            <i class="fa ${iconMap[type]} fs-5 mt-1"></i>
            <div>${messageHtml}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        `;

         document.getElementById('alert-container').innerHTML = alertHtml;

         setTimeout(() => {
             const alert = document.getElementById('autoDismissAlert');
             if (alert) {
                 alert.classList.remove('show');
                 alert.classList.add('fade');
                 setTimeout(() => alert.remove(), 30000);
             }
         }, 30000);
     }
 </script>



 <script>
     const eventIdSelect = document.getElementById('eventId');
     const ceremonyDropdown = document.getElementById('ceremonyDropdown');

     async function fetchCeremoniesByEventId(eventId) {
         if (!eventId) return;

         const jwtToken = await fetchJwtToken();
         if (!jwtToken) return;

         fetch(`${API_BASE_URL}/ceremonies/getCeremonyByEventId/${eventId}`, {
                 headers: {
                     'Authorization': 'Bearer ' + jwtToken,
                     'Accept': 'application/json',
                     'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                 },
             })
             .then(response => response.json())
             .then(data => {
                 ceremonyDropdown.innerHTML = '';

                 const placeholderOption = document.createElement('option');
                 placeholderOption.textContent = 'Select';
                 placeholderOption.disabled = true;
                 ceremonyDropdown.appendChild(placeholderOption);

                 data.forEach(ceremony => {
                     const option = document.createElement('option');
                     option.value = ceremony.id;
                     option.textContent = ceremony.name;

                     if (selectedCeremonies.includes(String(ceremony.id)) || selectedCeremonies.includes(Number(ceremony.id))) {
                         option.selected = true;
                     }

                     ceremonyDropdown.appendChild(option);
                 });
             })
             .catch(error => {
                 console.error('Error fetching ceremonies:', error);
             });
     }

     // Event trigger
     eventIdSelect.addEventListener('change', function() {
         const selectedEventId = this.value;
         fetchCeremoniesByEventId(selectedEventId);
     });

     // Auto-trigger if in edit mode and event is pre-selected
     window.addEventListener('DOMContentLoaded', function() {
         const selectedEventId = eventIdSelect.value;
         if (selectedEventId) {
             fetchCeremoniesByEventId(selectedEventId);
         }
     });
 </script>

 <script>
     let fetchTimer = null;

     function fetchCustomerDetails(customerId) {
         clearTimeout(fetchTimer);

         fetchTimer = setTimeout(async () => {
             //  const notFoundMsg = document.getElementById('customerNotFoundMsg');

             if (!customerId.trim()) {
                 clearCustomerFields();
                 //  notFoundMsg.style.display = 'none';
                 return;
             }

             // 🔐 Fetch the JWT token
             const jwtToken = await fetchJwtToken();
             if (!jwtToken) {
                 console.error("JWT Token missing.");
                 return;
             }

             fetch(`${API_BASE_URL}/enquiries/get-customer-details/${customerId}`, {
                     method: 'GET',
                     headers: {
                         'Authorization': 'Bearer ' + jwtToken,
                         'Accept': 'application/json',
                         'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                     }
                 })

                 .then(response => response.json())
                 .then(data => {
                     if (data.success && data.customer) {

                         const customer = data.customer;
                         document.getElementById('existing_name').value = customer.name || '';
                         document.getElementById('existing_email').value = customer.email_id || '';
                         document.getElementById('existing_mobile_no').value = customer.mobile_no || '';
                         document.getElementById('existing_contact').value = customer.contact_person || '';
                         document.getElementById('existing_alternate_contact_no').value = customer.alternate_contact_no || '';

                         const enquiryTypeSelect = document.getElementById('enquiryType');
                         enquiryTypeSelect.value = customer.type || '';

                         //  document.getElementById('existingCustomerFields').style.display = 'flex';
                         //  notFoundMsg.style.display = 'none';
                     } else {
                         clearCustomerFields();
                         //  document.getElementById('existingCustomerFields').style.display = 'none';
                         //  notFoundMsg.style.display = 'block';
                     }
                 })
                 .catch(error => {
                     console.error('Error fetching customer data:', error);
                     clearCustomerFields();
                     document.getElementById('existingCustomerFields').style.display = 'none';
                     //  notFoundMsg.style.display = 'block';
                 });
         }, 500);
     }

     function clearCustomerFields() {
         document.getElementById('existing_name').value = '';
         document.getElementById('enquiryType').value = '';
         document.getElementById('existing_email').value = '';
         document.getElementById('existing_mobile_no').value = '';
         document.getElementById('existing_contact').value = '';
         document.getElementById('existing_alternate_contact_no').value = '';
     }
 </script>


 <script>
     document.addEventListener("DOMContentLoaded", async function() {
         let currentEnqId = null;

         const jwtToken = await fetchJwtToken();
         if (!jwtToken) return;

         $(".remark-button").click(function() {
             let enqId = $(this).data("id");
             currentEnqId = enqId;

             $("#enqId").text(enqId);

             // Optional: highlight the clicked icon
             //  $(".remark-button i").removeClass("text-success").addClass("text-primary");
             //  $(this).find("i").removeClass("text-primary").addClass("text-success");

             let modal = new bootstrap.Modal(document.getElementById("remarksModal"));
             modal.show();

             loadRemarks(enqId);
         });

         async function loadRemarks(enqId) {
             try {
                 const response = await fetch(`${API_BASE_URL}/getRemarks/${enqId}`, {
                     headers: {
                         'Authorization': 'Bearer ' + jwtToken,
                         'Accept': 'application/json',
                         'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                     }
                 });
                 const data = await response.json();
                 console.log(data)
                 const tableBody = document.getElementById('remarksTableBody');
                 tableBody.innerHTML = '';

                 if (Array.isArray(data) && data.length > 0) {
                     let displayEnqId = data[0].get_enquire_id?.enquiry_id ?
                         `${data[0].get_enquire_id.enquiry_id} ` :
                         data[0].enquiry_id;

                     $("#enqId").text(displayEnqId);
                 }

                 data.forEach(remark => {
                     tableBody.innerHTML += `
                        <tr>
                            <td>${new Date(remark.created_at).toLocaleString()}</td>
                            <td>${remark.get_user_name.name ?? ''}</td>
                            <td>${remark.remarks}</td>
                        </tr>`;
                 });
             } catch (error) {
                 console.error('Error loading remarks:', error);
             }
         }

         document.getElementById('remarksForm').addEventListener('submit', async function(e) {
             e.preventDefault();
             const form = e.target;
             const formData = new FormData(form);

             try {
                 const response = await fetch(`${API_BASE_URL}/addEnqRemarks/${currentEnqId}`, {
                     method: 'POST',
                     body: formData,
                     headers: {
                         'Authorization': 'Bearer ' + jwtToken,
                         'Accept': 'application/json',
                         'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                     }
                 });

                 const result = await response.json();

                 if (response.ok) {
                     form.reset();
                     showAlert('success', result.message);
                     loadRemarks(currentEnqId);
                 } else if (response.status === 422) {
                     let errorHtml = '<ul class="mb-0 ps-3 small">';
                     for (let field in result.errors) {
                         result.errors[field].forEach(msg => {
                             errorHtml += `<li>${msg}</li>`;
                         });
                     }
                     errorHtml += '</ul>';
                     showAlert('warning', `<strong class="d-block">Validation errors:</strong>${errorHtml}`);
                 } else {
                     showAlert('error', result.message);
                 }
             } catch (error) {
                 showAlert('error', 'An error occurred while submitting the form.');
             }
         });
     });
 </script>






 <script>
     window.addEventListener('DOMContentLoaded', function() {
         const gstInput = document.querySelector('input[name="gst_no[]"]');
         const gstCheckbox = document.getElementById('gstCheckbox');
         const gstField = document.getElementById('gstField');

         if (gstInput && gstInput.value.trim() !== '') {
             gstCheckbox.checked = true;
             gstField.style.display = 'block';
         }

         gstCheckbox.addEventListener('change', function() {
             if (this.checked) {
                 const confirmGST = confirm("Do you want to register with GST?");
                 if (confirmGST) {
                     gstField.style.display = 'block';
                 } else {
                     this.checked = false;
                     gstField.style.display = 'none';
                     gstInput.value = '';
                 }
             } else {
                 gstField.style.display = 'none';
                 gstInput.value = '';
             }
         });
     });
 </script>



 <script>
     window.currentEditId = null;

     function handleSessionExpiry() {
         localStorage.clear();
         sessionStorage.clear();
         window.location.href = window.loginUrl;
     }

     // Reusable JWT fetcher
     async function fetchJwtToken() {
         try {
             const tokenRes = await fetch('/get-token', {
                 method: 'GET',
                 headers: {
                     'Accept': 'application/json',
                 }
             });

             if (tokenRes.status === 403) {
                 // No access → go back
                 window.history.back();
                 return null;
             }
             const tokenJson = await tokenRes.json();

             if (tokenJson.token) {
                 return tokenJson.token;
             } else {
                 throw new Error("Token not found");
             }
         } catch (err) {
             // handleSessionExpiry();
             console.error('Token fetch failed:', err);
             return null;
         }
     }



     (async function() {
         // Fetch JWT Token
         const token = await fetchJwtToken();
         if (!token) return;

         // Check API_BASE_URL defined
         if (typeof API_BASE_URL === 'undefined') {
             console.error("API_BASE_URL is not defined.");
             return;
         }


         window.globalJwtToken = token;

         // Load Data
         window.loadData = function(config) {
             const loader = document.getElementById("tableLoader");
             const tbody = document.getElementById(config.tableBodyId);

             // Show loader

             tbody.innerHTML = `
    <tr id="tableLoader">
        <td colspan="${config.colspan || 4}" class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </td>
    </tr>
`;

             let apiUrl = config.api;
             if (config.isAdmin && !apiUrl.includes('admin=true')) {
                 apiUrl += (apiUrl.includes('?') ? '&' : '?') + 'admin=true';
             }

             fetch(apiUrl, {
                     headers: {
                         'Authorization': 'Bearer ' + globalJwtToken,
                         'Accept': 'application/json',
                         'X-Company-Id': sessionStorage.getItem("company_id") || ""
                     }
                 })
                 .then(async response => {
                     const data = await response.json();

                     if (data.error === 'Token not provided' || data.message === 'Unauthenticated.') {
                         handleSessionExpiry();
                         return;
                     }

                     // ✅  remove loader
                     const loaderRow = document.getElementById("tableLoader");
                     if (loaderRow) loaderRow.remove();


                     const tbody = document.getElementById(config.tableBodyId);
                     tbody.innerHTML = '';

                     data.forEach((item, index) => {
                         const uniqueId = `action-${item.id}`;
                         const row = document.createElement('tr');

                         const actionMenu = `
    <td class="text-center align-middle">
        <div class="d-flex justify-content-center align-items-center">
            <a href="#" class="table-edit-option me-2" data-id="${item.id}" title="Edit">
                <i class="fa fa-edit text-warning"></i>
            </a>
        </div>
    </td>`;

                         let dynamicFields = `<td>${index + 1}</td>`;
                         config.fields.forEach(field => {
                             if (field === 'status') {
                                 dynamicFields += `<td>${item.status == 1 ? 'Active' : 'Inactive'}</td>`;
                             } else {
                                 dynamicFields += `<td>${item[field] || ''}</td>`;
                             }
                         });

                         row.innerHTML = actionMenu + dynamicFields;
                         tbody.appendChild(row);
                     });
                 })
                 .catch(error => {
                     const loaderRow = document.getElementById("tableLoader");
                     if (loaderRow) loaderRow.remove();
                     console.error('Error fetching data from ' + config.api, error);
                     tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger">Failed to load data.</td>
            </tr>
        `;
                 });
         }

         // Form Submit Handler
         window.handleFormSubmit = function({
             formId,
             apiEndpoint,
             reloadCallback = null
         }) {
             const form = document.getElementById(formId);
             if (!form) {
                 console.warn(`Form with ID '${formId}' not found.`);
                 return;
             }

             form.addEventListener('submit', async function(event) {
                 event.preventDefault();
                 const formData = new FormData(form);
                 let url = `${API_BASE_URL}/${apiEndpoint}`;
                 let method = 'POST';
                 const isUpdate = !!window.currentEditId;
                 if (window.currentEditId) {
                     url += `/${window.currentEditId}`;
                     formData.append('_method', 'PUT');
                 }

                 // 🟡 Show SweetAlert confirmation
                 const confirm = await Swal.fire({
                     title: isUpdate ? 'Confirm Update' : 'Confirm Save',
                     text: isUpdate ? 'Are you sure you want to update this record?' : 'Are you sure you want to save this record?',
                     icon: 'question',
                     showCancelButton: true,
                     confirmButtonText: isUpdate ? 'Yes, Update' : 'Yes, Save',
                     cancelButtonText: 'Cancel'
                 });

                 if (!confirm.isConfirmed) return;

                 fetch(url, {
                         method: method,
                         body: formData,
                         headers: {
                             'Authorization': 'Bearer ' + globalJwtToken,
                             'Accept': 'application/json',
                             'X-Company-Id': sessionStorage.getItem("company_id") ?? ""

                         }
                     })
                     .then(async response => {
                         const data = await response.json();

                         if (data.error === 'Token not provided' || data.message === 'Unauthenticated.') {
                             handleSessionExpiry();
                             return;
                         }

                         if (response.ok) {
                             showAlert('success', data.message);
                             form.reset();
                             window.currentEditId = null;
                             document.getElementById('submitBtn').textContent = 'Save';

                             if (typeof reloadCallback === 'function') reloadCallback();
                         } else if (response.status === 422) {
                             let errorHtml = '<ul class="mb-0 ps-3 small">';
                             for (let field in data.errors) {
                                 data.errors[field].forEach(error => {
                                     errorHtml += `<li>${error}</li>`;
                                 });
                             }
                             errorHtml += '</ul>';
                             showAlert('warning', `<strong class="d-block">Validation errors:</strong>${errorHtml}`);
                         } else {
                             showAlert('error', data.message);
                         }
                     })
                     .catch(error => {
                         console.error("Fetch error:", error);
                         showAlert('error', 'An error occurred while submitting the form.');
                     });
             });
         };

         // Setup Module Handler
         window.setupModuleHandler = function({
             tableBodyId,
             formFields,
             apiEndpoint,
             reloadFunction,
             isAdmin = false
         }) {
             if (typeof reloadFunction === 'function') reloadFunction();

             const tableBody = document.getElementById(tableBodyId);
             if (!tableBody) return;

             tableBody.addEventListener('click', async function(event) {
                 const target = event.target;

                 // Toggle action menu
                 //  if (target.classList.contains('action-btn')) {
                 //      event.stopPropagation();
                 //      const menuId = target.getAttribute('data-menu-id');
                 //      const menu = document.getElementById(menuId);

                 //      document.querySelectorAll('.actionMenu').forEach(m => {
                 //          if (m !== menu) m.style.display = 'none';
                 //      });

                 //      menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
                 //  }

                 // View
                 //  if (target.closest('.view-option')) {
                 //      event.preventDefault();
                 //      const id = target.closest('.view-option').getAttribute('data-id');
                 //      alert(`View action triggered for ID: ${id}`);
                 //  }

                 // Edit
                 if (target.closest('.table-edit-option')) {
                     event.preventDefault();
                     const id = target.closest('.table-edit-option').getAttribute('data-id');
                     window.currentEditId = id;


                     let url = `${API_BASE_URL}/${apiEndpoint}/${id}`;
                     if (isAdmin) url += '?admin=true';

                     const confirm = await Swal.fire({
                         title: 'Edit Confirmation',
                         text: `Do you want to edit this record (ID: ${id})?`,
                         icon: 'question',
                         showCancelButton: true,
                         confirmButtonText: 'Yes, Edit',
                         cancelButtonText: 'Cancel'
                     });

                     if (!confirm.isConfirmed) return;

                     fetch(url, {
                             headers: {
                                 'Authorization': 'Bearer ' + globalJwtToken,
                                 'Accept': 'application/json',
                                 'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                             }
                         })
                         .then(async response => {
                             const data = await response.json();
                             if (data.error || data.message === 'Unauthenticated.') {
                                 handleSessionExpiry();
                                 return;
                             }

                             formFields.forEach(field => {
                                 const input = document.getElementById(field);
                                 if (input) input.value = data[field] ?? '';
                             });

                             document.getElementById('submitBtn').textContent = 'Update';
                         })
                         .catch(error => {
                             showAlert('error', 'Error fetching item.');
                         });
                 }

                 // Delete
                 if (target.closest('.delete-option')) {
                     event.preventDefault();
                     const id = target.closest('.delete-option').getAttribute('data-id');
                     if (confirm('Are you sure you want to delete this item?')) {
                         target.closest('tr').remove();
                         alert('Item deleted successfully');
                     }
                 }
             });

             // Close menus when clicking outside
             window.addEventListener('click', () => {
                 document.querySelectorAll('.actionMenu').forEach(menu => {
                     menu.style.display = 'none';
                 });
             });
         };
     })();
 </script>


 <script>
     document.addEventListener('input', function(e) {
         if (e.target.classList.contains('validate-numeric')) {
             e.target.value = e.target.value.replace(/[^0-9.]/g, '');
         }
     });
 </script>


 <script>
     async function fetchJwtToken() {
         try {
             const tokenRes = await fetch('/get-token');
             const tokenJson = await tokenRes.json();

             if (tokenJson.token) {
                 return tokenJson.token;
             } else {
                 throw new Error("Token not found");
             }
         } catch (err) {
             handleSessionExpiry();
             return null;
         }
     }
 </script>

 <script>
     const existingSkills = @json(explode(',', $crew['crew_skills'] ?? ''));
 </script>



 <script>
     document.getElementById('addAddressBtn').addEventListener('click', function() {
         const wrapper = document.getElementById('billing-wrapper');
         const addressBlocks = wrapper.getElementsByClassName('business-address-group');

         if (addressBlocks.length === 0) {
             alert("No business address block found to clone.");
             return;
         }

         const lastBlock = addressBlocks[addressBlocks.length - 1];
         const newBlock = lastBlock.cloneNode(true); // Deep clone


         // Clear inputs
         newBlock.querySelectorAll('input, select, textarea').forEach(input => {

             input.removeAttribute('id');
             input.value = '';
             if (input.type === 'checkbox') {
                 input.checked = false;
             } else {
                 input.value = '';
             }
         });

         // Update title
         const newIndex = addressBlocks.length + 1;
         const title = newBlock.querySelector('.business-address-title');
         if (title) title.textContent = `Business Address ${newIndex}`;

         // Hide GST
         const gstField = newBlock.querySelector('#gstField');
         if (gstField) gstField.style.display = 'none';

         wrapper.appendChild(newBlock);
     });

     // New remove button event
     document.getElementById('removeAddressBtn').addEventListener('click', function() {
         const addressBlocks = document.querySelectorAll('.business-address-group');
         if (addressBlocks.length > 1) {
             addressBlocks[addressBlocks.length - 1].remove();

             // Update titles after removal
             document.querySelectorAll('.business-address-group').forEach((block, index) => {
                 const title = block.querySelector('.business-address-title');
                 if (title) title.textContent = `Business Address ${index + 1}`;
             });
         } else {
             alert("At least one business address must be present.");
         }
     });

     // Existing GST toggle handler
     document.addEventListener('change', function(e) {
         if (e.target && e.target.matches('#gstCheckbox')) {
             const gstField = e.target.closest('.business-address-group').querySelector('#gstField');
             if (e.target.checked) {
                 const confirmGST = confirm("Do you want to register with GST?");
                 gstField.style.display = confirmGST ? 'block' : 'none';
                 if (!confirmGST) e.target.checked = false;
             } else {
                 gstField.style.display = 'none';
             }
         }
     });
 </script>
 <script>
     document.querySelectorAll('input[type="file"]').forEach(function(input) {
         input.addEventListener('change', function() {
             const container = this.closest('.mb-3');
             const preview = container ? container.querySelector('img') : null;
             const file = this.files[0];

             if (file && preview) {
                 const reader = new FileReader();
                 reader.onload = function(e) {
                     preview.src = e.target.result;
                     preview.style.display = 'block';
                 };
                 reader.readAsDataURL(file);
             }
         });
     });
 </script>

 <script>
     function togglePassword() {
         const passwordInput = document.getElementById("crew_password");
         const toggleIcon = document.querySelector(".toggle-password");

         if (passwordInput.type === "password") {
             passwordInput.type = "text";
             toggleIcon.classList.remove("bi-eye-slash");
             toggleIcon.classList.add("bi-eye");
         } else {
             passwordInput.type = "password";
             toggleIcon.classList.remove("bi-eye");
             toggleIcon.classList.add("bi-eye-slash");
         }
     }
 </script>


 <!-- <script>
     $(document).ready(function() {
         (async function() {
             let jwtToken = await fetchJwtToken();
             if (!jwtToken) {
                 console.error("Token not available.");
                 return;
             }

             let serviceMap = {};
             let currentDate = "";

             // Track date changes
             // Track date changes and re-check all assigned crew
             $("#ceremony_start_date").on('change', function() {
                 currentDate = $(this).val();
                 console.log("Date changed to:", currentDate);

                 $(".crew-autocomplete").each(function() {
                     const checkFn = $(this).data("checkAvailabilityFn");
                     if (typeof checkFn === "function") {
                         checkFn(); // 🔁 Re-check availability based on new date
                     }
                 });
             });



             $(".service-checkbox").each(function() {
                 serviceMap[$(this).val()] = $(this).data("name");
             });

             $(".service-checkbox").change(function() {
                 const serviceId = $(this).val();
                 const serviceName = serviceMap[serviceId];

                 if ($(this).is(":checked")) {
                     const html = generateServiceBlock(serviceId, serviceName, qty);
                     $("#dynamicServiceBlocks").append(html);
                 } else {
                     $(`#service_block_${serviceId}`).remove();
                 }
             });


             $(document).on("change", ".crew-count-select", function() {
                 const serviceId = $(this).data("service-id");
                 const container = $(`#crewInputs_${serviceId}`);
                 container.empty();
             });

             $(document).on("click", ".addBtn", function() {
                 const serviceId = $(this).data("service-id");
                 const crewCount = parseInt($(`.crew-count-select[data-service-id="${serviceId}"]`).val());
                 const container = $(`#crewInputs_${serviceId}`);

                 container.empty();

                 if (crewCount > 0) {
                     for (let i = 1; i <= crewCount; i++) {
                         container.append(generateCrewInputs(serviceId, i));
                     }

                     initializeAutocomplete(container, serviceId, jwtToken);
                 }
             });

             function initializeAutocomplete(container, serviceId, token) {
                 container.find('.crew-autocomplete').each(function() {
                     const $input = $(this);
                     const index = $input.data("index");

                     function checkCrewAvailability(crewName) {
                         const selectedDate = $("#ceremony_start_date").val();
                         if (!selectedDate || !crewName) return;

                         const crew = window.crewsData.find(c => c.crew_name === crewName);
                         if (!crew) return;
                         // ✅ Console log before API call
                         console.log("Checking availability with data:", {
                             crew_id: crew.id,
                             crew_name: crewName,
                             date: selectedDate,
                             service_id: serviceId
                         });

                         $.ajax({
                             url: API_BASE_URL + "/event-ceremonyData/check-crew-availability",
                             headers: {
                                 'Authorization': 'Bearer ' + token,
                                 'Accept': 'application/json'
                             },
                             type: "POST",
                             data: {
                                 crew_id: crew.id,
                                 date: selectedDate,
                                 service_id: serviceId
                             },
                             success: function(response) {
                                 const hiddenInput = $(`.crew-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`);
                                 const errorDiv = $(`.crew-error-message[data-service-id="${serviceId}"][data-index="${index}"]`);

                                 if (response.available) {
                                     hiddenInput.val(crew.id);
                                     $input.removeClass("is-invalid").addClass("input-warning");
                                     errorDiv.removeClass("text-warning").text("");
                                 } else {
                                     hiddenInput.val(crew.id); // ✅ Still set crew.id even if not available
                                     $input.removeClass("is-invalid").addClass("input-warning");
                                     // ✅ Check if actual valid ceremony data is present
                                     if (response.ceremony_name !== 'N/A' && response.ceremony_no !== 'N/A') {
                                         errorDiv.addClass("text-warning")
                                             .removeClass("text-danger")
                                             .text(`This crew is already assigned to  (Ceremony No: ${response.ceremony_no}).`);
                                     } else {
                                         // 🧼 Clean message if not actually assigned
                                         errorDiv.removeClass("text-warning text-danger").text('');
                                     }

                                 }
                             },
                             error: function(xhr, status, error) {
                                 console.error("API Error:", error);
                             }
                         });
                     }



                     $input.autocomplete({
                         source: window.crewsData.map(crew => ({
                             label: crew.crew_name,
                             value: crew.crew_name,
                             id: crew.id
                         })),
                         minLength: 1,
                         select: function(event, ui) {
                             const crewId = ui.item.id;
                             const crewName = ui.item.value;
                             const selectedDate = getSelectedDate();
                             $(`.crew-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`).val(crewId);
                             if (!selectedDate) {
                                 $input.val(crewName);
                                 return;
                             }

                             checkCrewAvailability(crewName);
                         }
                     });

                     // Also check on manual typing + blur
                     $input.on("blur", function() {
                         const crewName = $(this).val();
                         const crew = window.crewsData.find(c => c.crew_name === crewName);

                         const hiddenInput = $(`.crew-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`);
                         if (crew) {
                             hiddenInput.val(crew.id);
                         } else {
                             hiddenInput.val('');
                         }
                     });
                     // ✅ Store reference for later use during date change
                     $input.data("checkAvailabilityFn", () => checkCrewAvailability($input.val()));
                 });


                 // ✅ Camera autocomplete logic (restored)
                 container.find('.camera-autocomplete').each(function() {
                     const $input = $(this);
                     const index = $input.data("index");

                     $input.autocomplete({
                         source: window.cameraTypesData.map(camera => ({
                             label: camera.name,
                             value: camera.name,
                             id: camera.id
                         })),
                         minLength: 1,
                         select: function(event, ui) {
                             const hiddenInput = $(`.camera-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`);
                             hiddenInput.val(ui.item.id);
                         }
                     });

                     $input.on("blur", function() {
                         const cameraName = $(this).val();
                         const camera = window.cameraTypesData.find(c => c.name === cameraName);
                         const hiddenInput = $(`.camera-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`);
                         if (camera) {
                             hiddenInput.val(camera.id);
                         } else {
                             hiddenInput.val('');
                         }
                     });
                 });
             }


             function generateServiceBlock(serviceId, serviceName, qty = 0) {
                 return `
                    <div class="col-md-4 mb-3" id="service_block_${serviceId}">
                        <div class="p-3 border rounded shadow-sm h-100">
                            <h6>${serviceName}</h6>
                            <label>No. of Crew</label>
                            <div class="d-flex gap-2 mb-2">
                                 <select class="form-select crew-count-select small-select" name="qty[${serviceId}]" data-service-id="${serviceId}">
                        ${[0, 1, 2, 3, 4].map(i => `<option value="${i}" ${i == qty ? 'selected' : ''}>${i}</option>`).join("")}
                    </select>
                                <button type="button" class="btn btn-primary btn-sm addBtn" data-service-id="${serviceId}">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                            <input type="hidden" name="booking_for_name[${serviceId}]" value="${serviceName}">
                            <div id="crewInputs_${serviceId}"></div>
                        </div>
                    </div>
                    `;
             }

             function generateCrewInputs(serviceId, index) {
                 return `
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label>Crew ${index}</label>
                            <input type="text" class="form-control crew-autocomplete" placeholder="Search Crew by Name" data-service-id="${serviceId}" data-index="${index}">
                            <input type="hidden" name="crew_id[${serviceId}][]" class="crew-id-hidden" data-service-id="${serviceId}" data-index="${index}">
                            <div class="text-danger small crew-error-message" data-service-id="${serviceId}" data-index="${index}"></div>
                        </div>
                        <div class="col-md-6">
                            <label>Camera ${index}</label>
                            <input type="text" class="form-control camera-autocomplete" placeholder="Search Camera by Name" data-service-id="${serviceId}" data-index="${index}">
                            <input type="hidden" name="camera[${serviceId}][]" class="camera-id-hidden" data-service-id="${serviceId}" data-index="${index}">
                        </div>
                    </div>
                    `;
             }

             function getSelectedDate() {
                 return $("#ceremony_start_date").val();
             }

             // Handle edit case (optional)


             if (window.oldServices && window.oldServices.length > 0 || window.qtyMap) {
                 const groupedOldServices = {};

                 window.oldServices.forEach(service => {
                     const serviceId = service.booking_for_name;

                     if (!groupedOldServices[serviceId]) {
                         groupedOldServices[serviceId] = {
                             serviceName: service.booking_for_name,
                             entries: []
                         };
                     }

                     groupedOldServices[serviceId].entries.push(service);
                 });


                 for (const [serviceId, data] of Object.entries(groupedOldServices)) {
                     const serviceName = data.serviceName;
                     const entries = data.entries;

                     $(`#service_${serviceId}`).prop("checked", true);

                     const qty = window.qtyMap?.[serviceId] ?? entries.length;
                     const html = generateServiceBlock(serviceId, serviceName, qty);
                     $("#dynamicServiceBlocks").append(html);

                     const crewContainer = $(`#crewInputs_${serviceId}`);
                     const crewCount = entries.length;
                     $(`.crew-count-select[data-service-id="${serviceId}"]`).val(qty);
                     crewContainer.empty();

                     entries.forEach((entry, i) => {
                         const index = i + 1;
                         crewContainer.append(generateCrewInputs(serviceId, index));
                     });
                    

                     // Fill crew and camera inputs
                     entries.forEach((entry, i) => {
                         const index = i + 1;
                         const crewInput = crewContainer.find(`.crew-autocomplete[data-index="${index}"]`);
                         const crewHidden = crewContainer.find(`.crew-id-hidden[data-index="${index}"]`);
                         const cameraInput = crewContainer.find(`.camera-autocomplete[data-index="${index}"]`);
                         const cameraHidden = crewContainer.find(`.camera-id-hidden[data-index="${index}"]`);

                         crewInput.val(entry.crew?.crew_name || '');
                         crewHidden.val(entry.crew_id || '');
                         cameraInput.val(entry.camera_type?.name || '');
                         cameraHidden.val(entry.camera || '');
                     });

                     initializeAutocomplete(crewContainer, serviceId, jwtToken);
                 }
             }

         })();
     });
 </script> -->


 <script>
     $(document).ready(function() {
         (async function() {
             let jwtToken = await fetchJwtToken();
             if (!jwtToken) {
                 console.error("Token not available.");
                 return;
             }

             let serviceMap = {};
             let currentDate = "";

             // Track date changes and re-check all assigned crew
             $("#ceremony_start_date").on('change', function() {
                 currentDate = $(this).val();
                 console.log("Date changed to:", currentDate);

                 $(".crew-autocomplete").each(function() {
                     const checkFn = $(this).data("checkAvailabilityFn");
                     if (typeof checkFn === "function") {
                         checkFn();
                     }
                 });
             });

             // Map serviceId to serviceName
             $(".service-checkbox").each(function() {
                 serviceMap[$(this).val()] = $(this).data("name");
             });

             // Handle checkbox toggle
             $(".service-checkbox").change(function() {
                 const serviceId = $(this).val();
                 const serviceName = serviceMap[serviceId];

                 if ($(this).is(":checked")) {
                     const qty = 0; // default when manually checked
                     const html = generateServiceBlock(serviceId, serviceName, qty);
                     $("#dynamicServiceBlocks").append(html);
                 } else {
                     $(`#service_block_${serviceId}`).remove();
                 }
             });

             // Crew count select change (clear container)
             $(document).on("change", ".crew-count-select", function() {
                 const serviceId = $(this).data("service-id");
                 const container = $(`#crewInputs_${serviceId}`);
                 const newCount = parseInt($(this).val());
                 const currentCount = container.find(".row.mb-2").length;

                  if (newCount > currentCount) {
                    for (let i = currentCount + 1; i <= newCount; i++) {
                        container.append(generateCrewInputs(serviceId, i));
                    }
                    initializeAutocomplete(container, serviceId, jwtToken);
                } else if (newCount < currentCount) {
                    container.find(".row.mb-2:gt(" + (newCount - 1) + ")").remove();
                }
    
             });

             // Add crew inputs
             $(document).on("click", ".addBtn", function() {
                 const serviceId = $(this).data("service-id");
                 const crewCount = parseInt($(`.crew-count-select[data-service-id="${serviceId}"]`).val());
                 const container = $(`#crewInputs_${serviceId}`);
                  const currentCount = container.find(".row.mb-2").length;

                    if (crewCount > currentCount) {
                            for (let i = currentCount + 1; i <= crewCount; i++) {
                                container.append(generateCrewInputs(serviceId, i));
                            }
                            initializeAutocomplete(container, serviceId, jwtToken);
                        }
             });

             // Initialize autocomplete logic
             function initializeAutocomplete(container, serviceId, token) {
                 container.find('.crew-autocomplete').each(function() {
                     const $input = $(this);
                     const index = $input.data("index");

                     function checkCrewAvailability(crewName) {
                         const selectedDate = $("#ceremony_start_date").val();
                         if (!selectedDate || !crewName) return;

                         const crew = window.crewsData.find(c => c.crew_name === crewName);
                         if (!crew) return;

                         $.ajax({
                             url: API_BASE_URL + "/event-ceremonyData/check-crew-availability",
                             headers: {
                                 'Authorization': 'Bearer ' + token,
                                 'Accept': 'application/json',
                                 'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                             },
                             type: "POST",
                             data: {
                                 crew_id: crew.id,
                                 date: selectedDate,
                                 service_id: serviceId
                             },
                             success: function(response) {
                                 const hiddenInput = $(`.crew-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`);
                                 const errorDiv = $(`.crew-error-message[data-service-id="${serviceId}"][data-index="${index}"]`);

                                 hiddenInput.val(crew.id);

                                 if (response.available) {
                                     // Crew is available: clear error
                                     $input.removeClass("is-invalid").addClass("is-valid");
                                     errorDiv.removeClass("text-danger").text("");
                                 } else {
                                     // Crew is already assigned: show error in red text
                                     $input.removeClass("is-valid").addClass("is-invalid");

                                     if (response.ceremony_name && response.ceremony_no) {
                                         errorDiv.addClass("text-danger").text(
                                             `This crew is already assigned to (Ceremony No: ${response.ceremony_no}).`
                                         );
                                     } else {
                                         errorDiv.addClass("text-danger").text("This crew is already assigned to another ceremony.");
                                     }
                                 }
                             },
                             error: function(xhr, status, error) {
                                 console.error("API Error:", error);
                             }
                         });
                     }


                     $input.autocomplete({
                         source: window.crewsData.map(crew => ({
                             label: crew.crew_name,
                             value: crew.crew_name,
                             id: crew.id
                         })),
                         minLength: 1,
                         select: function(event, ui) {
                             const crewId = ui.item.id;
                             const crewName = ui.item.value;
                             const selectedDate = getSelectedDate();
                             $(`.crew-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`).val(crewId);
                             if (!selectedDate) {
                                 $input.val(crewName);
                                 return;
                             }
                             checkCrewAvailability(crewName);
                         }
                     });

                     $input.on("blur", function() {
                         const crewName = $(this).val();
                         const crew = window.crewsData.find(c => c.crew_name === crewName);
                         const hiddenInput = $(`.crew-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`);
                         hiddenInput.val(crew ? crew.id : '');
                     });

                     $input.data("checkAvailabilityFn", () => checkCrewAvailability($input.val()));
                 });

                 container.find('.camera-autocomplete').each(function() {
                     const $input = $(this);
                     const index = $input.data("index");

                     $input.autocomplete({
                         source: window.cameraTypesData.map(camera => ({
                             label: camera.name,
                             value: camera.name,
                             id: camera.id
                         })),
                         minLength: 1,
                         select: function(event, ui) {
                             const hiddenInput = $(`.camera-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`);
                             hiddenInput.val(ui.item.id);
                         }
                     });

                     $input.on("blur", function() {
                         const cameraName = $(this).val();
                         const camera = window.cameraTypesData.find(c => c.name === cameraName);
                         const hiddenInput = $(`.camera-id-hidden[data-service-id="${serviceId}"][data-index="${index}"]`);
                         hiddenInput.val(camera ? camera.id : '');
                     });
                 });
             }

             function generateServiceBlock(serviceId, serviceName, qty) {
                 return `
                    <div class="col-md-4 mb-3" id="service_block_${serviceId}">
                        <div class="p-3 border rounded shadow-sm h-100">
                            <h6>${serviceName}</h6>
                            <label>No. of Crew</label>
                            <div class="d-flex gap-2 mb-2">
                                <select class="form-select crew-count-select small-select" name="qty[${serviceId}]" data-service-id="${serviceId}">
                                    ${[0, 1, 2, 3, 4].map(i => `<option value="${i}" ${i == qty ? 'selected' : ''}>${i}</option>`).join("")}
                                </select>
                                <button type="button" class="btn btn-primary btn-sm addBtn" data-service-id="${serviceId}">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                            <input type="hidden" name="booking_for_name[${serviceId}]" value="${serviceName}">
                            <div id="crewInputs_${serviceId}"></div>
                        </div>
                    </div>
                `;
             }

             function generateCrewInputs(serviceId, index) {
                 return `
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label>Crew ${index}</label>
                            <input type="text" class="form-control crew-autocomplete" placeholder="Search Crew by Name" data-service-id="${serviceId}" data-index="${index}">
                            <input type="hidden" name="crew_id[${serviceId}][]" class="crew-id-hidden" data-service-id="${serviceId}" data-index="${index}">
                            <div class="text-danger small crew-error-message" data-service-id="${serviceId}" data-index="${index}"></div>
                        </div>
                        <div class="col-md-6">
                            <label>Camera ${index}</label>
                            <input type="text" class="form-control camera-autocomplete" placeholder="Search Camera by Name" data-service-id="${serviceId}" data-index="${index}">
                            <input type="hidden" name="camera[${serviceId}][]" class="camera-id-hidden" data-service-id="${serviceId}" data-index="${index}">
                        </div>
                    </div>
                `;
             }

             function getSelectedDate() {
                 return $("#ceremony_start_date").val();
             }

             const groupedServices = {};

             // Step 1: Loop through qtyMap to build all services to display
             Object.entries(window.qtyMap || {}).forEach(([serviceId, qty]) => {
                 qty = parseInt(qty);
                 if (qty <= 0) return;

                 const serviceName = serviceMap[serviceId] || `Service ${serviceId}`;
                 const matchingEntries = (window.oldServices || []).filter(entry => {
                     return entry.booking_for_name === serviceName;
                 });


                 groupedServices[serviceId] = {
                     serviceName,
                     qty,
                     entries: matchingEntries
                 };
             });

             // Step 2: Render all service blocks
             for (const [serviceId, data] of Object.entries(groupedServices)) {
                 const {
                     serviceName,
                     qty,
                     entries
                 } = data;

                 // Mark checkbox checked
                 $(`#service_${serviceId}`).prop("checked", true);

                 // Render service block
                 const html = generateServiceBlock(serviceId, serviceName, qty);
                 $("#dynamicServiceBlocks").append(html);

                 // Fill crew/camera blocks
                 const crewContainer = $(`#crewInputs_${serviceId}`);
                 $(`.crew-count-select[data-service-id="${serviceId}"]`).val(qty);
                 crewContainer.empty();

                 for (let i = 1; i <= qty; i++) {
                     crewContainer.append(generateCrewInputs(serviceId, i));
                 }

                 // Step 3: Prefill crew/camera values from oldServices
                 entries.forEach((entry, i) => {
                     if (i >= qty) return;

                     const index = i + 1;

                     const crewInput = crewContainer.find(`.crew-autocomplete[data-index="${index}"]`);
                     const crewHidden = crewContainer.find(`.crew-id-hidden[data-index="${index}"]`);
                     const cameraInput = crewContainer.find(`.camera-autocomplete[data-index="${index}"]`);
                     const cameraHidden = crewContainer.find(`.camera-id-hidden[data-index="${index}"]`);

                     crewInput.val(entry.crew?.crew_name || '');
                     crewHidden.val(entry.crew_id || '');
                     cameraInput.val(entry.camera_type?.name || '');
                     cameraHidden.val(entry.camera || '');
                 });

                 // Re-init autocomplete
                 initializeAutocomplete(crewContainer, serviceId, jwtToken);
             }
         })();
     });
 </script>



 <script>
     document.addEventListener('DOMContentLoaded', function() {
         // Export buttons
         document.getElementById('exportExcel').addEventListener('click', function(e) {
             e.preventDefault();
             exportToExcel();
         });

         document.getElementById('exportCSV').addEventListener('click', function(e) {
             e.preventDefault();
             exportToCSV();
         });

         document.getElementById('exportPDF').addEventListener('click', function(e) {
             e.preventDefault();
             exportToPDF();
         });

         // Get visible column indexes
         function getVisibleColumnIndexes() {
             const headerCells = document.querySelectorAll('.fixed-header-table thead tr#headerRow th');
             return Array.from(headerCells)
                 .map((th, index) => th.classList.contains('hidden') ? null : index)
                 .filter(index => index !== null);
         }

         function exportToExcel() {
             const table = document.querySelector('.fixed-header-table');
             const tempTable = table.cloneNode(true);
             const visibleIndexes = getVisibleColumnIndexes();

             // Remove hidden columns
             Array.from(tempTable.rows).forEach(row => {
                 Array.from(row.cells).forEach((cell, i) => {
                     if (!visibleIndexes.includes(i)) {
                         cell.remove();
                     }
                 });
             });

             // Remove hidden rows
             Array.from(tempTable.querySelectorAll('tbody tr')).forEach(tr => {
                 const origRow = table.querySelector(`tbody tr:nth-child(${[...tr.parentNode.children].indexOf(tr) + 1})`);
                 if (origRow && origRow.style.display === 'none') {
                     tr.remove();
                 }
             });

             const workbook = XLSX.utils.table_to_book(tempTable);
             XLSX.writeFile(workbook, 'Enquiry_Report.xlsx');
         }

         function exportToCSV() {
             const table = document.querySelector('.fixed-header-table');
             const visibleIndexes = getVisibleColumnIndexes();
             const csv = [];

             // Headers
             const headers = [];
             table.querySelectorAll('thead tr#headerRow th').forEach((th, i) => {
                 if (visibleIndexes.includes(i)) {
                     headers.push(th.innerText.trim());
                 }
             });
             csv.push(headers.join(','));

             // Rows
             table.querySelectorAll('tbody tr').forEach(tr => {
                 if (tr.style.display === 'none') return;

                 const row = [];
                 tr.querySelectorAll('td').forEach((td, i) => {
                     if (visibleIndexes.includes(i)) {
                         const clean = td.innerText.trim().replace(/,/g, '');
                         row.push(clean);
                     }
                 });
                 csv.push(row.join(','));
             });

             const blob = new Blob([csv.join('\n')], {
                 type: 'text/csv;charset=utf-8;'
             });
             const link = document.createElement('a');
             link.setAttribute('href', URL.createObjectURL(blob));
             link.setAttribute('download', 'Enquiry_Report.csv');
             document.body.appendChild(link);
             link.click();
             document.body.removeChild(link);
         }

         function exportToPDF() {
             const {
                 jsPDF
             } = window.jspdf;
             const doc = new jsPDF();
             const table = document.querySelector('.fixed-header-table');
             const visibleIndexes = getVisibleColumnIndexes();

             const headers = [];
             const rows = [];

             // Headers
             table.querySelectorAll('thead tr#headerRow th').forEach((th, i) => {
                 if (visibleIndexes.includes(i)) {
                     headers.push(th.innerText.trim());
                 }
             });

             // Rows
             table.querySelectorAll('tbody tr').forEach(tr => {
                 if (tr.style.display === 'none') return;

                 const row = [];
                 tr.querySelectorAll('td').forEach((td, i) => {
                     if (visibleIndexes.includes(i)) {
                         row.push(td.innerText.trim());
                     }
                 });
                 rows.push(row);
             });

             doc.autoTable({
                 head: [headers],
                 body: rows,
                 styles: {
                     fontSize: 8
                 },
                 margin: {
                     top: 20
                 },
                 didDrawPage: function(data) {
                     doc.setFontSize(16);
                     doc.text('Enquiry Report', data.settings.margin.left, 10);
                 }
             });

             doc.save('Enquiry_Report.pdf');
         }
     });
 </script>