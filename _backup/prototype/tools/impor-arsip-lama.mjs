// Impor produk hukum arsip JDIH lama ("share dok") ke prototype JDIH.
// Pakai: node tools/impor-arsip-lama.mjs "<folder share dok>" . [--write]
//   tanpa --write : hanya laporan (judul, tanggal, sumber, jumlah dasar hukum, relasi)
//   dengan --write: salin PDF ke dokumen/<jenis>/<tahun>/ dan tulis ulang assets/js/data-dokumen.js
// Butuh pdftotext (Git for Windows/poppler). Berkas *-salinan-2.pdf, _duplikat/ dan Perpres dilewati.
// Koreksi manual per dokumen: tools/impor-arsip-lama.override.json ({ id: { tentang, date, subject } }).
// Aman dijalankan ulang: dokumen arsipLama diganti, data BPK/contoh dipertahankan (relasi ditambahkan).
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';
import { execFileSync } from 'node:child_process';

const [SRC, PROJ] = process.argv.slice(2);
const WRITE = process.argv.includes('--write');
const DATA = path.join(PROJ, 'assets/js/data-dokumen.js');

const BULAN = { januari: 1, februari: 2, pebruari: 2, maret: 3, april: 4, mei: 5, juni: 6, juli: 7,
  agustus: 8, september: 9, oktober: 10, nopember: 11, november: 11, desember: 12 };
const BULAN_NAMA = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const KECIL = new Set(['dan', 'atas', 'di', 'ke', 'dari', 'untuk', 'bagi', 'pada', 'yang', 'dengan', 'tentang', 'terhadap',
  'serta', 'atau', 'kepada', 'dalam', 'melalui', 'oleh', 'sebagai', 'antara', 'tahun', 'nomor']);
const AKRONIM = { hiv: 'HIV', aids: 'AIDS', pdam: 'PDAM', pns: 'PNS', 'covid-19': 'COVID-19', ims: 'IMS', bumd: 'BUMD' };

const sh = (f, args) => execFileSync(f, args, { encoding: 'utf8', maxBuffer: 64 << 20 });
const norm = (s) => s.replace(/­/g, '').replace(/[\s ]+/g, ' ').trim();

