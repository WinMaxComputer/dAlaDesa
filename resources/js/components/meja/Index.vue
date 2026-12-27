<template>
  <div class="card-body">
    <status-login></status-login>

    <section class="content-header meja-header">
      <div>
        <p class="meja-eyebrow">OPERASIONAL RESTORAN</p>
        <h1>Daftar Meja</h1>
        <p class="meja-subtitle">Pantau status dan kelola pesanan meja.</p>
      </div>
      <router-link :to="{ name: 'createMeja' }" class="btn btn-success meja-add">
        <i class="fa fa-plus" aria-hidden="true"></i> Tambah Meja
      </router-link>
    </section>

    <section class="content meja-content">
      <div class="meja-summary" aria-label="Ringkasan meja">
        <div class="meja-stat">
          <span class="meja-stat-icon"><i class="fa fa-th-large" aria-hidden="true"></i></span>
          <div><span class="meja-stat-label">Total meja</span><strong>{{ tablesLoaded ? posts.length : '-' }}</strong></div>
        </div>
        <div class="meja-stat">
          <span class="meja-stat-icon meja-stat-free"><i class="fa fa-check-circle" aria-hidden="true"></i></span>
          <div><span class="meja-stat-label">Meja kosong</span><strong>{{ tablesLoaded ? emptyCount : '-' }}</strong></div>
        </div>
        <div class="meja-stat">
          <span class="meja-stat-icon meja-stat-busy"><i class="fa fa-users" aria-hidden="true"></i></span>
          <div><span class="meja-stat-label">Meja terisi</span><strong>{{ tablesLoaded ? posts.length - emptyCount : '-' }}</strong></div>
        </div>
      </div>

      <div class="meja-toolbar">
        <div class="meja-filters" aria-label="Filter status meja">
          <button v-for="filter in tableFilters" :key="filter.value" type="button"
            :class="{ 'is-active': tableFilter === filter.value }"
            :aria-pressed="tableFilter === filter.value" @click="tableFilter = filter.value">
            {{ filter.label }}
          </button>
        </div>
        <div class="meja-search">
          <label for="tableSearch" class="sr-only">Cari nomor meja</label>
          <i class="fa fa-search" aria-hidden="true"></i>
          <input id="tableSearch" v-model.trim="tableSearch" type="search" class="form-control" placeholder="Cari nomor meja">
        </div>
      </div>

      <p v-if="tablesLoaded && filteredPosts.length === 0" class="meja-empty">
        {{ posts.length ? 'Tidak ada meja yang sesuai dengan pencarian atau filter.' : 'Belum ada meja.' }}
      </p>
      <div class="meja-grid">
        <article v-for="post in filteredPosts" :key="post.id" class="meja-card"
          :class="post.status === '0' ? 'is-free' : 'is-busy'">
          <div class="meja-card-top">
            <span class="meja-card-label">MEJA</span>
            <span class="meja-status" :class="post.status === '0' ? 'is-free' : 'is-busy'">
              <span class="meja-status-dot" aria-hidden="true"></span>
              {{ post.status === '0' ? 'Kosong' : 'Terisi' }}
            </span>
          </div>
          <h2>{{ post.noMeja }}</h2>
          <p class="meja-pax"><i class="fa fa-user" aria-hidden="true"></i> {{ post.paxMeja }} pax</p>
          <div class="meja-card-actions">
            <template v-if="post.status === '0'">
              <button type="button" class="btn btn-success meja-primary-action" @click="openCheckIn(post.id)">
                Cek In <i class="fa fa-arrow-right" aria-hidden="true"></i>
              </button>
              <router-link :to="{ name: 'editMeja', params: { id: post.id } }" class="btn btn-primary">Edit</router-link>
            </template>
            <template v-else>
              <router-link :to="{ name: 'detailMeja', params: { id: post.id } }" class="btn btn-primary meja-primary-action">
                Lihat Pesanan <i class="fa fa-arrow-right" aria-hidden="true"></i>
              </router-link>
              <button type="button" class="btn btn-danger" @click="CancelCekIn(post.id)">
                Cancel
              </button>
            </template>
            </div>
        </article>
      </div>
    </section>

    <div v-if="showModalCekin">
      <transition name="modal">
        <div class="modal-mask">
          <div class="modal-wrapper">
            <div class="modal-dialog">
              <div class="modal-content meja-modal">
                <div class="modal-header">
                  <button type="button" class="btn btn-danger btn-sm meja-modal-close" aria-label="Tutup" @click="showModalCekin = false">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  <h4 class="modal-title">Check In Meja</h4>
                </div>
                <div class="modal-body">
                  <form @submit.prevent="PostCekIn">
                    <div class="form-group">
                      <label for="waiter">Nama Pelayan</label>
                      <select id="waiter" v-model="waiter" class="form-control" required>
                        <option :value="null" disabled>Pilih pelayan</option>
                        <option v-for="waiterOption in waiters" :key="waiterOption.id" :value="waiterOption">
                          {{ waiterOption.name }}
                        </option>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="paxMeja">Jumlah Pax</label>
                      <input
                        id="paxMeja"
                        v-model.number="paxMeja"
                        type="number"
                        min="1"
                        step="1"
                        class="form-control"
                        required
                      >
                    </div>
                    <button type="submit" class="btn btn-success" :disabled="!waiter">
                      Cek In
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </div>

    <div v-if="showModalAuth">
      <transition name="modal">
        <div class="modal-mask">
          <div class="modal-wrapper">
            <div class="modal-dialog">
              <div class="modal-content meja-modal">
                <div class="modal-header">
                  <button type="button" class="btn btn-danger btn-sm meja-modal-close" @click="showModalAuth = false">
                    <span aria-hidden="true">&times;</span>
                    Tutup
                  </button>
                  <h4 class="modal-title">Otorisasi Diperlukan</h4>
                </div>
                <div class="modal-body">
                  <form @submit.prevent="postAuthCek">
                    <div class="form-group">
                      <label for="authPassword">Kata Sandi Admin</label>
                      <input
                        id="authPassword"
                        v-model="password"
                        type="password"
                        class="form-control"
                        placeholder="Password"
                        required
                      >
                    </div>
                    <button type="submit" class="btn btn-primary">
                      Verifikasi
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </div>
</template>

