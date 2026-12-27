<template>
  <div class="card-body">
    <status-login></status-login>

    <section class="content-header">
      <h1>Laporan Penjualan Bulanan <small>Rekap penjualan per tanggal</small></h1>
    </section>

    <section class="content">
      <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
          <li class="active">
            <a href="#monthlyAllSales" data-toggle="tab"><i class="fa fa-list"></i> Semua Penjualan</a>
          </li>
          <li>
            <a href="#monthlyPeriodSales" data-toggle="tab"><i class="fa fa-calendar"></i> Berdasarkan Bulan</a>
          </li>
        </ul>

        <div class="tab-content">
          <div id="monthlyAllSales" class="active tab-pane">
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Rekap Harian</h3>
                <p class="text-muted">Setiap baris merangkum seluruh nota pada tanggal tersebut.</p>
              </div>
              <div class="box-body table-responsive">
                <p v-if="allLoading">Memuat laporan...</p>
                <div v-else-if="allError" class="alert alert-danger">{{ allError }}</div>
                <p v-else-if="posts.length === 0" class="text-muted">Belum ada data penjualan.</p>
                <data-table v-else v-bind="bindings"></data-table>
              </div>
            </div>
          </div>

          <div id="monthlyPeriodSales" class="tab-pane">
            <div class="box box-default">
              <div class="box-header with-border">
                <h3 class="box-title">Filter Laporan</h3>
              </div>
              <form @submit.prevent="lapPenjualan">
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label for="monthlyMonth">Bulan</label>
                        <select id="monthlyMonth" v-model.number="selectedMonth" class="form-control" required>
                          <option v-for="(month, index) in monthNames" :key="month" :value="index + 1">
                            {{ month }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label for="monthlyYear">Tahun</label>
                        <input
                          id="monthlyYear"
                          v-model.number="selectedYear"
                          type="number"
                          min="1000"
                          max="9999"
                          step="1"
                          class="form-control"
                          required
                        >
                      </div>
                    </div>
                  </div>
                </div>
                <div class="box-footer">
                  <button type="submit" class="btn btn-success" :disabled="loading">
                    <i :class="loading ? 'fa fa-spinner fa-spin' : 'fa fa-search'"></i>
                    {{ loading ? 'Memuat...' : 'Tampilkan Laporan' }}
                  </button>
                </div>
              </form>
            </div>

            <div v-if="error" class="alert alert-danger">{{ error }}</div>
            <div v-if="hasReport">
              <div class="row">
                <div class="col-md-4 col-sm-4">
                  <div class="small-box bg-aqua">
                    <div class="inner"><h3>{{ jumlahNota }}</h3><p>Jumlah Nota</p></div>
                    <div class="icon"><i class="fa fa-file-text-o"></i></div>
                  </div>
                </div>
                <div class="col-md-4 col-sm-4">
                  <div class="small-box bg-yellow">
                    <div class="inner"><h3>{{ pax }}</h3><p>Total Pax</p></div>
                    <div class="icon"><i class="fa fa-users"></i></div>
                  </div>
                </div>
                <div class="col-md-4 col-sm-4">
                  <div class="small-box bg-green">
                    <div class="inner"><h3 class="monthly-report-total">{{ totalS | currency }}</h3><p>Total Penjualan</p></div>
                    <div class="icon"><i class="fa fa-money"></i></div>
                  </div>
                </div>
              </div>

              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Rekap Harian</h3>
                  <div class="box-tools pull-right">
                    <span class="text-muted">{{ reportPeriod }}</span>
                    <button v-if="posts1.length" type="button" class="btn btn-primary btn-sm" @click="print">
                      <i class="fa fa-print"></i> Cetak
                    </button>
                  </div>
                </div>
                <div class="box-body table-responsive">
                  <table class="table table-hover table-striped">
                    <thead>
                      <tr>
                        <th>Tanggal</th>
                        <th class="text-right">Jumlah Nota</th>
                        <th class="text-right">Pax</th>
                        <th class="text-right">PPn</th>
                        <th class="text-right">Diskon</th>
                        <th class="text-right">Charge</th>
                        <th class="text-right">Total Penjualan</th>
                        <th>Detail</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="hari in posts1" :key="hari.tglNota">
                        <td>{{ hari.tglNota }}</td>
                        <td class="text-right">{{ hari.jumlahNota }}</td>
                        <td class="text-right">{{ hari.pax }}</td>
                        <td class="text-right">{{ hari.ppn | currency }}</td>
                        <td class="text-right">{{ hari.diskon | currency }}</td>
                        <td class="text-right">{{ hari.charge | currency }}</td>
                        <td class="text-right">{{ hari.total | currency }}</td>
                        <td><action-buttons :data="hari"></action-buttons></td>
                      </tr>
                      <tr v-if="posts1.length === 0">
                        <td colspan="8" class="text-center text-muted">Tidak ada transaksi pada periode ini.</td>
                      </tr>
                    </tbody>
                    <tfoot v-if="posts1.length">
                      <tr>
                        <th>Total</th>
                        <th class="text-right">{{ jumlahNota }}</th>
                        <th class="text-right">{{ pax }}</th>
                        <th class="text-right">{{ pajakS | currency }}</th>
                        <th class="text-right">{{ diskonS | currency }}</th>
                        <th class="text-right">{{ chargeS | currency }}</th>
                        <th class="text-right">{{ totalS | currency }}</th>
                        <th></th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
            <div v-else-if="!loading && !error" class="callout callout-info">
              Pilih bulan dan tahun, lalu tekan <strong>Tampilkan Laporan</strong>.
            </div>

            <div id="monthlySalesPrint" style="display: none">
              <h2>Laporan Penjualan Bulanan</h2>
              <p>Periode {{ reportPeriod }}</p>
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>Tanggal</th><th>Jumlah Nota</th><th>Pax</th><th>PPn</th>
                    <th>Diskon</th><th>Charge</th><th>Total Penjualan</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="hari in posts1" :key="hari.tglNota">
                    <td>{{ hari.tglNota }}</td><td>{{ hari.jumlahNota }}</td><td>{{ hari.pax }}</td>
                    <td>{{ hari.ppn | currency }}</td><td>{{ hari.diskon | currency }}</td>
                    <td>{{ hari.charge | currency }}</td><td>{{ hari.total | currency }}</td>
                  </tr>
                  <tr>
                    <th>Total</th><th>{{ jumlahNota }}</th><th>{{ pax }}</th><th>{{ pajakS | currency }}</th>
                    <th>{{ diskonS | currency }}</th><th>{{ chargeS | currency }}</th><th>{{ totalS | currency }}</th>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<style scoped>
.monthly-report-total {
  font-size: 26px;
  overflow-wrap: anywhere;
}
</style>

<script>
import Vue from 'vue';
import DataTable from '@andresouzaabreu/vue-data-table';
import '@andresouzaabreu/vue-data-table/dist/DataTable.css';
import VueHtmlToPaper from 'vue-html-to-paper';
import ActionButtons from './componentAksiBulanan.vue';

Vue.use(VueHtmlToPaper);

export default {
  components: { DataTable, ActionButtons },
  data() {
    const now = new Date();
    return {
      posts: [],
      posts1: [],
      monthNames: [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
      ],
      selectedMonth: now.getMonth() + 1,
      selectedYear: now.getFullYear(),
      reportPeriod: '',
      totalS: 0,
      jumlahNota: 0,
      pajakS: 0,
      diskonS: 0,
      chargeS: 0,
      pax: 0,
      loading: false,
      allLoading: false,
      allError: '',
      error: '',
      hasReport: false,
    };
  },
  computed: {
    bindings() {
      return {
        actionMode: 'multiple',
        columns: [
          { key: 'tglNota', title: 'Tanggal', sortable: false },
          { key: 'jumlahNota', title: 'Jumlah Nota', sortable: false },
          { key: 'pax', title: 'Pax', sortable: false },
          { key: 'ppnFormatted', title: 'PPn', sortable: false, searchable: false },
          { key: 'diskonFormatted', title: 'Diskon', sortable: false, searchable: false },
          { key: 'chargeFormatted', title: 'Charge', sortable: false, searchable: false },
          { key: 'totalFormatted', title: 'Total Penjualan', sortable: false, searchable: false },
          { title: 'Aksi', sortable: false, searchable: false, component: ActionButtons, index: 100 },
        ],
        data: this.posts.map(hari => ({
          ...hari,
          ppnFormatted: Vue.filter('currency')(hari.ppn),
          diskonFormatted: Vue.filter('currency')(hari.diskon),
          chargeFormatted: Vue.filter('currency')(hari.charge),
          totalFormatted: Vue.filter('currency')(hari.total),
        })),
      };
    },
  },
  beforeCreate() {
    if (!this.$session.exists()) {
      this.$router.push('/');
    }
  },
  created() {
    this.loadData();
  },
  methods: {
    loadData() {
      this.allLoading = true;
      this.allError = '';
      this.axios.get('/api/penjualanbulanan')
        .then(response => {
          this.posts = response.data.data;
        })
        .catch(() => {
          this.allError = 'Gagal memuat laporan penjualan. Muat ulang halaman untuk mencoba kembali.';
        })
        .then(() => {
          this.allLoading = false;
        });
    },
    lapPenjualan() {
      const month = Number(this.selectedMonth);
      const year = Number(this.selectedYear);
      if (!Number.isInteger(month) || month < 1 || month > 12 ||
          !Number.isInteger(year) || year < 1000 || year > 9999) {
        this.error = 'Pilih bulan dan tahun yang valid.';
        return;
      }

      const monthNumber = String(month).padStart(2, '0');
      const lastDay = new Date(year, month, 0).getDate();
      const startDate = `${year}/${monthNumber}/01`;
      const endDate = `${year}/${monthNumber}/${lastDay}`;
      const reportPeriod = `${this.monthNames[month - 1]} ${year}`;
      this.loading = true;
      this.error = '';
      this.hasReport = false;
      this.axios.post('/api/lapPenjualanBulanan', { startDate, endDate })
        .then(response => {
          this.posts1 = response.data.data;
          this.totalS = response.data.notaSum;
          this.jumlahNota = response.data.jumlahNota;
          this.pajakS = response.data.pajakSum;
          this.diskonS = response.data.diskonSum;
          this.chargeS = response.data.chargeSum;
          this.pax = response.data.paxSum;
          this.reportPeriod = reportPeriod;
          this.hasReport = true;
        })
        .catch(() => {
          this.error = 'Gagal memuat laporan penjualan. Silakan coba kembali.';
        })
        .then(() => {
          this.loading = false;
        });
    },
    print() {
      this.$htmlToPaper('monthlySalesPrint', {
        styles: ['/assets/bower_components/bootstrap/dist/css/bootstrap.min.css'],
        windowTitle: 'Laporan Penjualan Bulanan',
      });
    },
  },
};
</script>
