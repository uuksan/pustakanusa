<template>
  <div class="min-h-screen bg-stone-100 text-stone-900">
    <header class="bg-amber-900 text-amber-50 shadow">
      <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between gap-2 flex-wrap">
        <button @click="go('katalog')" class="text-xl font-bold tracking-wide">📚 PustakaNusa <span class="text-amber-300 text-sm font-normal">· Perpustakaan Digital</span></button>
        <nav class="flex gap-1 flex-wrap text-sm">
          <button v-for="v in navItems" :key="v.id" @click="go(v.id)" :class="btnNav(view === v.id)">{{ v.label }}</button>
          <button v-if="user?.role === 'admin'" @click="go('admin')" :class="btnNav(view === 'admin')">Admin</button>
        </nav>
        <div class="text-sm flex items-center gap-2">
          <span v-if="user">Halo, <b>{{ user.name }}</b> <span class="opacity-70">({{ user.role }})</span></span>
          <button v-if="user" @click="logout" class="bg-amber-700 hover:bg-amber-600 px-3 py-1 rounded">Keluar</button>
          <button v-else @click="go('auth')" class="bg-amber-700 hover:bg-amber-600 px-3 py-1 rounded">Masuk / Daftar</button>
        </div>
      </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-6">
      <div v-if="msg" class="mb-4 px-4 py-2 rounded bg-amber-100 border border-amber-300 text-amber-900">{{ msg }}</div>
      <div v-if="err" class="mb-4 px-4 py-2 rounded bg-red-100 border border-red-300 text-red-900">{{ err }}</div>

      <!-- AUTH -->
      <section v-if="view === 'auth'" class="max-w-md mx-auto bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-bold mb-4">{{ authMode === 'login' ? 'Masuk' : 'Daftar Akun' }}</h2>
        <form @submit.prevent="submitAuth" class="space-y-3">
          <input v-if="authMode === 'register'" v-model="authForm.name" placeholder="Nama" class="inp" required>
          <input v-model="authForm.email" type="email" placeholder="Email" class="inp" required>
          <input v-model="authForm.password" type="password" placeholder="Password (min. 6 karakter)" class="inp" required minlength="6">
          <button class="w-full bg-amber-800 hover:bg-amber-700 text-white py-2 rounded font-semibold">{{ authMode === 'login' ? 'Masuk' : 'Daftar' }}</button>
        </form>
        <button @click="authMode = authMode === 'login' ? 'register' : 'login'" class="text-sm text-amber-800 underline mt-3">
          {{ authMode === 'login' ? 'Belum punya akun? Daftar' : 'Sudah punya akun? Masuk' }}
        </button>
        <div class="mt-5 border-t pt-3 text-sm space-y-2">
          <p class="font-semibold">Akun demo:</p>
          <button @click="fillDemo('user@example.com', 'user123')" class="block w-full text-left bg-stone-100 hover:bg-stone-200 px-3 py-2 rounded">👤 user@example.com / user123</button>
          <button @click="fillDemo('admin@example.com', 'admin123')" class="block w-full text-left bg-stone-100 hover:bg-stone-200 px-3 py-2 rounded">🛡️ admin@example.com / admin123</button>
        </div>
      </section>

      <!-- KATALOG -->
      <section v-if="view === 'katalog'">
        <div class="flex gap-2 flex-wrap mb-4">
          <input v-model="search" @input="loadBooks" placeholder="🔍 Cari judul, penulis, sinopsis..." class="inp flex-1 min-w-52">
          <select v-model="filterCat" @change="loadBooks" class="inp w-44">
            <option value="">Semua kategori</option>
            <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
          </select>
          <select v-model="filterType" @change="loadBooks" class="inp w-36">
            <option value="">Semua tipe</option>
            <option value="buku">Buku</option>
            <option value="majalah">Majalah</option>
            <option value="koran">Koran</option>
          </select>
        </div>
        <p class="text-sm text-stone-500 mb-3">{{ books.length }} buku · Buku dipinjam 3 hari, majalah/koran 12 jam</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <article v-for="b in books" :key="b.id" class="bg-white rounded-xl shadow overflow-hidden flex flex-col">
            <div class="h-36 flex items-center justify-center text-white text-4xl font-bold" :style="{ background: 'linear-gradient(135deg,' + b.cover_color + ',#1f2937)' }">
              {{ initials(b.title) }}
            </div>
            <div class="p-4 flex-1 flex flex-col">
              <h3 class="font-bold leading-snug">{{ b.title }}</h3>
              <p class="text-sm text-stone-500">{{ b.author }}</p>
              <p class="text-sm mt-2 line-clamp-3 flex-1">{{ b.synopsis }}</p>
              <p class="text-xs mt-2 text-stone-500">{{ b.category }} · {{ b.type }} · Stok {{ b.stock }}/{{ b.total_stock }} · {{ b.duration_minutes >= 4320 ? '3 hari' : '12 jam' }}</p>
              <p v-if="b.has_file" class="mt-1"><span class="inline-block bg-emerald-100 text-emerald-800 text-xs font-semibold px-2 py-0.5 rounded">{{ b.file_type === 'epub' ? '📖 EPUB' : '📄 PDF' }}</span></p>
              <div class="flex gap-2 mt-3">
                <button @click="openDetail(b)" class="flex-1 bg-stone-200 hover:bg-stone-300 py-1.5 rounded text-sm">Detail</button>
                <button @click="borrow(b)" :disabled="!user || b.stock <= 0 || b.borrowed_by_me" class="flex-1 bg-amber-800 hover:bg-amber-700 disabled:opacity-40 text-white py-1.5 rounded text-sm">
                  {{ b.borrowed_by_me ? 'Dipinjam ✓' : 'Pinjam' }}
                </button>
                <button @click="toggleWish(b)" class="px-3 bg-rose-100 hover:bg-rose-200 rounded text-sm" :title="inWishlist(b.id) ? 'Hapus dari wishlist' : 'Tambah ke wishlist'">{{ inWishlist(b.id) ? '♥' : '♡' }}</button>
              </div>
            </div>
          </article>
        </div>
      </section>

      <!-- DETAIL -->
      <section v-if="view === 'detail' && detail" class="bg-white rounded-xl shadow p-6">
        <button @click="go('katalog')" class="text-sm text-amber-800 underline mb-3">← Kembali ke katalog</button>
        <div class="flex gap-5 flex-wrap">
          <div class="w-36 h-52 flex items-center justify-center text-white text-4xl font-bold rounded" :style="{ background: 'linear-gradient(135deg,' + detail.cover_color + ',#1f2937)' }">{{ initials(detail.title) }}</div>
          <div class="flex-1 min-w-64">
            <h2 class="text-2xl font-bold">{{ detail.title }}</h2>
            <p class="text-stone-500">{{ detail.author }}</p>
            <p class="mt-3">{{ detail.synopsis }}</p>
            <dl class="text-sm mt-4 space-y-1 text-stone-600">
              <div><b>Penerbit:</b> {{ detail.publisher }}</div>
              <div><b>ISBN:</b> {{ detail.isbn }}</div>
              <div><b>Kategori:</b> {{ detail.category }} · <b>Tipe:</b> {{ detail.type }}</div>
              <div><b>Stok:</b> {{ detail.stock }}/{{ detail.total_stock }} · <b>Durasi pinjam:</b> {{ detail.duration_minutes >= 4320 ? '3 hari (4320 menit)' : '12 jam (720 menit)' }}</div>
              <div v-if="detail.has_file"><b>File:</b> <span class="inline-block bg-emerald-100 text-emerald-800 text-xs font-semibold px-2 py-0.5 rounded">{{ detail.file_type === 'epub' ? '📖 EPUB' : '📄 PDF' }}</span> {{ detail.file_name }}</div>
            </dl>
            <div class="flex gap-2 mt-4 flex-wrap">
              <button @click="borrow(detail)" :disabled="!user || detail.stock <= 0 || detail.borrowed_by_me" class="bg-amber-800 hover:bg-amber-700 disabled:opacity-40 text-white px-4 py-2 rounded">Pinjam</button>
              <button @click="toggleWish(detail)" class="bg-rose-100 hover:bg-rose-200 px-4 py-2 rounded">{{ inWishlist(detail.id) ? '♥ Hapus dari wishlist' : '♡ Wishlist' }}</button>
              <button @click="readBook(detail)" class="bg-emerald-700 hover:bg-emerald-600 text-white px-4 py-2 rounded">Baca di aplikasi</button>
            </div>
          </div>
        </div>
      </section>

      <!-- READER -->
      <section v-if="view === 'reader' && reading" class="bg-white rounded-xl shadow p-6">
        <button @click="go('katalog')" class="text-sm text-amber-800 underline mb-3">← Kembali</button>
        <h2 class="text-2xl font-bold">{{ reading.title }}</h2>
        <p class="text-sm text-stone-500 mb-4">{{ reading.note }}</p>
        <div v-if="reading.fileUrl && reading.file_type === 'pdf'" class="mb-6">
          <iframe :src="reading.fileUrl" class="w-full rounded border" style="height: 70vh;" title="Pembaca PDF"></iframe>
          <p class="text-xs text-stone-500 mt-1">File PDF dibaca di dalam aplikasi — tidak diunduh ke perangkat.</p>
        </div>
        <div v-if="reading.file_type === 'epub'" class="mb-6">
          <div v-if="epubError" class="bg-amber-100 border border-amber-300 text-amber-900 px-4 py-2 rounded text-sm">{{ epubError }}</div>
          <div v-else>
            <div id="epub-viewer" class="w-full rounded border bg-white" style="height: 70vh;"></div>
            <div class="flex gap-2 mt-2">
              <button @click="epubPrev" class="bg-stone-200 hover:bg-stone-300 px-3 py-1.5 rounded text-sm">← Halaman sebelumnya</button>
              <button @click="epubNext" class="bg-stone-200 hover:bg-stone-300 px-3 py-1.5 rounded text-sm">Halaman berikutnya →</button>
            </div>
          </div>
        </div>
        <article v-for="ch in reading.content" :key="ch.chapter" class="mb-6">
          <h3 class="font-bold text-lg mb-1">{{ ch.chapter }}</h3>
          <p class="leading-relaxed">{{ ch.text }}</p>
        </article>
        <p v-if="!reading.content.length" class="text-stone-500">Tidak ada isi contoh untuk buku ini.</p>
      </section>

      <!-- RAK SAYA -->
      <section v-if="view === 'rak'">
        <h2 class="text-xl font-bold mb-4">Rak Saya — sedang dipinjam</h2>
        <p v-if="!myBorrows.length" class="text-stone-500">Belum ada pinjaman aktif. Pinjam buku dari katalog dulu.</p>
        <div v-for="l in myBorrows" :key="l.id" class="bg-white rounded-xl shadow p-4 mb-3 flex justify-between gap-3 flex-wrap">
          <div>
            <b>{{ l.book_title }}</b> <span class="text-sm text-stone-500">· {{ l.book_author }}</span>
            <p class="text-sm">Dipinjam: {{ fmt(l.borrowed_at) }} · Jatuh tempo: {{ fmt(l.due_at) }}</p>
          </div>
          <div class="flex gap-2">
            <button @click="readById(l.book_id)" class="bg-emerald-700 hover:bg-emerald-600 text-white px-3 py-1.5 rounded text-sm">Baca</button>
            <button @click="returnLoan(l.id)" class="bg-amber-800 hover:bg-amber-700 text-white px-3 py-1.5 rounded text-sm">Kembalikan</button>
          </div>
        </div>
      </section>

      <!-- WISHLIST -->
      <section v-if="view === 'wishlist'">
        <h2 class="text-xl font-bold mb-4">Wishlist</h2>
        <p v-if="!wishlist.length" class="text-stone-500">Wishlist masih kosong.</p>
        <div v-for="b in wishlist" :key="b.id" class="bg-white rounded-xl shadow p-4 mb-3 flex justify-between gap-3 flex-wrap">
          <div><b>{{ b.title }}</b> <span class="text-sm text-stone-500">· {{ b.author }} · Stok {{ b.stock }}</span></div>
          <div class="flex gap-2">
            <button @click="borrow(b)" class="bg-amber-800 hover:bg-amber-700 text-white px-3 py-1.5 rounded text-sm">Pinjam</button>
            <button @click="toggleWish(b)" class="bg-stone-200 hover:bg-stone-300 px-3 py-1.5 rounded text-sm">Hapus</button>
          </div>
        </div>
      </section>

      <!-- RIWAYAT -->
      <section v-if="view === 'riwayat'">
        <h2 class="text-xl font-bold mb-4">Riwayat Peminjaman</h2>
        <p v-if="!history.length" class="text-stone-500">Belum ada riwayat.</p>
        <div v-for="l in history" :key="l.id" class="bg-white rounded-xl shadow p-4 mb-3 text-sm">
          <b>{{ l.book_title }}</b> · {{ l.status === 'active' ? 'Masih dipinjam' : 'Dikembalikan' }}
          <span v-if="l.fine"> · Denda Rp {{ l.fine.toLocaleString('id-ID') }}</span><br>
          Dipinjam {{ fmt(l.borrowed_at) }} · Jatuh tempo {{ fmt(l.due_at) }}
          <span v-if="l.returned_at"> · Dikembalikan {{ fmt(l.returned_at) }}</span>
        </div>
      </section>

      <!-- ADMIN -->
      <section v-if="view === 'admin' && user?.role === 'admin'">
        <h2 class="text-xl font-bold mb-4">Panel Admin</h2>
        <div class="bg-white rounded-xl shadow p-5 mb-5">
          <h3 class="font-bold mb-3">{{ editBook ? 'Edit Buku #' + editBook.id : 'Tambah Buku' }}</h3>
          <form @submit.prevent="saveBook" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <input v-model="bookForm.title" placeholder="Judul *" class="inp" required>
            <input v-model="bookForm.author" placeholder="Penulis *" class="inp" required>
            <input v-model="bookForm.publisher" placeholder="Penerbit" class="inp">
            <input v-model="bookForm.isbn" placeholder="ISBN" class="inp">
            <input v-model="bookForm.category" placeholder="Kategori" class="inp">
            <select v-model="bookForm.type" class="inp"><option value="buku">Buku</option><option value="majalah">Majalah</option><option value="koran">Koran</option></select>
            <input v-model.number="bookForm.stock" type="number" min="0" placeholder="Stok" class="inp">
            <input v-model="bookForm.cover_color" placeholder="Warna cover (#rrggbb)" class="inp">
            <div class="sm:col-span-2">
              <label class="block text-sm font-semibold mb-1">File buku (PDF / EPUB, maks 50 MB)</label>
              <input ref="bookFileInput" type="file" accept=".pdf,.epub" @change="onBookFile" class="inp">
              <p v-if="editBook && editBook.has_file" class="text-xs text-stone-500 mt-1">File saat ini: <b>{{ editBook.file_name }}</b> ({{ editBook.file_type?.toUpperCase() }}) — file lama tetap dipakai kalau tidak upload baru.</p>
              <p v-else class="text-xs text-stone-500 mt-1">Tanpa file, buku hanya bisa dibaca lewat isi contoh.</p>
            </div>
            <textarea v-model="bookForm.synopsis" placeholder="Sinopsis" class="inp sm:col-span-2" rows="2"></textarea>
            <button class="bg-amber-800 hover:bg-amber-700 text-white py-2 rounded sm:col-span-2">{{ editBook ? 'Simpan Perubahan' : 'Tambah Buku' }}</button>
            <button v-if="editBook" type="button" @click="cancelEdit" class="bg-stone-200 py-2 rounded sm:col-span-2">Batal</button>
          </form>
        </div>
        <div class="bg-white rounded-xl shadow p-5 mb-5">
          <h3 class="font-bold mb-3">Semua Buku ({{ books.length }})</h3>
          <div v-for="b in books" :key="b.id" class="flex justify-between py-1.5 border-b last:border-0 text-sm gap-2 flex-wrap">
            <span><b>{{ b.title }}</b> · {{ b.author }} · stok {{ b.stock }}</span>
            <span class="flex gap-2"><button @click="startEdit(b)" class="text-amber-800 underline">Edit</button><button @click="deleteBook(b)" class="text-red-700 underline">Hapus</button></span>
          </div>
        </div>
        <div class="bg-white rounded-xl shadow p-5 mb-5">
          <h3 class="font-bold mb-3">Semua Peminjaman ({{ adminLoans.length }})</h3>
          <div v-for="l in adminLoans" :key="l.id" class="py-1.5 border-b last:border-0 text-sm">
            <b>{{ l.book_title }}</b> · {{ l.user_name }} ({{ l.user_email }}) · {{ l.status }} · jatuh tempo {{ fmt(l.due_at) }} <span v-if="l.fine">· denda Rp {{ l.fine.toLocaleString('id-ID') }}</span>
          </div>
        </div>
        <div class="bg-white rounded-xl shadow p-5">
          <h3 class="font-bold mb-3">Pengguna ({{ adminUsers.length }})</h3>
          <div v-for="u in adminUsers" :key="u.id" class="py-1 text-sm">{{ u.name }} · {{ u.email }} · {{ u.role }}</div>
        </div>
      </section>
    </main>

    <footer class="text-center text-xs text-stone-400 pb-6">PustakaNusa — perpustakaan digital · Laravel + Vue.js · Buku contoh domain publik &amp; orisinal</footer>
  </div>
