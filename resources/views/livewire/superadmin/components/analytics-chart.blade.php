<div class="grid grid-cols-1 lg:grid-cols-3 gap-6"
     x-data="{
         trendChart: null,
         compChart: null,
         initCharts(trend, comp) {
             const tCtx = document.getElementById('chartTrend').getContext('2d');
             this.trendChart = new Chart(tCtx, {
                 type: 'line',
                 data: {
                     labels: trend.labels,
                     datasets: [{ label: 'Registrasi', data: trend.data, borderColor: '#8B5CF6', backgroundColor: 'rgba(139, 92, 246, 0.1)', fill: true, tension: 0.3 }]
                 },
                 options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
             });

             const cCtx = document.getElementById('chartComp').getContext('2d');
             this.compChart = new Chart(cCtx, {
                 type: 'doughnut',
                 data: { labels: comp.labels, datasets: [{ data: comp.data, backgroundColor: ['#8B5CF6', '#3B82F6', '#F59E0B', '#10B981'] }] },
                 options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
             });
         }
     }"
     x-init="initCharts(@js($trendData), @js($compositionData))"
     x-on:render-chart.window="
         trendChart.data.labels = $event.detail[0].trend.labels;
         trendChart.data.datasets[0].data = $event.detail[0].trend.data;
         trendChart.update();
     ">

    <div class="lg:col-span-2 bg-simpra-card p-6 rounded-2xl border border-simpra-line shadow-xs">
        <h3 class="text-sm font-extrabold text-simpra-navy mb-4">Tren Pendaftaran Pengguna</h3>
        <div class="h-64 relative" wire:ignore>
            <canvas id="chartTrend"></canvas>
        </div>
    </div>

    <div class="lg:col-span-1 bg-simpra-card p-6 rounded-2xl border border-simpra-line shadow-xs">
        <h3 class="text-sm font-extrabold text-simpra-navy mb-4">Komposisi Role User</h3>
        <div class="h-64 relative" wire:ignore>
            <canvas id="chartComp"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</div>