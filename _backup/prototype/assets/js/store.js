/* =====================================================================
 * JDIH Kota Jayapura — penyimpanan data prototype
 * ---------------------------------------------------------------------
 * Semua data (kategori, dokumen, pengaturan kontak) disimpan di
 * localStorage browser sehingga perubahan dari dasbor admin langsung
 * terlihat di halaman publik. Ini SIMULASI — belum ada backend/database.
 * Data kontak berasal dari situs lama dan masih placeholder.
 * ===================================================================== */
(function () {
  const DB_KEY   = 'jdih_db_v4'; // v4: + 91 Perda/Perwali arsip JDIH lama (2011–2025) (naikkan versi bila struktur seed berubah)
  const AUTH_KEY = 'jdih_auth_v1';

  // Peran pengguna: admin = semua menu; operator = Bagian Hukum (dokumen, verifikasi usulan, pesan);
  // opd = akun Organisasi Perangkat Daerah terdaftar (mengajukan draf produk hukum instansinya)
  const ROLES = {
    admin:    { label: 'Admin',    desc: 'Akses penuh: dokumen, usulan, OPD, kategori, pengguna, pengaturan' },
    operator: { label: 'Operator', desc: 'Bagian Hukum: kelola dokumen, verifikasi usulan OPD, pesan masuk' },
    opd:      { label: 'OPD',      desc: 'Mengajukan dan memantau usulan draf produk hukum instansinya' },
  };

  // Daftar OPD terdaftar (contoh untuk simulasi — konfirmasi daftar resmi ke Bagian Hukum Setda)
  const SEED_OPDS = [
    { id: 'opd-setda',    code: 'SETDA',    name: 'Sekretariat Daerah' },
    { id: 'opd-disdik',   code: 'DISDIK',   name: 'Dinas Pendidikan' },
    { id: 'opd-dinkes',   code: 'DINKES',   name: 'Dinas Kesehatan' },
    { id: 'opd-dpupr',    code: 'DPUPR',    name: 'Dinas Pekerjaan Umum dan Penataan Ruang' },
    { id: 'opd-dishub',   code: 'DISHUB',   name: 'Dinas Perhubungan' },
    { id: 'opd-dlhk',     code: 'DLHK',     name: 'Dinas Lingkungan Hidup dan Kebersihan' },
    { id: 'opd-dukcapil', code: 'DUKCAPIL', name: 'Dinas Kependudukan dan Pencatatan Sipil' },
    { id: 'opd-dinsos',   code: 'DINSOS',   name: 'Dinas Sosial' },
    { id: 'opd-bappeda',  code: 'BAPPEDA',  name: 'Badan Perencanaan Pembangunan Daerah' },
    { id: 'opd-bapenda',  code: 'BAPENDA',  name: 'Badan Pendapatan Daerah' },
    { id: 'opd-bpkad',    code: 'BPKAD',    name: 'Badan Pengelolaan Keuangan dan Aset Daerah' },
    { id: 'opd-satpolpp', code: 'SATPOLPP', name: 'Satuan Polisi Pamong Praja' },
  ];

  // Akun simulasi (prototype saja — kata sandi disimpan apa adanya di browser, JANGAN dipakai di produksi)
  const SEED_USERS = [
    { id: 'u-admin',    name: 'Administrator JDIH',    username: 'admin',    password: 'jdih2026',     role: 'admin',    active: true },
    { id: 'u-operator', name: 'Operator Bagian Hukum', username: 'operator', password: 'operator2026', role: 'operator', active: true },
    { id: 'u-dinkes',   name: 'Admin Dinas Kesehatan', username: 'dinkes',   password: 'opd2026',      role: 'opd', opdId: 'opd-dinkes',  active: true },
    { id: 'u-bapenda',  name: 'Admin Bapenda',         username: 'bapenda',  password: 'opd2026',      role: 'opd', opdId: 'opd-bapenda', active: true },
    { id: 'u-dlhk',     name: 'Admin DLHK',            username: 'dlhk',     password: 'opd2026',      role: 'opd', opdId: 'opd-dlhk',    active: true },
  ];

  // Alur usulan draf produk hukum dari OPD
  const USULAN_STATUSES = ['Draf', 'Diajukan', 'Dalam Pembahasan', 'Perlu Revisi', 'Ditetapkan', 'Ditolak'];
  const USULAN_STATUS_INFO = {
    'Draf':             { cls: 'bg-slate-100 text-slate-600',    icon: 'fa-solid fa-pen-ruler',    desc: 'Disusun OPD, belum diajukan' },
    'Diajukan':         { cls: 'bg-brand-50 text-navy-700',      icon: 'fa-solid fa-paper-plane',  desc: 'Menunggu verifikasi Bagian Hukum' },
    'Dalam Pembahasan': { cls: 'bg-amber-50 text-amber-700',     icon: 'fa-solid fa-comments',     desc: 'Sedang dibahas dan diharmonisasi' },
    'Perlu Revisi':     { cls: 'bg-orange-50 text-orange-600',   icon: 'fa-solid fa-rotate',       desc: 'Dikembalikan ke OPD untuk diperbaiki' },
    'Ditetapkan':       { cls: 'bg-emerald-50 text-emerald-700', icon: 'fa-solid fa-circle-check', desc: 'Telah ditetapkan menjadi produk hukum' },
    'Ditolak':          { cls: 'bg-red-50 text-red-700',         icon: 'fa-solid fa-circle-xmark', desc: 'Tidak dilanjutkan' },
  };

  // Usulan contoh (fiktif, untuk simulasi alur)
  const h = (at, status, by, note) => ({ at, status, by, note: note || '' });
  const SEED_USULAN = [
    { id: 'usl-1', no: 'USL-2026-001', opdId: 'opd-dinkes', type: 'PERDA', contoh: true,
      title: 'Rancangan Peraturan Daerah tentang Penyelenggaraan Kesehatan Ibu, Bayi, dan Anak',
      desc: 'Menindaklanjuti tingginya angka kematian ibu dan bayi, diperlukan payung hukum daerah untuk layanan kesehatan ibu, bayi, dan anak yang terpadu di puskesmas dan rumah sakit.',
      file: 'ranperda-kia-dinkes-v2.docx', createdAt: '2026-08-04', updatedAt: '2026-10-21', docId: '',
      history: [h('2026-08-04T09:10', 'Draf', 'Admin Dinas Kesehatan'), h('2026-08-11T10:02', 'Diajukan', 'Admin Dinas Kesehatan'),
                h('2026-08-20T14:30', 'Perlu Revisi', 'Operator Bagian Hukum', 'Lengkapi naskah akademik dan sesuaikan konsiderans dengan UU 17/2023 tentang Kesehatan.'),
                h('2026-09-15T08:45', 'Diajukan', 'Admin Dinas Kesehatan', 'Naskah akademik sudah dilampirkan.'),
                h('2026-10-21T13:00', 'Dalam Pembahasan', 'Operator Bagian Hukum', 'Masuk tahap harmonisasi bersama Kanwil Kementerian Hukum.')] },
    { id: 'usl-2', no: 'USL-2026-002', opdId: 'opd-bapenda', type: 'PERWALI', contoh: true,
      title: 'Rancangan Peraturan Walikota tentang Tata Cara Pemungutan Pajak Barang dan Jasa Tertentu secara Elektronik',
      desc: 'Pengaturan teknis pemungutan PBJT melalui kanal pembayaran elektronik (QRIS, virtual account) untuk meningkatkan kepatuhan wajib pajak.',
      file: 'ranperwali-pbjt-elektronik.docx', createdAt: '2026-09-02', updatedAt: '2026-11-18', docId: '',
      history: [h('2026-09-02T11:20', 'Draf', 'Admin Bapenda'), h('2026-09-09T09:00', 'Diajukan', 'Admin Bapenda'),
                h('2026-11-18T15:10', 'Dalam Pembahasan', 'Operator Bagian Hukum', 'Dijadwalkan rapat pembahasan bersama BPKAD.')] },
    { id: 'usl-3', no: 'USL-2026-003', opdId: 'opd-dlhk', type: 'PERWALI', contoh: true,
      title: 'Rancangan Peraturan Walikota tentang Pengurangan Penggunaan Kantong Plastik Sekali Pakai',
      desc: 'Pembatasan kantong plastik sekali pakai di pusat perbelanjaan, toko modern, dan pasar rakyat secara bertahap.',
      file: 'ranperwali-plastik-dlhk.pdf', createdAt: '2026-10-06', updatedAt: '2026-11-24', docId: '',
      history: [h('2026-10-06T08:30', 'Draf', 'Admin DLHK'), h('2026-10-13T10:15', 'Diajukan', 'Admin DLHK'),
                h('2026-11-24T09:40', 'Perlu Revisi', 'Operator Bagian Hukum', 'Tambahkan ketentuan masa transisi dan sanksi administratif yang berjenjang.')] },
    { id: 'usl-4', no: 'USL-2026-004', opdId: 'opd-dinkes', type: 'KEPWALI', contoh: true,
      title: 'Rancangan Keputusan Walikota tentang Pembentukan Tim Percepatan Penurunan Stunting Tahun 2027',
      desc: 'Pembentukan tim lintas OPD untuk koordinasi program percepatan penurunan stunting.',
      file: 'rankepwali-tim-stunting-2027.docx', createdAt: '2026-11-20', updatedAt: '2026-11-25', docId: '',
      history: [h('2026-11-20T13:05', 'Draf', 'Admin Dinas Kesehatan'), h('2026-11-25T08:20', 'Diajukan', 'Admin Dinas Kesehatan')] },
    { id: 'usl-5', no: 'USL-2026-005', opdId: 'opd-bapenda', type: 'SE', contoh: true,
      title: 'Rancangan Surat Edaran tentang Penghapusan Denda Pajak Bumi dan Bangunan Tahun 2026',
      desc: 'Imbauan kepada wajib pajak terkait program penghapusan sanksi administratif PBB-P2.',
      file: 'ranse-penghapusan-denda-pbb.docx', createdAt: '2026-06-10', updatedAt: '2026-07-01', docId: '',
      history: [h('2026-06-10T10:00', 'Draf', 'Admin Bapenda'), h('2026-06-12T09:30', 'Diajukan', 'Admin Bapenda'),
                h('2026-06-20T11:00', 'Dalam Pembahasan', 'Operator Bagian Hukum'),
                h('2026-07-01T14:00', 'Ditetapkan', 'Operator Bagian Hukum', 'Ditetapkan dan diedarkan kepada seluruh distrik dan kelurahan.')] },
    { id: 'usl-6', no: 'USL-2026-006', opdId: 'opd-dlhk', type: 'KEPWALI', contoh: true,
      title: 'Rancangan Keputusan Walikota tentang Penetapan Lokasi TPS Sementara Distrik Abepura',
      desc: 'Penetapan lokasi tempat penampungan sementara sampah di Distrik Abepura.',
      file: 'rankepwali-tps-abepura.pdf', createdAt: '2026-05-14', updatedAt: '2026-06-02', docId: '',
      history: [h('2026-05-14T09:00', 'Draf', 'Admin DLHK'), h('2026-05-15T10:00', 'Diajukan', 'Admin DLHK'),
                h('2026-06-02T13:30', 'Ditolak', 'Operator Bagian Hukum', 'Lokasi sudah diatur dalam Keputusan Walikota yang berlaku; cukup diusulkan perubahan lampiran.')] },
    { id: 'usl-7', no: '', opdId: 'opd-dlhk', type: 'PERDA', contoh: true,
      title: 'Rancangan Peraturan Daerah tentang Pengelolaan Sampah Berbasis Masyarakat',
      desc: 'Masih disusun: pengaturan bank sampah, TPS3R, dan peran serta masyarakat.',
      file: '', createdAt: '2026-11-26', updatedAt: '2026-11-26', docId: '',
      history: [h('2026-11-26T10:30', 'Draf', 'Admin DLHK')] },
  ];
  SEED_USULAN.forEach((u) => { u.status = u.history[u.history.length - 1].status; }); // status = riwayat terakhir

  const SEED = {
    settings: {
      phone:   '(0967) 123456',
      email:   'jdih@jayapurakota.go.id',
      address: 'Jl. Raya Abepura, Jayapura',
    },
    categories: [
      { code: 'PERDA',   name: 'Peraturan Daerah' },
      { code: 'PERWALI', name: 'Peraturan Walikota' },
      { code: 'KEPWALI', name: 'Keputusan Walikota' },
      { code: 'SE',      name: 'Surat Edaran' },
      { code: 'MONO',    name: 'Monografi Hukum' },
    ],
    // Dokumen: lihat assets/js/data-dokumen.js (Perda & Perwali asli dari JDIH BPK + contoh)
    docs: window.JDIH_DOCS || [],
    users: SEED_USERS,
    opds: SEED_OPDS,
    usulan: SEED_USULAN,
    messages: [ // pesan dari halaman Kontak (contoh)
      { id: 'm-1', name: 'Yohanes Wenda', email: 'yohanes.w@example.com', subject: 'Permintaan salinan Perda',
        message: 'Selamat siang, saya membutuhkan salinan Perda tentang retribusi daerah untuk keperluan penelitian. Apakah tersedia versi terbaru?',
        at: '2026-11-25T10:14', read: false },
    ],
  };

  const STATUSES = ['Berlaku', 'Diubah', 'Dicabut'];
  const MONTHS = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

  const clone = (o) => JSON.parse(JSON.stringify(o));
  let memoryDb = null; // cadangan bila localStorage diblokir

  function load() {
    try {
      const raw = localStorage.getItem(DB_KEY);
      if (raw) {
        const db = JSON.parse(raw);
        // migrasi data lama yang belum punya bagian tertentu
        ['users', 'opds', 'usulan', 'messages'].forEach((k) => { if (!Array.isArray(db[k])) db[k] = clone(SEED[k]); });
        return db;
      }
    } catch (e) { /* abaikan, pakai data contoh */ }
    return memoryDb ? clone(memoryDb) : clone(SEED);
  }

  function save(db) {
    memoryDb = clone(db);
    try { localStorage.setItem(DB_KEY, JSON.stringify(db)); return true; }
    catch (e) { return false; }
  }

  function reset() {
    memoryDb = null;
    try { localStorage.removeItem(DB_KEY); } catch (e) {}
    return clone(SEED);
  }

  // ---------- Otentikasi simulasi ----------
  // Hasil: { user } jika berhasil, { error } jika gagal
  function login(username, password) {
    const u = load().users.find((x) => x.username.toLowerCase() === username.trim().toLowerCase());
    if (!u || u.password !== password) return { error: 'Nama pengguna atau kata sandi salah.' };
    if (!u.active) return { error: 'Akun ini dinonaktifkan. Hubungi admin.' };
    const session = { id: u.id, at: new Date().toISOString() };
    try { localStorage.setItem(AUTH_KEY, JSON.stringify(session)); } catch (e) {}
    return { user: u };
  }
  function logout() { try { localStorage.removeItem(AUTH_KEY); } catch (e) {} }
  // Sesi selalu dicocokkan ke daftar pengguna: akun yang dihapus/dinonaktifkan otomatis keluar
  function currentUser() {
    let s = null;
    try { s = JSON.parse(localStorage.getItem(AUTH_KEY)); } catch (e) {}
    if (!s || !s.id) return null;
    const u = load().users.find((x) => x.id === s.id && x.active);
    if (!u) { logout(); return null; }
    const opd = u.role === 'opd' ? (load().opds || []).find((o) => o.id === u.opdId) : null;
    return { id: u.id, name: u.name, username: u.username, role: u.role, roleLabel: (ROLES[u.role] || {}).label || u.role,
             opdId: opd ? opd.id : '', opdName: opd ? opd.name : '', loginAt: s.at };
  }

  // ---------- Utilitas ----------
  function formatDate(iso) {
    if (!iso) return '-';
    const [y, m, d] = iso.split('-').map(Number);
    return `${String(d).padStart(2, '0')} ${MONTHS[m - 1]} ${y}`;
  }
  const formatSize = (b) => !b ? '-' : b < 1048576 ? Math.round(b / 1024) + ' KB' : (b / 1048576).toFixed(1).replace('.', ',') + ' MB';
  const formatNumber = (n) => Number(n || 0).toLocaleString('id-ID');
  const param = (name) => new URLSearchParams(location.search).get(name);
  const byDateDesc = (a, b) => (b.date || '').localeCompare(a.date || '');
  const formatDateTime = (iso) => !iso ? '-' : formatDate(iso.slice(0, 10)) + (iso.length > 10 ? ', ' + iso.slice(11, 16) + ' WIT' : '');
  // Waktu sekarang di WIT (UTC+9), format 'YYYY-MM-DDTHH:MM'
  const nowWit = () => new Date(Date.now() + 9 * 3600e3).toISOString().slice(0, 16);
  // Nomor registrasi usulan berikutnya: USL-<tahun>-<urut 3 digit>
  function nextUsulanNo(list) {
    const y = nowWit().slice(0, 4);
    const max = list.reduce((n, u) => { const m = /^USL-(\d{4})-(\d+)$/.exec(u.no || ''); return m && m[1] === y ? Math.max(n, +m[2]) : n; }, 0);
    return `USL-${y}-${String(max + 1).padStart(3, '0')}`;
  }
  const uid = () => 'd' + Date.now().toString(36) + Math.random().toString(36).slice(2, 6);
  // Daftar tombol paginasi: selalu halaman 1 & terakhir, halaman di sekitar halaman aktif, sisanya '…'
  // contoh (total 10): hal.1 -> 1 2 3 4 … 10 · hal.6 -> 1 … 5 6 7 … 10 · hal.10 -> 1 … 7 8 9 10
  function pageList(current, total) {
    if (total <= 5) return Array.from({ length: total }, (_, i) => i + 1);
    if (current <= 3) return [1, 2, 3, 4, '…', total];
    if (current >= total - 2) return [1, '…', total - 3, total - 2, total - 1, total];
    return [1, '…', current - 1, current, current + 1, '…', total];
  }
  const escapeHtml = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));

  window.JDIH = {
    load, save, reset, login, logout, currentUser,
    formatDate, formatDateTime, formatNumber, formatSize, param, byDateDesc, uid, escapeHtml, pageList, nowWit, nextUsulanNo,
    STATUSES, ROLES, USULAN_STATUSES, USULAN_STATUS_INFO,
    // Kredensial simulasi untuk tombol "isi otomatis" di halaman login (satu akun per peran)
    DEMO_USERS: Object.keys(ROLES).map((r) => SEED_USERS.find((u) => u.role === r))
      .map((u) => ({ role: u.role, label: ROLES[u.role].label, username: u.username, password: u.password })),
  };
})();