</template>

<script setup>
import { ref, computed, nextTick, onMounted } from 'vue';

const token = ref(localStorage.getItem('elib_token') || '');
const user = ref(JSON.parse(localStorage.getItem('elib_user') || 'null'));
const view = ref('katalog');
const msg = ref('');
const err = ref('');
const books = ref([]);
const categories = ref([]);
const search = ref('');
const filterCat = ref('');
const filterType = ref('');
const detail = ref(null);
const reading = ref(null);
const myBorrows = ref([]);
const wishlist = ref([]);
const history = ref([]);
const adminLoans = ref([]);
const adminUsers = ref([]);
const authMode = ref('login');
const authForm = ref({ name: '', email: '', password: '' });
const editBook = ref(null);
const bookForm = ref({ title: '', author: '', publisher: '', isbn: '', category: 'Umum', type: 'buku', stock: 1, cover_color: '#3b6ea5', synopsis: '' });
const bookFile = ref(null);
const bookFileInput = ref(null);
const epubRendition = ref(null);
const epubError = ref('');
let epubScriptLoading = null;

const navItems = [
  { id: 'katalog', label: 'Katalog' },
  { id: 'rak', label: 'Rak Saya' },
  { id: 'wishlist', label: 'Wishlist' },
  { id: 'riwayat', label: 'Riwayat' },
];

