 <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
     crossorigin="anonymous"></script>
 <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous">
 </script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
 <script src="{{ asset('assets/js/adminlte.js') }}"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 @vite(['resources/js/app.js'])

 <script>
     window.closeModal = function(modalId) {
         const modalElement = document.getElementById(modalId);
         if (modalElement) {
             const focusedElement = modalElement.querySelector(':focus');
             if (focusedElement) {
                 focusedElement.blur();
             }

             const modalInstance = bootstrap.Modal.getInstance(modalElement);
             if (modalInstance) {
                 modalInstance.hide();
             }

             setTimeout(() => {
                 const backdrops = document.querySelectorAll('.modal-backdrop');
                 backdrops.forEach(backdrop => backdrop.remove());
                 document.body.classList.remove('modal-open');
                 document.body.style.overflow = '';
                 document.body.style.paddingRight = '';
             }, 300);
         }
     };

     document.addEventListener('DOMContentLoaded', function() {
         document.addEventListener('hide.bs.modal', function(event) {
             const modal = event.target;
             const focusedElement = modal.querySelector(':focus');
             if (focusedElement) {
                 focusedElement.blur();
             }
         });
     });
 </script>

 <script>
     const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
     const Default = {
         scrollbarTheme: 'os-theme-light',
         scrollbarAutoHide: 'leave',
         scrollbarClickScroll: true,
     };
     document.addEventListener('DOMContentLoaded', function() {
         const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
         if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
             OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                 scrollbars: {
                     theme: Default.scrollbarTheme,
                     autoHide: Default.scrollbarAutoHide,
                     clickScroll: Default.scrollbarClickScroll,
                 },
             });
         }
     });
 </script>
 <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js" crossorigin="anonymous"></script>
 <script>
     const sortableElement = document.querySelector('.connectedSortable');
     if (sortableElement) {
         new Sortable(sortableElement, {
             group: 'shared',
             handle: '.card-header',
         });

         const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
         cardHeaders.forEach((cardHeader) => {
             cardHeader.style.cursor = 'move';
         });
     }
 </script>
 <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
     integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
 <script>
     const sales_chart_options = {
         series: [{
                 name: 'Digital Goods',
                 data: [28, 48, 40, 19, 86, 27, 90],
             },
             {
                 name: 'Electronics',
                 data: [65, 59, 80, 81, 56, 55, 40],
             },
         ],
         chart: {
             height: 300,
             type: 'area',
             toolbar: {
                 show: false,
             },
         },
         legend: {
             show: false,
         },
         colors: ['#0d6efd', '#20c997'],
         dataLabels: {
             enabled: false,
         },
         stroke: {
             curve: 'smooth',
         },
         xaxis: {
             type: 'datetime',
             categories: [
                 '2023-01-01',
                 '2023-02-01',
                 '2023-03-01',
                 '2023-04-01',
                 '2023-05-01',
                 '2023-06-01',
                 '2023-07-01',
             ],
         },
         tooltip: {
             x: {
                 format: 'MMMM yyyy',
             },
         },
     };

     const revenueChartElement = document.querySelector('#revenue-chart');
     if (revenueChartElement) {
         const sales_chart = new ApexCharts(revenueChartElement, sales_chart_options);
         sales_chart.render();
     }
 </script>
 <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
     integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
 <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
     integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>
 <script>
     const worldMapElement = document.querySelector('#world-map');
     if (worldMapElement) {
         new jsVectorMap({
             selector: '#world-map',
             map: 'world',
         });
     }

     const option_sparkline1 = {
         series: [{
             data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021],
         }, ],
         chart: {
             type: 'area',
             height: 50,
             sparkline: {
                 enabled: true,
             },
         },
         stroke: {
             curve: 'straight',
         },
         fill: {
             opacity: 0.3,
         },
         yaxis: {
             min: 0,
         },
         colors: ['#DCE6EC'],
     };

     const sparkline1Element = document.querySelector('#sparkline-1');
     if (sparkline1Element) {
         const sparkline1 = new ApexCharts(sparkline1Element, option_sparkline1);
         sparkline1.render();
     }

     const option_sparkline2 = {
         series: [{
             data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],
         }, ],
         chart: {
             type: 'area',
             height: 50,
             sparkline: {
                 enabled: true,
             },
         },
         stroke: {
             curve: 'straight',
         },
         fill: {
             opacity: 0.3,
         },
         yaxis: {
             min: 0,
         },
         colors: ['#DCE6EC'],
     };

     const sparkline2Element = document.querySelector('#sparkline-2');
     if (sparkline2Element) {
         const sparkline2 = new ApexCharts(sparkline2Element, option_sparkline2);
         sparkline2.render();
     }

     const option_sparkline3 = {
         series: [{
             data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],
         }, ],
         chart: {
             type: 'area',
             height: 50,
             sparkline: {
                 enabled: true,
             },
         },
         stroke: {
             curve: 'straight',
         },
         fill: {
             opacity: 0.3,
         },
         yaxis: {
             min: 0,
         },
         colors: ['#DCE6EC'],
     };

     const sparkline3Element = document.querySelector('#sparkline-3');
     if (sparkline3Element) {
         const sparkline3 = new ApexCharts(sparkline3Element, option_sparkline3);
         sparkline3.render();
     }
 </script>
 @stack('scripts')
