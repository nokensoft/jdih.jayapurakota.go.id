/* =====================================================================
 * Layout bersama halaman publik: topbar, header, navigasi kategori,
 * footer, dan toast. Dimuat SEBELUM Alpine (Alpine di-defer) supaya
 * atribut Alpine di dalam HTML yang disisipkan tetap aktif.
 *
 * Pemakaian di halaman:
 *   <div id="site-header" data-active="PERDA"></div>  ... konten ...
 *   <div id="site-footer"></div>
 *   <script src="assets/js/layout.js"></script>
 * ===================================================================== */
(function () {
  const db = JDIH.load();
  const s = db.settings;
  const e = JDIH.escapeHtml;
  const headerEl = document.getElementById('site-header');
  const footerEl = document.getElementById('site-footer');
  // Menu utama: Beranda, Profil, Produk Hukum (dropdown kategori), Usulan, Kontak.
  // Menu aktif ditentukan dari nama berkas halaman; kategori aktif dari ?kategori= atau data-active (halaman detail).
  let page = (location.pathname.split('/').pop() || 'index').toLowerCase();
  if (!page.includes('.')) page += '.html'; // server dengan URL bersih (mis. /tentang)
  const PAGE_MENU = { 'index.html': 'beranda', 'tentang.html': 'profil', 'dokumen.html': 'produk', 'detail.html': 'produk',
                      'usulan.html': 'usulan', 'kontak.html': 'kontak' };
  const activeMenu = PAGE_MENU[page] || (headerEl && headerEl.dataset.menu) || '';
  const activeCat = JDIH.param('kategori') || (headerEl && headerEl.dataset.active) || '';
  const tel = 'tel:' + (s.phone || '').replace(/[^0-9+]/g, '');
  const user = JDIH.currentUser();

  const MENU = [
    { id: 'beranda', label: 'Beranda', href: 'index.html' },
    { id: 'profil',  label: 'Profil',  href: 'tentang.html' },
    { id: 'produk',  label: 'Produk Hukum', href: 'dokumen.html', children: true },
    { id: 'usulan',  label: 'Usulan',  href: 'usulan.html' },
    { id: 'kontak',  label: 'Kontak',  href: 'kontak.html' },
  ];
  const catLink = (c) => `dokumen.html?kategori=${encodeURIComponent(c.code)}`;

  const desktopItem = (m) => {
    const on = m.id === activeMenu;
    if (!m.children) {
      return `<li><a href="${m.href}" class="block px-5 py-4 transition-colors ${on ? 'bg-navy-900' : 'hover:bg-navy-900'}"${on ? ' aria-current="page"' : ''}>${m.label}</a></li>`;
    }
    return `<li class="relative" x-data="{ dd: false }" @mouseenter="dd = true" @mouseleave="dd = false" @keydown.escape="dd = false" @click.outside="dd = false">
      <button type="button" @click="dd = true" :aria-expanded="dd" aria-haspopup="true"
              class="flex items-center gap-2 px-5 py-4 transition-colors ${on ? 'bg-navy-900' : 'hover:bg-navy-900'}" :class="dd && 'bg-navy-900'">
        ${m.label}<span class="text-xs transition-transform" :class="dd && 'rotate-180'"><i class="fa-solid fa-chevron-down"></i></span>
      </button>
      <div x-show="dd" x-cloak x-transition.origin.top.left class="absolute left-0 top-full w-64 bg-white text-slate-700 rounded-b-lg shadow-lg border border-slate-200 py-2 z-50">
        ${db.categories.map((c) => {
          const cur = on && c.code === activeCat;
          return `<a href="${catLink(c)}" class="flex items-center gap-3 px-4 py-2.5 font-semibold hover:bg-slate-50 hover:text-navy-700 ${cur ? 'text-navy-700 bg-slate-50' : ''}">
            <span class="w-1.5 h-1.5 rounded-full ${cur ? 'bg-orange-500' : 'bg-slate-300'}"></span>${e(c.name)}</a>`;
        }).join('')}
        <a href="dokumen.html" class="mt-1 flex items-center gap-3 px-4 pt-3 pb-2 border-t border-slate-100 text-sm font-bold text-navy-700 hover:underline">
          Semua Produk Hukum <i class="fa-solid fa-arrow-right text-xs"></i></a>
      </div>
    </li>`;
  };

  const mobileItem = (m) => {
    const on = m.id === activeMenu;
    if (!m.children) return `<li><a href="${m.href}" class="block px-3 py-3 rounded ${on ? 'bg-navy-900' : ''}">${m.label}</a></li>`;
    return `<li x-data="{ sub: ${on} }">
      <button type="button" @click="sub = !sub" :aria-expanded="sub" class="w-full flex items-center justify-between px-3 py-3 rounded ${on ? 'bg-navy-900' : ''}">
        ${m.label}<span class="text-xs transition-transform" :class="sub && 'rotate-180'"><i class="fa-solid fa-chevron-down"></i></span>
      </button>
      <ul x-show="sub" x-cloak class="ml-3 pl-3 border-l border-white/20 font-semibold">
        ${db.categories.map((c) => `<li><a href="${catLink(c)}" class="block px-3 py-2.5 rounded ${on && c.code === activeCat ? 'text-orange-400' : 'text-white/85'}">${e(c.name)}</a></li>`).join('')}
        <li><a href="dokumen.html" class="block px-3 py-2.5 rounded text-white/85">Semua Produk Hukum</a></li>
      </ul>
    </li>`;
  };

  if (headerEl) {
    headerEl.outerHTML = `
    <div x-data="{ mobileMenu: false }">
      <!-- TOPBAR -->
      <div class="bg-navy-950 text-white text-xs sm:text-sm">
        <div class="max-w-6xl mx-auto px-4 py-2.5 flex items-center justify-center sm:justify-between gap-4">
          <p class="hidden sm:block">Jaringan Dokumentasi dan Informasi Hukum</p>
          <div class="flex items-center gap-3">
            <a href="${tel}" class="hover:text-orange-400"><i class="fa-solid fa-phone text-orange-400 mr-1.5"></i>${e(s.phone)}</a>
            <span class="opacity-50 hidden md:inline">|</span>
            <a href="mailto:${e(s.email)}" class="hover:text-orange-400 hidden md:inline"><i class="fa-solid fa-envelope text-orange-400 mr-1.5"></i>${e(s.email)}</a>
            <span class="opacity-50">|</span>
            ${user
              ? `<a href="admin.html" class="hover:text-orange-400"><i class="fa-solid fa-gauge text-orange-400 mr-1.5"></i>Dasbor</a>`
              : `<a href="login.html" class="hover:text-orange-400"><i class="fa-solid fa-right-to-bracket text-orange-400 mr-1.5"></i>Masuk</a>`}
            <span class="opacity-50">|</span>
            <button type="button" onclick="JDIH_THEME.toggle()" class="hover:text-orange-400" title="Ganti mode terang/gelap" aria-label="Ganti mode terang/gelap">
              <span class="theme-icon-moon"><i class="fa-solid fa-moon text-orange-400"></i></span>
              <span class="theme-icon-sun"><i class="fa-solid fa-sun text-orange-400"></i></span>
            </button>
          </div>
        </div>
      </div>

      <!-- HEADER -->
      <header class="bg-white">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
          <a href="index.html" class="flex items-center gap-4 min-w-0">
            <img src="assets/kotajayapura-logo.png" alt="Logo Kota Jayapura" class="h-14 sm:h-16 w-auto">
            <span class="text-2xl sm:text-4xl font-extrabold tracking-tight text-navy-700">JDIH Kota Jayapura</span>
          </a>
          <button class="lg:hidden w-10 h-10 shrink-0 rounded border border-slate-200 text-navy-700 grid place-items-center"
                  @click="mobileMenu=!mobileMenu; $dispatch('toggle-menu')" aria-label="Menu">
            <span x-show="!mobileMenu"><i class="fa-solid fa-bars"></i></span>
            <span x-show="mobileMenu" x-cloak><i class="fa-solid fa-xmark"></i></span>
          </button>
        </div>
      </header>
    </div>

    <!-- NAVIGASI UTAMA -->
    <nav class="sticky top-0 z-40 bg-navy-700 text-white shadow" x-data="{ open: false }"
         @toggle-menu.window="open = !open">
      <div class="max-w-6xl mx-auto px-4">
        <ul class="hidden lg:flex font-bold text-[15px]">${MENU.map(desktopItem).join('')}</ul>
        <ul x-show="open" x-cloak x-transition class="lg:hidden flex flex-col py-2 font-bold">${MENU.map(mobileItem).join('')}</ul>
      </div>
    </nav>`;
  }

  if (footerEl) {
    footerEl.outerHTML = `
    <footer class="bg-footer text-slate-300 mt-8">
      <div class="max-w-6xl mx-auto px-4 pt-14 pb-8">
        <div class="grid md:grid-cols-4 gap-10">
          <div class="md:col-span-2">
            <div class="flex items-center gap-3">
              <img src="assets/kotajayapura-logo.png" alt="" class="h-10 w-auto">
              <h4 class="text-lg font-extrabold text-white">JDIH Kota Jayapura</h4>
            </div>
            <p class="mt-4 max-w-md leading-relaxed">
              Jaringan Dokumentasi dan Informasi Hukum Pemerintah Kota Jayapura. Wadah pendayagunaan bersama atas dokumen
              peraturan perundang-undangan yang ditata dan diintegrasikan secara sistematis.
            </p>
          </div>
          <div>
            <h4 class="text-lg font-extrabold text-white">Tautan Cepat</h4>
            <ul class="mt-4 space-y-2.5 text-sm">
              <li><a href="dokumen.html" class="hover:text-orange-400">Semua Produk Hukum</a></li>
              <li><a href="usulan.html" class="hover:text-orange-400">Usulan Produk Hukum OPD</a></li>
              <li><a href="tentang.html" class="hover:text-orange-400">Profil JDIH</a></li>
              <li><a href="tentang.html#faq" class="hover:text-orange-400">Bantuan / FAQ</a></li>
              <li><a href="login.html" class="hover:text-orange-400">Login Petugas &amp; OPD</a></li>
            </ul>
          </div>
          <div>
            <h4 class="text-lg font-extrabold text-white">Kontak Kami</h4>
            <ul class="mt-4 space-y-3 text-sm">
              <li class="flex items-center gap-3">
                <span class="w-8 h-8 shrink-0 rounded-full bg-white/10 text-orange-400 grid place-items-center"><i class="fa-solid fa-location-dot"></i></span>
                ${e(s.address)}
              </li>
              <li class="flex items-center gap-3">
                <span class="w-8 h-8 shrink-0 rounded-full bg-white/10 text-orange-400 grid place-items-center"><i class="fa-solid fa-phone"></i></span>
                <a href="${tel}" class="hover:text-orange-400">${e(s.phone)}</a>
              </li>
              <li class="flex items-center gap-3">
                <span class="w-8 h-8 shrink-0 rounded-full bg-white/10 text-orange-400 grid place-items-center"><i class="fa-solid fa-envelope"></i></span>
                <a href="mailto:${e(s.email)}" class="hover:text-orange-400 break-all">${e(s.email)}</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="mt-12 pt-6 border-t border-slate-600 text-center text-sm space-y-2">
          <p class="flex flex-wrap justify-center gap-x-5 gap-y-1 pb-2">
            <a href="prasyarat.html" class="hover:text-orange-400">Prasyarat Penggunaan</a>
            <a href="privasi.html" class="hover:text-orange-400">Kebijakan Privasi</a>
            <a href="status.html" class="hover:text-orange-400 inline-flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-emerald-400"></span>Status Sistem
            </a>
          </p>
          <p>&copy; ${new Date().getFullYear()} JDIH Pemerintah Kota Jayapura. All rights reserved.</p>
          <p class="flex items-center justify-center gap-1.5 text-slate-400">
            Powered by
            <a href="https://nokensoft.com" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-bold text-slate-300 hover:text-orange-400">
              <img src="assets/nokensoft-logo.png" alt="Logo Nokensoft" class="h-5 w-auto">Nokensoft.com
            </a>
          </p>
        </div>
      </div>
    </footer>

    <!-- TOAST -->
    <div x-data="{ show:false, msg:'', t:null }"
         @toast.window="msg=$event.detail; show=true; clearTimeout(t); t=setTimeout(()=>show=false, 3500)"
         x-show="show" x-cloak x-transition
         class="fixed bottom-5 left-1/2 -translate-x-1/2 z-50 bg-slate-900 text-white text-sm px-5 py-3 rounded-lg shadow-lg max-w-[90vw]"
         x-text="msg"></div>`;
  }

  // Unduh: tambah hitungan unduhan; berkas asli diunduh, dokumen contoh hanya disimulasikan
  window.JDIH.download = function (id) {
    const d = JDIH.load();
    const doc = d.docs.find((x) => x.id === id);
    if (!doc) return 0;
    doc.downloads = (doc.downloads || 0) + 1;
    JDIH.save(d);
    if (doc.file && /^dokumen\//.test(doc.file)) {
      // target _blank: di server web berkas terunduh; saat dibuka via file:// browser membukanya di tab baru
      const a = Object.assign(document.createElement('a'), { href: doc.file, download: doc.file.split('/').pop(), target: '_blank', rel: 'noopener' });
      document.body.appendChild(a); a.click(); a.remove();
      window.dispatchEvent(new CustomEvent('toast', { detail: `Mengunduh ${doc.file.split('/').pop()}` }));
    } else {
      window.dispatchEvent(new CustomEvent('toast', { detail: 'Berkas belum tersedia — dokumen ini masih contoh (simulasi).' }));
    }
    return doc.downloads;
  };
})();