function btnNav(active) {
  return 'px-3 py-1 rounded ' + (active ? 'bg-amber-700 font-semibold' : 'hover:bg-amber-800');
}
function initials(t) {
  return t.split(' ').filter(Boolean).slice(0, 2).map(w => w[0]).join('').toUpperCase();
}
function fmt(s) {
  return s ? new Date(s).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) : '-';
}
function inWishlist(id) {
  return wishlist.value.some(b => b.id === id);
}

async function api(path, opts = {}) {
  const isForm = opts.body instanceof FormData;
  const res = await fetch(path, {
    ...opts,
    headers: { ...(isForm ? {} : { 'Content-Type': 'application/json' }), 'Accept': 'application/json', ...(token.value ? { Authorization: 'Bearer ' + token.value } : {}), ...(opts.headers || {}) },
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || data.message || ('HTTP ' + res.status));
  return data;
}

/** Ambil file buku (PDF/EPUB) sebagai blob lewat token — dipakai viewer di aplikasi. */
async function fetchBookFile(id) {
  const res = await fetch('/api/books/' + id + '/file', {
    headers: { 'Accept': '*/*', ...(token.value ? { Authorization: 'Bearer ' + token.value } : {}) },
  });
  if (!res.ok) {
    const data = await res.json().catch(() => ({}));
    throw new Error(data.error || ('HTTP ' + res.status));
  }
  return await res.blob();
}

function setAuth(t, u) {
  token.value = t; user.value = u;
  localStorage.setItem('elib_token', t);
  localStorage.setItem('elib_user', JSON.stringify(u));
}
function logout() {
  api('/api/logout', { method: 'POST' }).catch(() => {});
  token.value = ''; user.value = null;
  localStorage.removeItem('elib_token'); localStorage.removeItem('elib_user');
  wishlist.value = []; myBorrows.value = []; history.value = [];
  go('katalog');
}
function fillDemo(email, password) {
  authMode.value = 'login';
  authForm.value = { name: '', email, password };
}
async function submitAuth() {
  err.value = ''; msg.value = '';
  try {
    const path = authMode.value === 'login' ? '/api/login' : '/api/register';
    const data = await api(path, { method: 'POST', body: JSON.stringify(authForm.value) });
    setAuth(data.token, data.user);
    msg.value = 'Selamat datang, ' + data.user.name + '!';
    await refreshUserData();
    go('katalog');
  } catch (e) { err.value = e.message; }
}

async function loadBooks() {
  const q = new URLSearchParams();
  if (search.value) q.set('search', search.value);
  if (filterCat.value) q.set('category', filterCat.value);
  if (filterType.value) q.set('type', filterType.value);
  const data = await api('/api/books?' + q.toString());
  books.value = data.books;
}
async function loadCategories() {
  const data = await api('/api/categories');
  categories.value = data.categories;
}
async function refreshUserData() {
  if (!user.value) return;
  try {
    wishlist.value = (await api('/api/wishlist')).wishlist;
    myBorrows.value = (await api('/api/my-borrows')).loans;
    history.value = (await api('/api/history')).loans;
  } catch (e) { /* abaikan bila token kedaluwarsa */ }
}
async function loadAdmin() {
  adminLoans.value = (await api('/api/admin/loans')).loans;
  adminUsers.value = (await api('/api/admin/users')).users;
}
function openDetail(b) { detail.value = b; view.value = 'detail'; }
async function borrow(b) {
  if (!user.value) { go('auth'); return; }
  err.value = ''; msg.value = '';
  try {
    const data = await api('/api/borrow', { method: 'POST', body: JSON.stringify({ book_id: b.id }) });
    msg.value = 'Berhasil meminjam "' + b.title + '" — jatuh tempo ' + fmt(data.loan.due_at) + '.';
    await loadBooks(); await refreshUserData();
    if (detail.value) detail.value = books.value.find(x => x.id === b.id) || detail.value;
  } catch (e) { err.value = e.message; }
}
async function returnLoan(id) {
  err.value = ''; msg.value = '';
  try {
    const data = await api('/api/return', { method: 'POST', body: JSON.stringify({ loan_id: id }) });
    msg.value = data.message;
    await loadBooks(); await refreshUserData();
  } catch (e) { err.value = e.message; }
}
async function toggleWish(b) {
  if (!user.value) { go('auth'); return; }
  err.value = '';
  try {
    if (inWishlist(b.id)) {
      await api('/api/wishlist/' + b.id, { method: 'DELETE' });
    } else {
      await api('/api/wishlist', { method: 'POST', body: JSON.stringify({ book_id: b.id }) });
    }
    await refreshUserData();
  } catch (e) { err.value = e.message; }
}
function revokeFileUrl() {
  if (reading.value?.fileUrl) URL.revokeObjectURL(reading.value.fileUrl);
  epubRendition.value = null;
}
async function loadEpubJs() {
  if (window.ePub) return;
  if (!epubScriptLoading) {
    epubScriptLoading = new Promise((resolve, reject) => {
      const s = document.createElement('script');
      s.src = 'https://cdn.jsdelivr.net/npm/epubjs@0.3.93/dist/epub.min.js';
      s.onload = resolve;
      s.onerror = () => reject(new Error('gagal memuat pustaka EPUB (perlu internet)'));
      document.head.appendChild(s);
    });
  }
  return epubScriptLoading;
}
async function openEpub(blob) {
  try {
    await loadEpubJs();
    const book = window.ePub(blob);
    await book.ready;
    const el = document.getElementById('epub-viewer');
    if (!el) return;
    epubRendition.value = book.renderTo(el, { width: '100%', height: '100%' });
    await epubRendition.value.display();
  } catch (e) {
    epubError.value = 'EPUB belum bisa dibuka di aplikasi: ' + e.message + '. Isi contoh di bawah tetap bisa dibaca.';
  }
}
function epubPrev() { epubRendition.value?.prev(); }
function epubNext() { epubRendition.value?.next(); }
async function readBook(b) {
  err.value = '';
  try {
    revokeFileUrl();
    epubError.value = '';
    const data = await api('/api/read/' + b.id);
    reading.value = data;
    view.value = 'reader';
    if (data.has_file) {
      const blob = await fetchBookFile(b.id);
      reading.value = { ...data, fileUrl: URL.createObjectURL(blob) };
      if (data.file_type === 'epub') {
        await nextTick();
        await openEpub(blob);
      }
    }
  } catch (e) { err.value = e.message; }
}
async function readById(id) {
  const b = books.value.find(x => x.id === id) || { id, title: '' };
  await readBook(b);
}
function resetBookFile() {
  bookFile.value = null;
  if (bookFileInput.value) bookFileInput.value.value = '';
}
function onBookFile(e) {
  const f = e.target.files?.[0] || null;
  if (f && !/\.pdf$/i.test(f.name) && !/\.epub$/i.test(f.name)) {
    err.value = 'Format file harus PDF atau EPUB.';
    e.target.value = '';
    bookFile.value = null;
    return;
  }
  if (f && f.size > 50 * 1024 * 1024) {
    err.value = 'Ukuran file maksimal 50 MB.';
    e.target.value = '';
    bookFile.value = null;
    return;
  }
  bookFile.value = f;
}
function startEdit(b) {
  editBook.value = b;
  resetBookFile();
  bookForm.value = { title: b.title, author: b.author, publisher: b.publisher, isbn: b.isbn, category: b.category, type: b.type, stock: b.stock, cover_color: b.cover_color, synopsis: b.synopsis };
}
function cancelEdit() {
  editBook.value = null;
  resetBookFile();
  bookForm.value = { title: '', author: '', publisher: '', isbn: '', category: 'Umum', type: 'buku', stock: 1, cover_color: '#3b6ea5', synopsis: '' };
}
async function saveBook() {
  err.value = ''; msg.value = '';
  try {
    if (bookFile.value) {
      const fd = new FormData();
      Object.entries(bookForm.value).forEach(([k, v]) => fd.append(k, v ?? ''));
      fd.append('book_file', bookFile.value);
      if (editBook.value) {
        fd.append('_method', 'PUT'); // multipart tidak bisa PUT langsung; Laravel membaca _method
        await api('/api/admin/books/' + editBook.value.id, { method: 'POST', body: fd });
        msg.value = 'Buku diperbarui (file baru di-upload).';
      } else {
        await api('/api/admin/books', { method: 'POST', body: fd });
        msg.value = 'Buku ditambahkan (dengan file).';
      }
    } else if (editBook.value) {
      await api('/api/admin/books/' + editBook.value.id, { method: 'PUT', body: JSON.stringify(bookForm.value) });
      msg.value = 'Buku diperbarui.';
    } else {
      await api('/api/admin/books', { method: 'POST', body: JSON.stringify(bookForm.value) });
      msg.value = 'Buku ditambahkan.';
    }
    cancelEdit();
    await loadBooks(); await loadAdmin();
  } catch (e) { err.value = e.message; }
}
async function deleteBook(b) {
  if (!confirm('Hapus buku "' + b.title + '"?')) return;
  err.value = '';
  try {
    await api('/api/admin/books/' + b.id, { method: 'DELETE' });
    msg.value = 'Buku dihapus.';
    await loadBooks(); await loadAdmin();
  } catch (e) { err.value = e.message; }
}
async function go(v) {
  if (view.value === 'reader' && v !== 'reader') revokeFileUrl();
  view.value = v; msg.value = ''; err.value = '';
  if (v === 'katalog') await loadBooks();
  if (v === 'rak' || v === 'wishlist' || v === 'riwayat') await refreshUserData();
  if (v === 'admin') { await loadBooks(); await loadAdmin(); }
}

onMounted(async () => {
  await loadCategories();
  await loadBooks();
  if (user.value) await refreshUserData();
});
</script>

<style>
.inp { width: 100%; border: 1px solid #d6d3d1; border-radius: 0.5rem; padding: 0.5rem 0.75rem; background: #fff; }
.inp:focus { outline: 2px solid #92400e; outline-offset: 0; }
.line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
</style>
