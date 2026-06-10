const form = document.getElementById('rmeForm');
const storageKey = 'rme-bencana-rsnd-draft-v1';

function q(name) {
  return form.querySelector(`[name="${name}"]`);
}

function fieldValue(name) {
  const fields = form.querySelectorAll(`[name="${name}"]`);
  if (!fields.length) return '';
  const first = fields[0];
  if (first.type === 'radio') {
    const checked = form.querySelector(`[name="${name}"]:checked`);
    return checked ? checked.value : '';
  }
  if (first.type === 'checkbox') {
    return Array.from(fields).filter(f => f.checked).map(f => f.value).join(', ');
  }
  return first.value || '';
}

function serializeForm() {
  const data = {};
  const elements = form.querySelectorAll('input, textarea, select');
  elements.forEach(el => {
    if (!el.name || el.type === 'hidden') return;
    if (el.type === 'checkbox') {
      if (!data[el.name]) data[el.name] = [];
      if (el.checked) data[el.name].push(el.value);
    } else if (el.type === 'radio') {
      if (el.checked) data[el.name] = el.value;
      else if (!(el.name in data)) data[el.name] = '';
    } else {
      data[el.name] = el.value;
    }
  });
  data.bodyMarks = marks;
  return data;
}

function restoreForm(data) {
  if (!data) return;
  const elements = form.querySelectorAll('input, textarea, select');
  elements.forEach(el => {
    if (!el.name || el.type === 'hidden') return;
    const value = data[el.name];
    if (value === undefined) return;
    if (el.type === 'checkbox') {
      el.checked = Array.isArray(value) && value.includes(el.value);
    } else if (el.type === 'radio') {
      el.checked = value === el.value;
    } else {
      el.value = value;
    }
  });
  if (Array.isArray(data.bodyMarks)) {
    marks = data.bodyMarks;
    drawMarks();
  }
  updateGcs();
}

let saveTimer;
function autosave() {
  clearTimeout(saveTimer);
  saveTimer = setTimeout(() => {
    localStorage.setItem(storageKey, JSON.stringify(serializeForm()));
  }, 250);
}

form.addEventListener('input', autosave);
form.addEventListener('change', autosave);

document.getElementById('clearDraftBtn')?.addEventListener('click', () => {
  localStorage.removeItem(storageKey);
  alert('Draf lokal di browser sudah dihapus. Data yang sudah disimpan di server tidak terhapus.');
});

const navButtons = document.querySelectorAll('.nav-btn');
navButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    const target = document.getElementById(btn.dataset.target);
    if (target) target.scrollIntoView({behavior: 'smooth', block: 'start'});
  });
});

const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      navButtons.forEach(btn => btn.classList.toggle('active', btn.dataset.target === entry.target.id));
    }
  });
}, {rootMargin: '-35% 0px -55% 0px'});
document.querySelectorAll('.sheet').forEach(section => observer.observe(section));

function updateGcs() {
  const e = parseInt(q('gcs_e')?.value || 0, 10);
  const m = parseInt(q('gcs_m')?.value || 0, 10);
  const v = parseInt(q('gcs_v')?.value || 0, 10);
  const total = e + m + v;
  const totalField = document.getElementById('gcsTotal');
  totalField.value = total > 0 ? String(total) : '';
}
['gcs_e','gcs_m','gcs_v'].forEach(name => q(name)?.addEventListener('input', updateGcs));

const canvasWrap = document.querySelector('.canvas-wrap');
const canvas = document.getElementById('bodyCanvas');
const img = document.getElementById('bodyMapImage');
const ctx = canvas.getContext('2d');
let marks = [];
let drawing = false;

function resizeCanvas() {
  const rect = canvasWrap.getBoundingClientRect();
  const scale = window.devicePixelRatio || 1;
  canvas.width = Math.round(rect.width * scale);
  canvas.height = Math.round(rect.height * scale);
  canvas.style.width = rect.width + 'px';
  canvas.style.height = rect.height + 'px';
  ctx.setTransform(scale, 0, 0, scale, 0, 0);
  drawMarks();
}