<style scoped>
.meja-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
.meja-header h1 { margin: 0; color: #1c3028; font-size: 30px; font-weight: 700; }
.meja-eyebrow { margin: 0 0 6px; color: #37805d; font-size: 11px; font-weight: 700; letter-spacing: 1.3px; }
.meja-subtitle { margin: 7px 0 0; color: #718078; }
.meja-add { border-radius: 8px; padding: 10px 16px; white-space: nowrap; }
.meja-content { padding-top: 24px; }
.meja-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.meja-stat { display: flex; align-items: center; gap: 14px; padding: 18px; border: 1px solid #e6ede8; border-radius: 12px; background: #fff; }
.meja-stat-icon { display: grid; place-items: center; width: 42px; height: 42px; flex-shrink: 0; border-radius: 10px; background: #f0f3f1; color: #62736a; font-size: 19px; }
.meja-stat-free { background: #e8f6ed; color: #288754; }
.meja-stat-busy { background: #fff1e9; color: #c16b40; }
.meja-stat-label { display: block; color: #718078; font-size: 12px; }
.meja-stat strong { display: block; color: #20352a; font-size: 22px; line-height: 1.25; }
.meja-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin: 24px 0 16px; }
.meja-filters { display: flex; gap: 6px; padding: 4px; border: 1px solid #e6ede8; border-radius: 9px; background: #fff; }
.meja-filters button { padding: 7px 12px; border: 0; border-radius: 6px; background: #e5ece7; color: #334d3e; }
.meja-filters button.is-active { background: #21804b; color: #fff; font-weight: 700; }
.meja-search { position: relative; width: 240px; max-width: 100%; }
.meja-search i { position: absolute; top: 11px; left: 12px; color: #89978f; }
.meja-search input { height: 38px; padding-left: 34px; border-color: #e0e9e3; border-radius: 8px; font-size: 14px; }
.meja-modal .form-control { border-color: #dfe8e2; border-radius: 7px; font-size: 15px; }
.meja-modal-close { float: right; }
.meja-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(225px, 1fr)); gap: 16px; }
.meja-card { padding: 20px; border: 1px solid transparent; border-radius: 12px; color: #fff; box-shadow: 0 3px 14px rgba(27, 55, 39, .1); }
.meja-card.is-free { background: #007f44; border-color: #006c39; }
.meja-card.is-busy { background: #c73e2c; border-color: #b63828; }
.meja-card-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.meja-card-label { color: #fff; font-size: 11px; font-weight: 700; letter-spacing: 1px; }
.meja-status { display: inline-flex; align-items: center; gap: 6px; padding: 5px 9px; border-radius: 20px; font-size: 12px; font-weight: 700; }
.meja-status.is-free { background: #e8f6ed; color: #267c4e; }
.meja-status.is-busy { background: #fff1e9; color: #a8562e; }
.meja-status-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.meja-card h2 { margin: 18px 0 4px; color: #fff; font-size: 32px; font-weight: 700; overflow-wrap: anywhere; }
.meja-pax { margin-bottom: 20px; color: #fff; }
.meja-pax i { margin-right: 5px; }
.meja-card-actions { display: flex; gap: 8px; padding-top: 14px; border-top: 1px solid rgba(255, 255, 255, .35); }
.meja-card-actions .btn { border-radius: 7px; }
.meja-primary-action { flex: 1; text-align: center; }
.meja-primary-action i { margin-left: 4px; }
.meja-empty { padding: 28px; border: 1px dashed #dce7df; border-radius: 12px; background: #fff; color: #718078; text-align: center; }
@media (max-width: 600px) {
  .meja-header { align-items: flex-start; }
  .meja-header h1 { font-size: 25px; }
  .meja-summary { grid-template-columns: 1fr; gap: 8px; }
  .meja-stat { padding: 12px; }
  .meja-search { width: 100%; }
  .meja-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
}
</style>

<script>
export default {
  data() {
    return {
      posts: [],
      tablesLoaded: false,
      tableFilter: 'all',
      tableSearch: '',
      tableFilters: [
        { value: 'all', label: 'Semua' },
        { value: 'empty', label: 'Kosong' },
        { value: 'occupied', label: 'Terisi' },
      ],
      waiter: null,
      waiters: [],
      showModalCekin: false,
      showModalAuth: false,
      paxMeja: '',
      refreshTimer: null,
      username: 'Supervisor',
      password: '',
      idWillCancel: '',
    };
  },
  beforeCreate() {
    if (!this.$session.exists()) {
      this.$router.push('/');
    }
  },
  created() {
    this.loadData();
    this.loadWaiter();
  },
  computed: {
    emptyCount() {
      return this.posts.filter(post => post.status === '0').length;
    },
    filteredPosts() {
      const search = this.tableSearch.toLowerCase();
      return this.posts.filter(post => {
        const isEmpty = post.status === '0';
        const matchesStatus = this.tableFilter === 'all' ||
          (this.tableFilter === 'empty' ? isEmpty : !isEmpty);
        return matchesStatus && String(post.noMeja).toLowerCase().includes(search);
      });
    },
  },
  methods: {
    openCheckIn(id) {
      this.waiter = null;
      this.paxMeja = '';
      this.showModalCekin = id;
    },
    loadWaiter() {
      this.axios.get('/api/user/')
        .then(response => {
          this.waiters = response.data.data;
        })
        .catch(() => {
          alert('Gagal memuat daftar pelayan');
        });
    },
    PostCekIn() {
      this.axios.post('/api/meja/cekin/', {
        idMeja: this.showModalCekin,
        idWaiter: this.waiter.id,
        status: '1',
        paxMeja: this.paxMeja,
      })
        .then(() => {
          this.showModalCekin = false;
          this.waiter = null;
          this.paxMeja = '';
          this.loadData();
        })
        .catch(() => {
          alert('Gagal check in meja');
        });
    },
    postAuthCek() {
      this.axios.post('/api/authcek', {
        username: this.username,
        password: this.password,
      })
        .then(response => {
          if (!response.data.success) {
            alert('Kata sandi admin tidak valid');
            return;
          }

          this.axios.post('/api/meja/cancelcekin/' + this.idWillCancel, { status: '0' })
            .then(() => {
              this.loadData();
              this.showModalAuth = false;
              this.password = '';
            })
            .catch(() => {
              alert('Gagal membatalkan check in meja');
            });
        })
        .catch(() => {
          alert('Gagal memverifikasi kata sandi admin');
        });
    },
    CancelCekIn(id) {
      if (this.$session.get('roleID') !== 'Admin') {
        this.showModalAuth = true;
        this.idWillCancel = id;
        return;
      }

      this.axios.post('/api/meja/cancelcekin/' + id, { status: '0' })
        .then(() => {
          this.loadData();
        })
        .catch(() => {
          alert('Gagal membatalkan check in meja');
        });
    },
    loadData() {
      this.axios.get('/api/meja')
        .then(response => {
          this.posts = response.data.data;
          this.tablesLoaded = true;
        })
        .catch(() => {
          alert('Gagal memuat daftar meja');
        });
    },
  },
  mounted() {
    this.refreshTimer = setInterval(() => this.loadData(), 5000);
  },
  beforeDestroy() {
    clearInterval(this.refreshTimer);
  },
};
</script>