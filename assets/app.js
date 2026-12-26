const $ = s => document.querySelector(s);
let root, terpilih = null, proses = 0;

const el = (tag, props = {}, ...anak) => {
  const e = Object.assign(document.createElement(tag), props);
  e.append(...anak);
  return e;
};

async function api(action, data) {
  const res = await fetch('api.php?action=' + action, data ? { method: 'POST', headers: { 'X-App': 'arsip' }, body: data } : {});
  const json = await res.json().catch(() => ({ error: 'Server tidak merespons dengan benar.' }));
  if (json.error) { alert(json.error); throw new Error(json.error); }
  return json;
}

// Susun data database menjadi pohon
async function muat() {
  const { folders, documents } = await api('list');
  root = { id: null, nama: 'Arsip', folder: true, anak: [] };
  const peta = new Map(folders.map(f => [String(f.id), { id: f.id, nama: f.nama, folder: true, anak: [] }]));
  folders.forEach(f => {
    const n = peta.get(String(f.id));
    n.induk = peta.get(String(f.parent_id)) || root;
    n.induk.anak.push(n);
  });
  documents.forEach(d => {
    const induk = peta.get(String(d.folder_id)) || root;
    induk.anak.push({ id: d.id, nama: d.nama, folder: false, anak: [], induk });
  });
  terpilih = (terpilih && peta.get(String(terpilih.id))) || root;
  reset();
  $('#tree').replaceChildren(gambar(root));
  $('#lokasi').textContent = terpilih.nama;
}

function gambar(n) {
  const baris = el('div', { className: 'node' + (n.folder ? '' : ' doc') + (n === terpilih ? ' pilih' : ''), tabIndex: 0 },
    el('i'), el('span', { textContent: n.nama }), el('b'));
  n.dom = baris;
  if (n.folder) {
    baris.onclick = () => {
      terpilih.dom.classList.remove('pilih');
      terpilih = n;
      baris.classList.add('pilih');
      $('#lokasi').textContent = n.nama;
    };
    baris.onkeydown = e => { if (e.key === 'Enter') baris.click(); };
  }
  if (n !== root) {
    baris.append(el('button', {
      className: 'hapus', textContent: '✕', title: 'Hapus', onclick: async e => {
        e.stopPropagation();
        if (!confirm(`Hapus "${n.nama}"${n.folder ? ' beserta seluruh isinya' : ''}?`)) return;
        const fd = new FormData();
        fd.append('id', n.id);
        await api(n.folder ? 'delete_folder' : 'delete_doc', fd);
        muat();
      }
    }));
  }
  const li = el('li', {}, baris);
  if (n.anak.length) li.append(el('ul', {}, ...n.anak.map(gambar)));
  return li;
}

/* ===== ALGORITMA SEARCHING =====
   BFS memakai queue (FIFO): ambil dari depan.
   DFS memakai stack (LIFO): ambil dari atas. */
function cari(algo, kata, berhentiAwal) {
  const frontier = [root], langkah = [], hasil = [];
  while (frontier.length) {
    const n = algo === 'bfs' ? frontier.shift() : frontier.pop();
    const cocok = n !== root && n.nama.toLowerCase().includes(kata);
    if (cocok) hasil.push(n);
    const selesai = cocok && berhentiAwal;
    // Untuk DFS anak dimasukkan terbalik agar anak paling kiri diperiksa dulu
    if (!selesai) frontier.push(...(algo === 'bfs' ? n.anak : [...n.anak].reverse()));
    // Disimpan dengan urutan "berikutnya diambil" di posisi pertama
    langkah.push({ n, cocok, isi: algo === 'bfs' ? [...frontier] : [...frontier].reverse() });
    if (selesai) break;
  }
  return { langkah, hasil };
}

const jalur = n => n.induk ? jalur(n.induk) + ' / ' + n.nama : n.nama;

function reset() {
  proses++; // menghentikan animasi yang sedang berjalan
  document.querySelectorAll('.node').forEach(d => {
    d.classList.remove('dilalui', 'kini', 'cocok');
    d.querySelector('b').textContent = '';
  });
  $('#log').replaceChildren();
  $('#hasil').replaceChildren();
  $('#banding').textContent = '';
  $('#frontier').replaceChildren();
}

$('#formCari').onsubmit = async e => {
  e.preventDefault();
  const kata = $('#kata').value.trim().toLowerCase();
  if (!kata) return;
  reset();
  const id = proses;
  const algo = document.querySelector('[name=algo]:checked').value;
  const awal = $('#pertama').checked;
  const nama = algo === 'bfs' ? 'queue' : 'stack';
  $('#judulFrontier').textContent = algo === 'bfs' ? 'Queue (antrean)' : 'Stack (tumpukan)';
  $('#kolom').textContent = `Isi ${nama} sesudahnya`;
  const { langkah, hasil } = cari(algo, kata, awal);

  for (const [i, l] of langkah.entries()) {
    l.n.dom.classList.add('kini', l.cocok ? 'cocok' : 'dilalui');
    l.n.dom.querySelector('b').textContent = i + 1;
    $('#frontier').replaceChildren(...(l.isi.length
      ? l.isi.map(x => el('span', { className: 'item', textContent: x.nama }))
      : [el('span', { className: 'hint', textContent: `${nama} kosong` })]));
    $('#log').append(el('tr', {}, ...[i + 1, l.n.nama, l.isi.map(x => x.nama).join(', ') || '-', l.cocok ? 'Ya' : 'Tidak']
      .map(t => el('td', { textContent: t }))));
    await new Promise(r => setTimeout(r, 1100 - $('#cepat').value * 100));
    if (id !== proses) return;
    l.n.dom.classList.remove('kini');
  }

  $('#hasil').replaceChildren(...(hasil.length ? hasil.map(n => el('li', {}, jalur(n) + ' ',
    n.folder ? '' : el('a', { href: 'api.php?action=download&id=' + n.id, textContent: 'Unduh' })))
    : [el('li', { textContent: 'Tidak ditemukan. Coba kata yang lebih pendek.' })]));
  const b = cari('bfs', kata, awal).langkah.length, d = cari('dfs', kata, awal).langkah.length;
  $('#banding').textContent = `Perbandingan simpul diperiksa: BFS ${b}, DFS ${d}.`;
};

async function kirim(e, action) {
  e.preventDefault();
  const form = e.target, fd = new FormData(form);
  fd.append('parent', terpilih.id ?? '');
  await api(action, fd);
  form.reset();
  muat();
}
$('#formFolder').onsubmit = e => kirim(e, 'add_folder');
$('#formUpload').onsubmit = e => kirim(e, 'upload');

muat();