function titleCase(s) {
  return norm(s).toLowerCase().split(' ').map((w, i) => {
    if (AKRONIM[w]) return AKRONIM[w];
    if (i > 0 && KECIL.has(w)) return w === 'tahun' || w === 'nomor' ? w[0].toUpperCase() + w.slice(1) : w;
    return w.replace(/(^|[-(\/])([a-z])/g, (m, p, c) => p + c.toUpperCase());
  }).join(' ');
}
function parseTgl(s) {
  const m = s && s.match(/(\d{1,2})\s*([A-Za-z]+)\s*(\d{4})/);
  if (!m || !BULAN[m[2].toLowerCase()]) return '';
  return `${m[3]}-${String(BULAN[m[2].toLowerCase()]).padStart(2, '0')}-${m[1].padStart(2, '0')}`;
}
const fmtTgl = (d) => { const [y, m, dd] = d.split('-').map(Number); return `${dd} ${BULAN_NAMA[m]} ${y}`; };

function subjek(t) {
  const r = [
    [/pajak|retribusi|bea perolehan/i, 'Pajak dan Retribusi Daerah'],
    [/perangkat daerah|organisasi dan tata kerja|badan pelayanan|kantor layanan|wilayah administrasi|kelurahan/i, 'Organisasi dan Tata Kerja Perangkat Daerah'],
    [/penyertaan modal|badan usaha milik daerah/i, 'BUMN/BUMD, Penyertaan Modal'],
    [/kapitalisasi barang/i, 'Pengelolaan Barang Milik Negara / Daerah'],
    [/perjalanan dinas/i, 'Honorarium, Gaji, Penghasilan, Uang Kehormatan, Tunjangan, Penghargaan, Hak Lainnya'],
    [/rencana pembangunan jangka|rencana induk pembangunan kepariwisataan/i, 'Program, Rencana Pembangunan dan Rencana Kerja'],
    [/tata ruang|bangunan|pertamanan|dekorasi|aksesori/i, 'Tata Ruang, Bangunan dan Kawasan'],
    [/kumuh|rumah susun|rumah sewa|perkampungan/i, 'Perumahan, Permukiman'],
    [/kampung|adat|ulayat|port numbay/i, 'Desa'],
    [/lingkungan hidup|kebersihan|limbah|cycloop|cagar alam/i, 'Lingkungan Hidup'],
    [/bencana|kebakaran/i, 'Penanggulangan Bencana'],
    [/hiv|infeksi menular|corona|pandemi|tuberkulosis|rokok|ludah pinang|narkotika|covid|minuman beralkohol/i, 'Kesehatan'],
    [/pendidikan/i, 'Pendidikan'],
    [/anak|disabilitas/i, 'Keluarga, Perlindungan Anak, Perempuan / Wanita'],
    [/pariwisata|kepariwisataan|moto daerah|ekonomi kreatif/i, 'Pariwisata dan Kebudayaan'],
    [/pangan|pertanian|perikanan/i, 'Pertanian, Perikanan dan Ketahanan Pangan'],
    [/pasar|pedagang|perdagangan/i, 'Perdagangan, Perindustrian'],
    [/lalu lintas|kepelabuhanan/i, 'Perhubungan'],
    [/kependudukan/i, 'Kependudukan dan Catatan Sipil'],
    [/ketertiban|penyidik/i, 'Ketenteraman, Ketertiban Umum dan Perlindungan Masyarakat'],
    [/pembentukan (produk hukum|peraturan)/i, 'Pembentukan Produk Hukum'],
    [/jaminan sosial|tanggung jawab sosial/i, 'Ketenagakerjaan dan Jaminan Sosial'],
    [/penyiaran/i, 'Komunikasi dan Informatika'],
    [/pemakaman/i, 'Pelayanan Umum'],
  ];
  for (const [re, s] of r) if (re.test(t)) return s;
  return 'Otonomi Daerah dan Pemerintah Daerah';
}

// seed angka unduhan simulasi (deterministik)
function unduhan(id, year) {
  let h = 0; for (const c of id) h = (h * 31 + c.charCodeAt(0)) >>> 0;
  return 150 + (h % 700) + (year - 2010) * 25;
}


function cariCabut(flat) {
  const out = [];
  for (const m of flat.matchAll(/dicabut/gi)) {
    let w = flat.slice(Math.max(0, m.index - 3000), m.index);
    const p = w.lastIndexOf('Pasal '); if (p >= 0) w = w.slice(p);
    const partial = /ketentuan\s+mengenai|sepanjang|ketentuan\s+Pasal|Pasal\s+\d+\s+ayat/i.test(w.replace(/^Pasal \d+/, ''));
    for (const r of w.matchAll(/Peraturan\s+(Daerah|Walikota)\s+(?:Kota\s+)?(?:Jayapura\s+)?Nomor\s+(\d+)\s+Tahun\s+(\d{4})(?=\s+tentang\s+(.{0,80})|)/gi))
      out.push({ type: /daerah/i.test(r[1]) ? 'PERDA' : 'PERWALI', number: String(Number(r[2])), year: Number(r[3]), partial, tentang: r[4] || '' });
  }
  return out;
}

function parseDoc(file) {
  const base = path.basename(file, '.pdf');
  const m = base.match(/^(\d{4})-(perda|perwal)-kota-jayapura-nomor-(\d+)-tentang-(.+)$/);
  if (!m) return null;
  const [, year, jenis, no, slug] = m;
  const type = jenis === 'perda' ? 'PERDA' : 'PERWALI';
  const number = String(Number(no));
  const raw = sh('pdftotext', ['-enc', 'UTF-8', file, '-']);
  const pages = (raw.match(/\f/g) || []).length || 1;
  const t = raw.replace(/\r/g, '');
  const flat = norm(t);

  // Judul (TENTANG ... DENGAN RAHMAT)
  let tentang = '';
  const mt = flat.match(/\bT\s?E\s?N\s?T\s?A\s?N\s?G\b\s+(.+?)\s+(?:DENGAN\s+RAHMAT|WALIKOTA\s+JAYAPURA\s*,)/);
  if (mt && mt[1].length < 260) tentang = titleCase(mt[1]);
  const fromSlug = titleCase(slug.replace(/-rancangan$|-salinan-2$/, '').replace(/-/g, ' ')
    .replace(/\bperda nomor\b/g, 'peraturan daerah nomor'));
  const rancangan = /^\s*(\d+\s+)?WALIKOTA JAYAPURA\s+PROVINSI PAPUA\s+RANCANGAN/i.test(flat.slice(0, 200)) || /-rancangan$/.test(slug);

  // Tanggal
  const tet = flat.match(/Ditetapkan\s+di\s+Jayapura\s+pada\s+tanggal\s+(\d{1,2}\s*[A-Za-z]+\s*\d{4})/i);
  const und = flat.match(/Diundangkan\s+di\s+Jayapura\s+pada\s+tanggal\s+(\d{1,2}\s*[A-Za-z]+\s*\d{4})/i);
  const date = parseTgl(tet && tet[1]);
  const dateUndang = parseTgl(und && und[1]);

  // Sumber (Lembaran / Berita Daerah)
  const lbl = type === 'PERDA' ? 'LEMBARAN' : 'BERITA';
  let source = '';
  const reS = new RegExp(`(TAMBAHAN\\s+)?${lbl}\\s+DAERAH\\s+KOTA\\s+JAYAPURA\\s+TAHUN\\s+(\\d{4})\\s+NOMOR\\s+(\\d+)`, 'g');
  for (const s of flat.matchAll(reS)) if (!s[1]) { source = `${lbl === 'LEMBARAN' ? 'Lembaran' : 'Berita'} Daerah Tahun ${s[2]} Nomor ${s[3]}`; break; }

  // Menimbang -> abstrak
  let abstrak = '';
  const fix = (s) => s.replace(/Undang\s*[–—-]?\s*[Uu]?ndang/g, 'Undang-Undang').replace(/Undang-Udang/g, 'Undang-Undang')
    .replace(/Nomo\s+r/g, 'Nomor').replace(/Nomor(\d)/g, 'Nomor $1').replace(/Tahun(\d)/g, 'Tahun $1').replace(/(\d)\s*Tahun/g, '$1 Tahun')
    .replace(/(\d{4})tentang/g, '$1 tentang');
  // label "Mengingat" bisa tersisip di tengah pertimbangan -> ambil klausa "bahwa ...;" berurutan
  const mm = flat.match(/Menimbang\s*:?\s*(.+?)\s*(?:Dengan\s+Persetujuan\s+Bersama|MEMUTUSKAN|M\s*E\s*M\s*U\s*T\s*U\s*S\s*K\s*A\s*N)/);
  if (mm) {
    const sec = mm[1].replace(/\bMengingat\s*:?/g, ' ').replace(/\bbahwa\s+bahwa\b/gi, 'bahwa');
    const parts = [];
    for (const c of sec.matchAll(/\bbahwa\b.*?(?:;|\.(?=\s+[A-Z]|\s*$))/gi)) {
      parts.push(c[0]);
      if (/perlu\s+(menetapkan|membentuk|mengatur|ditetapkan|dibentuk)/i.test(c[0]) || parts.length >= 8) break;
    }
    mm[1] = parts.join(' ');
  }
  if (mm) abstrak = fix(norm(mm[1]
    .replace(/WALIKOTA JAYAPURA\s*,/g, ' ')
    .replace(/(^|\s)[a-h]\s*\.(?=\s)/g, ' ')))
    .replace(/\bbahwa\s+bahwa\b/gi, 'bahwa').replace(/\s+;/g, ';').replace(/^[.;,\s]+/, '').replace(/([.;])[\s\d.:*]*$/, '$1');
  if (abstrak.length > 2500) abstrak = abstrak.slice(0, 2500).replace(/\s\S*$/, '') + ' …';

  // Mengingat -> dasar hukum (rujukan diambil dengan pola, tanpa bagian "tentang ...")
  const dasarHukum = [];
  const mg = flat.match(/Mengingat\s*:?\s(.+?)(Dengan\s+Persetujuan\s+Bersama|MEMUTUSKAN|M\s*E\s*M\s*U\s*T\s*U\s*S\s*K\s*A\s*N)/);
  if (mg) {
    const sec = fix(mg[1]).replace(/\([^()]*\)/g, (m) => /ayat/i.test(m) || m.length < 6 ? m : ' '); // buang (Lembaran Negara ...)
    const RE = /(Pasal\s+\d+[A-Z]?\s+ayat\s*\(\d+\)\s+)?(Undang-Undang\s+Dasar\s+Negara\s+Republik\s+Indonesia\s+Tahun\s+1945|(?:Undang-Undang|Peraturan\s+Pemerintah(?:\s+Pengganti\s+Undang-Undang)?|Peraturan\s+Presiden|Instruksi\s+Presiden|Keputusan\s+Presiden|Peraturan\s+Menteri(?:\s+(?!Nomor)[A-Za-z,]+){1,8}?|Keputusan\s+Menteri(?:\s+(?!Nomor)[A-Za-z,]+){1,8}?|Peraturan\s+Daerah(?:\s+(?:Kota|Provinsi)\s+[A-Za-z]+)?|Peraturan\s+Walikota(?:\s+Jayapura)?|Peraturan\s+Gubernur(?:\s+Papua)?|Keputusan\s+Gubernur(?:\s+Provinsi)?(?:\s+Papua)?)(?:\s+Republik\s+Indonesia)?\s+Nomor\s*[\w./-]+\s+Tahun\s+\d{4})/g;
    for (const r of sec.matchAll(RE)) {
      let it = norm((r[1] || '') + r[2]).replace(/ Republik Indonesia(?= Nomor)/, '').replace(/Kota jayapura/, 'Kota Jayapura')
        .replace(/[Dd]alam Neg(ari|eri|er|ri)\b/, 'Dalam Negeri').replace(/, Dan /, ', dan ');
      if (!dasarHukum.includes(it)) dasarHukum.push(it);
    }
  }

  // Pencabutan: "Peraturan Daerah ... Nomor X Tahun Y ... dicabut"
  const mencabut = cariCabut(flat);

  const label = type === 'PERDA' ? 'Peraturan Daerah Kota Jayapura' : 'Peraturan Walikota Jayapura';
  const singkat = type === 'PERDA' ? 'Peraturan Daerah' : 'Peraturan Walikota';
  return {
    srcFile: file, slug, rancangan, tentangTeks: tentang, tentangSlug: fromSlug, mencabut,
    doc: {
      id: `${type === 'PERDA' ? 'perda' : 'perwali'}-${number}-${year}`,
      type, number, year: Number(year),
      title: '', // diisi setelah review
      date, dateUndang, dateBerlaku: dateUndang || date, place: 'Jayapura', source, subject: '',
      bidang: 'HUKUM ADMINISTRASI NEGARA', status: 'Berlaku', desc: '', abstrak, dasarHukum, catatan: '',
      pages, file: `dokumen/${type === 'PERDA' ? 'peraturan-daerah' : 'peraturan-walikota'}/${year}/${type === 'PERDA' ? 'perda' : 'perwali'}-${number}-${year}.pdf`,
      fileSize: fs.statSync(file).size, downloads: 0, arsipLama: true,
    },
    label, singkat,
  };
}

// ---------- main ----------
const files = fs.readdirSync(SRC).filter((f) => f.endsWith('.pdf') && !/-salinan-2\.pdf$/.test(f) && !/perpres/.test(f)).sort();
const parsed = files.map((f) => parseDoc(path.join(SRC, f))).filter(Boolean);
const OVERRIDE = fs.existsSync(new URL('./impor-arsip-lama.override.json', import.meta.url)) ? JSON.parse(fs.readFileSync(new URL('./impor-arsip-lama.override.json', import.meta.url))) : {};

for (const p of parsed) {
  const o = OVERRIDE[p.doc.id] || {};
  const tentang = o.tentang || p.tentangTeks || p.tentangSlug;
  const d = p.doc;
  d.title = `${p.label} Nomor ${d.number} Tahun ${d.year} tentang ${tentang}`;
  if (o.date) d.date = o.date;
  p.tglHilang = !d.date && !d.dateUndang;
  if (!d.date) d.date = d.dateUndang || `${d.year}-12-31`;
  if (!d.dateBerlaku) d.dateBerlaku = d.date;
  d.subject = o.subject || subjek(tentang);
  d.desc = `${p.singkat} ini mengatur tentang ${tentang}.` + (d.dateUndang ? ` Mulai berlaku ${fmtTgl(d.dateUndang)}.` : '');
  d.catatan = (p.rancangan ? 'Berkas yang tersedia berlabel RANCANGAN — ganti dengan salinan resmi yang telah diundangkan. ' : '') +
    (p.tglHilang ? 'Tanggal penetapan tidak tercantum pada berkas (ditampilkan 31 Desember sebagai perkiraan). ' : '') +
    'Berkas dari arsip produk hukum JDIH Kota Jayapura sebelumnya; metadata (tanggal, sumber, menimbang, dasar hukum) dibaca otomatis dari teks PDF dan perlu diverifikasi.';
  d.downloads = unduhan(d.id, d.year);
  p.tentang = tentang;
}

// gabung dengan data yang ada
const ctx = { window: {} }; vm.runInNewContext(fs.readFileSync(DATA, 'utf8'), ctx);
const existing = ctx.window.JDIH_DOCS.filter((d) => !d.arsipLama);
const ids = new Set(existing.map((d) => d.id));
const dupe = parsed.filter((p) => ids.has(p.doc.id));
if (dupe.length) console.log('BENTROK ID dengan data ada:', dupe.map((p) => p.doc.id));
const all = [...existing, ...parsed.filter((p) => !ids.has(p.doc.id)).map((p) => p.doc)];
const byKey = new Map(all.map((d) => [`${d.type}-${d.number}-${d.year}`, d]));
const nama = (d) => `${d.type === 'PERDA' ? 'Peraturan Daerah Kota Jayapura' : 'Peraturan Walikota Jayapura'} Nomor ${d.number} Tahun ${d.year}`;
const addRel = (d, s) => { d.relasi = d.relasi || []; if (!d.relasi.includes(s)) d.relasi.push(s); };

// relasi perubahan (dari judul) untuk semua dokumen yang punya berkas
const relLog = [];
for (const d of all) {
  if (d.contoh) continue;
  const r = d.title.match(/tentang Perubahan(?: \w+)? atas Peraturan (Daerah|Walikota)(?: Kota)?(?: Jayapura)? Nomor (\d+) Tahun (\d{4})/i);
  if (!r) continue;
  const tgt = byKey.get(`${/daerah/i.test(r[1]) ? 'PERDA' : 'PERWALI'}-${Number(r[2])}-${r[3]}`);
  if (!tgt) continue;
  addRel(d, `Mengubah ${nama(tgt)}`);
  addRel(tgt, `Diubah dengan ${nama(d)}`);
  if (tgt.status === 'Berlaku') tgt.status = 'Diubah';
  relLog.push(`${d.id} mengubah ${tgt.id}`);
}
// relasi pencabutan (dari teks ketentuan penutup) — dokumen lama + dokumen BPK yang punya PDF
const cabutSrc = parsed.map((p) => ({ d: byKey.get(`${p.doc.type}-${p.doc.number}-${p.doc.year}`), list: p.mencabut }));
for (const d of existing.filter((x) => x.file && !x.contoh)) {
  const flat = norm(sh('pdftotext', ['-enc', 'UTF-8', path.join(PROJ, d.file), '-']));
  const list = cariCabut(flat);
  cabutSrc.push({ d, list });
}
for (const { d, list } of cabutSrc) {
  for (const c of list) {
    const tgt = byKey.get(`${c.type}-${c.number}-${c.year}`);
    if (!tgt || tgt === d || tgt.contoh) continue;
    // abaikan bila yang "dicabut" justru lebih baru dari pencabutnya
    if (tgt.date > d.date) continue;
    if (c.tentang) { // nomor bisa ganda di sumber: cocokkan juga kata awal judul
      const k = (x) => x.toLowerCase().replace(/ijin/g, 'izin').replace(/[^a-z ]/g, ' ').split(/\s+/).filter((w) => w.length > 3).slice(0, 2).join(' ');
      const tt = tgt.title.replace(/^.*? tentang /, '');
      if (k(c.tentang) !== k(tt)) { relLog.push(`LEWATI ${d.id} -> ${tgt.id} (judul beda: ${c.tentang.slice(0, 50)})`); continue; }
    }
    if (c.partial) {
      addRel(d, `Mencabut sebagian ketentuan ${nama(tgt)}`);
      addRel(tgt, `Sebagian ketentuan dicabut dengan ${nama(d)}`);
      if (tgt.status === 'Berlaku') tgt.status = 'Diubah';
      relLog.push(`${d.id} mencabut SEBAGIAN ${tgt.id}`);
      continue;
    }
    addRel(d, `Mencabut ${nama(tgt)}`);
    addRel(tgt, `Dicabut dengan ${nama(d)}`);
    tgt.status = 'Dicabut';
    relLog.push(`${d.id} mencabut ${tgt.id}`);
  }
}

// ---------- laporan ----------
console.log(`Diurai: ${parsed.length} berkas`);
for (const p of parsed) {
  const d = p.doc;
  const flags = [!p.tentangTeks && 'JUDUL-DARI-NAMA', !d.dateUndang && 'TANPA-TGL-UNDANG', !tetOk(d) && 'TANPA-TGL-TETAP',
    !d.source && 'TANPA-SUMBER', !d.abstrak && 'TANPA-ABSTRAK', !d.dasarHukum.length && 'TANPA-DASAR', p.rancangan && 'RANCANGAN'].filter(Boolean);
  console.log(`${d.id.padEnd(16)} ${d.date} ${String(d.pages).padStart(3)}h dh=${String(d.dasarHukum.length).padStart(2)} ${d.source.padEnd(34)} ${flags.join(',')}\n    T: ${p.tentang}\n    S: ${p.tentangSlug}\n    subj: ${d.subject}`);
}
function tetOk(d) { return d.date && !d.date.endsWith('-12-31') || d.date === d.dateUndang; }
console.log('\nRELASI:\n' + relLog.join('\n'));

if (WRITE) {
  // salin PDF
  for (const p of parsed) {
    const dst = path.join(PROJ, p.doc.file);
    fs.mkdirSync(path.dirname(dst), { recursive: true });
    fs.copyFileSync(p.srcFile, dst);
  }
  // urutkan: per jenis (urutan kategori), lalu tanggal terbaru
  const relYear = (s) => { const m = s.match(/Nomor (\d+) Tahun (\d{4})/); return m ? Number(m[2]) * 1000 + Number(m[1]) : 0; };
  for (const d of all) if (d.relasi) d.relasi.sort((a, b) => relYear(a) - relYear(b));
  const ORDER = ['PERDA', 'PERWALI', 'KEPWALI', 'SE', 'MONO'];
  all.sort((a, b) => ORDER.indexOf(a.type) - ORDER.indexOf(b.type) || (b.date || '').localeCompare(a.date || '') || Number(b.number) - Number(a.number));
  const header = fs.readFileSync(DATA, 'utf8').split('window.JDIH_DOCS')[0];
  fs.writeFileSync(DATA, header + 'window.JDIH_DOCS = ' + JSON.stringify(all, null, 2) + ';\n');
  // (laporan per dokumen dicetak ke konsol)
  console.log(`\nDitulis: ${all.length} dokumen ke data-dokumen.js`);
}