function getPoint(event) {
  const rect = canvas.getBoundingClientRect();
  const clientX = event.touches ? event.touches[0].clientX : event.clientX;
  const clientY = event.touches ? event.touches[0].clientY : event.clientY;
  return {
    x: (clientX - rect.left) / rect.width,
    y: (clientY - rect.top) / rect.height
  };
}

function drawMarks() {
  const rect = canvas.getBoundingClientRect();
  ctx.clearRect(0, 0, rect.width, rect.height);
  ctx.lineCap = 'round';
  ctx.lineJoin = 'round';
  marks.forEach((mark, index) => {
    const x = mark.x * rect.width;
    const y = mark.y * rect.height;
    ctx.beginPath();
    ctx.strokeStyle = '#d72027';
    ctx.fillStyle = 'rgba(215, 32, 39, .16)';
    ctx.lineWidth = 2.5;
    ctx.arc(x, y, 10, 0, Math.PI * 2);
    ctx.fill();
    ctx.stroke();
    ctx.fillStyle = '#d72027';
    ctx.font = 'bold 12px Arial';
    ctx.fillText(String(index + 1), x + 13, y + 4);
  });
  document.getElementById('bodymapData').value = canvas.toDataURL('image/png');
}

function addMark(event) {
  event.preventDefault();
  const p = getPoint(event);
  marks.push({x: p.x, y: p.y});
  drawMarks();
  autosave();
}

canvas.addEventListener('click', addMark);
canvas.addEventListener('touchstart', addMark, {passive: false});
window.addEventListener('resize', resizeCanvas);
img.addEventListener('load', resizeCanvas);
setTimeout(resizeCanvas, 300);

const stored = localStorage.getItem(storageKey);
if (stored) {
  try { restoreForm(JSON.parse(stored)); } catch (e) { localStorage.removeItem(storageKey); }
}
resizeCanvas();


document.getElementById('undoMarkBtn')?.addEventListener('click', () => {
  marks.pop();
  drawMarks();
  autosave();
});

document.getElementById('clearMapBtn')?.addEventListener('click', () => {
  marks = [];
  drawMarks();
  autosave();
});

const previewBtn = document.getElementById('previewBtn');
const previewDialog = document.getElementById('previewDialog');
const previewContent = document.getElementById('previewContent');
const closePreview = document.getElementById('closePreview');

previewBtn?.addEventListener('click', () => {
  const items = [
    ['No. Pasien Bencana', fieldValue('no_pasien_bencana')],
    ['No. Rekam Medis', fieldValue('no_rekam_medis')],
    ['Nama/Inisial', fieldValue('nama_pasien')],
    ['Jenis Kelamin', fieldValue('jenis_kelamin')],
    ['Lokasi Bencana', fieldValue('lokasi_bencana')],
    ['Triase', fieldValue('triage')],
    ['Jenis Kegawatan', fieldValue('jenis_kegawatan[]')],
    ['Masalah Utama', fieldValue('masalah_utama[]')],
    ['GCS Total', fieldValue('gcs_total')],
    ['Skala Nyeri', fieldValue('skala_nyeri')],
    ['Diagnosa', fieldValue('diagnosa')],
    ['Tindak Lanjut', fieldValue('tindak_lanjut[]')]
  ];
  previewContent.innerHTML = '<dl>' + items.map(([k, v]) => `<dt>${k}</dt><dd>${escapeHtml(v || '-')}</dd>`).join('') + '</dl>';
  previewDialog.showModal();
});

closePreview?.addEventListener('click', () => previewDialog.close());

function escapeHtml(value) {
  return String(value)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

form.addEventListener('submit', () => {
  drawMarks();
  localStorage.removeItem(storageKey);
});
