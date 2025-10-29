// resources/js/siswa-charts.js
import {
  Chart,
  LineController, LineElement, PointElement,
  LinearScale, CategoryScale, Filler,
  Tooltip, Legend, Title,
} from 'chart.js';

Chart.register(LineController, LineElement, PointElement, LinearScale, CategoryScale, Filler, Tooltip, Legend, Title);

const stroke = 'rgba(30,41,59,1)';      // garis (slate-800)
const fill   = 'rgba(59,130,246,0.15)'; // area (biru transparan)

function toArray(s) { try { return JSON.parse(s || '[]'); } catch { return []; } }

// ===== Util tanggal & agregasi 7 hari terakhir (sinkron dengan tabel) =====
function startOfDay(d) { const x = new Date(d); x.setHours(0,0,0,0); return x; }
function fmtLabel(d) { return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }); }
function parseLooseDate(txt) {
  if (!txt) return null;
  let m = /^\s*(\d{4})-(\d{2})-(\d{2})\s*$/.exec(txt); // YYYY-MM-DD
  if (m) return new Date(+m[1], +m[2]-1, +m[3]);
  m = /^\s*(\d{2})\/(\d{2})\/(\d{4})\s*$/.exec(txt);   // DD/MM/YYYY
  if (m) return new Date(+m[3], +m[2]-1, +m[1]);
  m = /^\s*(\d{2})-(\d{2})-(\d{4})\s*$/.exec(txt);     // DD-MM-YYYY
  if (m) return new Date(+m[3], +m[2]-1, +m[1]);
  const d = new Date(txt);                              // fallback
  return isNaN(d.getTime()) ? null : d;
}
function pickDateFromRow(row) {
  // 1) Cari elemen yang punya data-date
  const el = row.querySelector('[data-date]') || row;
  const raw = el.getAttribute && el.getAttribute('data-date');
  if (raw) { const d = parseLooseDate(raw); if (d) return d; }
  // 2) Fallback: ambil teks sel pertama sebagai tanggal
  const cell = row.querySelector('td,th');
  if (cell) { const d = parseLooseDate(cell.textContent.trim()); if (d) return d; }
  return null;
}
function extractDatesFromTable(tblEl) {
  const dates = [];
  if (!tblEl) return dates;
  tblEl.querySelectorAll('tbody tr').forEach(tr => {
    const d = pickDateFromRow(tr);
    if (d) dates.push(startOfDay(d));
  });
  return dates;
}
function aggregateLast7Days(dates) {
  const today = startOfDay(new Date());
  const days = [];
  for (let i = 6; i >= 0; i--) {
    const d = new Date(today); d.setDate(today.getDate() - i);
    days.push(startOfDay(d));
  }
  const key = d => d.toISOString().slice(0,10);
  const counter = Object.create(null);
  dates.forEach(d => { const k = key(d); counter[k] = (counter[k] || 0) + 1; });
  return {
    labels: days.map(fmtLabel),
    series: days.map(d => counter[key(d)] || 0),
  };
}

function makeLineAreaChart(canvas, titleText) {
  const ctx = canvas.getContext('2d');
  // ===== Default (perilaku lama) =====
  let labels = toArray(canvas.dataset.labels);
  let data   = toArray(canvas.dataset.series);

  // ===== Sinkron dari tabel (jika tersedia) =====
  let tbl = null;
  if (canvas.id === 'chartHafalan') {
    tbl = document.getElementById('tblHafalan') || document.querySelector('[data-kind="hafalan"]');
  } else if (canvas.id === 'chartPelanggaran') {
    tbl = document.getElementById('tblPelanggaran') || document.querySelector('[data-kind="pelanggaran"]');
  }
  if (tbl) {
    const dates = extractDatesFromTable(tbl);
    if (dates.length) {
      const aggr = aggregateLast7Days(dates); // 7 hari terakhir
      labels = aggr.labels;
      data   = aggr.series;                   // banyaknya per hari
    }
  }

  const maxVal = data.length ? Math.max(...data) : 0;
  const yMax  = Math.max(3, Math.ceil(maxVal * 1.2)); // headroom 20%

  return new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: titleText,
        data,
        fill: 'start',
        borderColor: stroke,
        backgroundColor: fill,
        borderWidth: 3,
        pointRadius: 4,
        pointHoverRadius: 5,
        pointBackgroundColor: 'white',
        pointBorderColor: stroke,
        tension: 0.35,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        title: { display: true, text: titleText, font: { size: 18, weight: '700' } },
        tooltip: { intersect: false, mode: 'index' }
      },
      scales: {
        x: { grid: { color: 'rgba(0,0,0,0.06)' } },
        y: {
          beginAtZero: true,
          suggestedMax: yMax,
          grid: { color: 'rgba(0,0,0,0.06)' },
          ticks: { stepSize: 1, precision: 0 }
        }
      }
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  const hf = document.getElementById('chartHafalan');
  if (hf) makeLineAreaChart(hf, hf.dataset.title || 'Info Grafis Hafalan');
  const pg = document.getElementById('chartPelanggaran');
  if (pg) makeLineAreaChart(pg, pg.dataset.title || 'Info Grafis Pelanggaran');
});
