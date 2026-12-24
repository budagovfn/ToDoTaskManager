// Draws the charts from the numbers prepared by PHP in statistics.php
const data = JSON.parse(document.getElementById('chart-data').textContent);
const TEAL = '#009090';
const ORANGE = '#e65c00';

Chart.defaults.font.family = 'Arial, sans-serif';
Chart.defaults.font.size = 13;
Chart.defaults.color = '#444';
Chart.defaults.maintainAspectRatio = false;
if (matchMedia('(prefers-reduced-motion: reduce)').matches) Chart.defaults.animation = false;

const counts = { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e6e6e6' }, border: { display: false } };
const names = { grid: { display: false } };

for (const [key, chart] of Object.entries(data.bars)) {
  new Chart(document.getElementById('chart-' + key), {
    type: 'bar',
    data: {
      // 'urgent, important' takes two lines, so it fits on a phone
      labels: chart.labels.map(label => label.split(/(?<=,) /)),
      datasets: [{ label: 'Tasks', data: chart.values, backgroundColor: TEAL, borderRadius: 4, maxBarThickness: 22 }]
    },
    options: { indexAxis: 'y', scales: { x: counts, y: names }, plugins: { legend: { display: false } } }
  });
}

new Chart(document.getElementById('chart-months'), {
  type: 'bar',
  data: {
    labels: data.months.map(m => m.label),
    datasets: [
      { label: 'Created', data: data.months.map(m => m.created), backgroundColor: TEAL, borderRadius: 4, maxBarThickness: 22 },
      { label: 'Completed', data: data.months.map(m => m.completed), backgroundColor: ORANGE, borderRadius: 4, maxBarThickness: 22 }
    ]
  },
  options: { scales: { y: counts, x: names }, plugins: { legend: { position: 'bottom' } } }
});
