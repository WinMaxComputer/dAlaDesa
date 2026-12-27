<template>
  <div class="card-body">
    <status-login></status-login>

    <section class="content-header">
      <h1>
        Laporan Penjualan
        <small>Ringkasan dan pencarian transaksi</small>
      </h1>
    </section>

    <section class="content">
      <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
          <li class="active">
            <a href="#allSales" data-toggle="tab">
              <i class="fa fa-list"></i> Semua Penjualan
            </a>
          </li>
          <li>
            <a href="#periodSales" data-toggle="tab">
              <i class="fa fa-calendar"></i> Berdasarkan Periode
            </a>
          </li>
        </ul>

        <div class="tab-content">
          <div class="active tab-pane" id="allSales">
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Daftar Nota</h3>
                <p class="text-muted">Cari dan lihat seluruh transaksi penjualan.</p>
              </div>
              <div class="box-body table-responsive">
                <data-table v-bind="bindings"></data-table>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="periodSales">
            <div class="box box-default">
              <div class="box-header with-border">
                <h3 class="box-title">Filter Laporan</h3>
              </div>
              <form @submit.prevent="lapPenjualan">
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label for="salesStartDate">Tanggal Mulai</label>
                        <date-picker
                          id="salesStartDate"
                          v-model="startDate"
                          value-type="format"
                          format="YYYY/MM/DD"
                          input-class="form-control"
                          :required="true"
                        ></date-picker>
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label for="salesEndDate">Tanggal Selesai</label>
                        <date-picker
                          id="salesEndDate"
                          v-model="endDate"
                          value-type="format"
                          format="YYYY/MM/DD"
                          input-class="form-control"
                          :required="true"
                        ></date-picker>
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label for="salesPaymentType">Jenis Pembayaran</label>
                        <select id="salesPaymentType" v-model="typeNotaCari" class="form-control" required>
                          <option value="0">Semua</option>
                          <option value="1">Cash</option>
                          <option value="2">Debit</option>
                          <option value="3">E-Money</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                      <div class="form-group">
                        <label for="salesCustomer">Pelanggan</label>
                        <select id="salesCustomer" v-model="typePelangganCari" class="form-control">
                          <option v-for="pel in pelanggans" :key="pel.id" :value="pel.nmPelanggan">
                            {{ pel.nmPelanggan }}
                          </option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="box-footer">
                  <button type="submit" class="btn btn-success" :disabled="load">
                    <i :class="load ? 'fa fa-spinner fa-spin' : 'fa fa-search'"></i>
                    {{ load ? 'Memuat...' : 'Tampilkan Laporan' }}
                  </button>
                </div>
              </form>
            </div>

            <div v-if="validation" class="alert alert-danger">
              {{ validation }}
            </div>

            <div v-if="hasPeriodReport">
              <div class="row">
                <div class="col-md-4 col-sm-4">
                  <div class="small-box bg-aqua">
                    <div class="inner">
                      <h3>{{ posts1.length }}</h3>
                      <p>Jumlah Nota</p>
                    </div>
                    <div class="icon"><i class="fa fa-file-text-o"></i></div>
                  </div>
                </div>
                <div class="col-md-4 col-sm-4">
                  <div class="small-box bg-yellow">
                    <div class="inner">
                      <h3>{{ pax }}</h3>
                      <p>Total Pax</p>
                    </div>
                    <div class="icon"><i class="fa fa-users"></i></div>
                  </div>
                </div>
                <div class="col-md-4 col-sm-4">
                  <div class="small-box bg-green">
                    <div class="inner">
                      <h3 class="report-total">{{ totalS | currency }}</h3>
                      <p>Total Penjualan</p>
                    </div>
                    <div class="icon"><i class="fa fa-money"></i></div>
                  </div>
                </div>
              </div>

              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">Hasil Laporan</h3>
                  <div class="box-tools pull-right">
                    <span class="text-muted">{{ startDate }} - {{ endDate }}</span>
                    <button
                      v-if="posts1.length"
                      type="button"
                      class="btn btn-primary btn-sm"
                      @click="print"
                    >
                      <i class="fa fa-print"></i> Cetak
                    </button>
                  </div>
                </div>
                <div class="box-body table-responsive">
                  <table class="table table-hover table-striped">
                    <thead>
                      <tr>
                        <th>No. Nota</th>
                        <th>Pelanggan</th>
                        <th>Pembayaran</th>
                        <th>Tanggal</th>
                        <th class="text-right">Pax</th>
                        <th class="text-right">PPn</th>
                        <th class="text-right">Diskon</th>
                        <th class="text-right">Total</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="post1 in posts1" :key="post1.noNota">
                        <td>{{ post1.noNota }}</td>
                        <td>{{ post1.pelangganNota }}</td>
                        <td>{{ paymentName(post1.typeNota) }}</td>
                        <td>{{ post1.tglNota }}</td>
                        <td class="text-right">{{ post1.pax }}</td>
                        <td class="text-right">{{ post1.taxNota | currency }}</td>
                        <td class="text-right">{{ post1.diskonNota | currency }}</td>
                        <td class="text-right">{{ post1.totalNota | currency }}</td>
                      </tr>
                      <tr v-if="posts1.length === 0">
                        <td colspan="8" class="text-center text-muted">
                          Tidak ada transaksi pada filter ini.
                        </td>
                      </tr>
                    </tbody>
                    <tfoot v-if="posts1.length">
                      <tr>
                        <th colspan="4">Total</th>
                        <th class="text-right">{{ pax }}</th>
                        <th class="text-right">{{ pajakS | currency }}</th>
                        <th class="text-right">{{ diskonS | currency }}</th>
                        <th class="text-right">{{ totalS | currency }}</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
            <div v-else-if="!load && !validation" class="callout callout-info">
              Pilih rentang tanggal dan filter, lalu tekan <strong>Tampilkan Laporan</strong>.
            </div>

            <div id="salesPeriodPrint">
              <h2>Laporan Penjualan</h2>
              <p>Periode {{ startDate }} sampai {{ endDate }}</p>
              <p>Jenis pembayaran: {{ typeNotaCari }} | Pelanggan: {{ typePelangganCari }}</p>
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>No. Nota</th>
                    <th>Pelanggan</th>
                    <th>Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Meja</th>
                    <th>Pax</th>
                    <th>PPn</th>
                    <th>Diskon</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="post1 in posts1" :key="post1.noNota">
                    <td>{{ post1.noNota }}</td>
                    <td>{{ post1.pelangganNota }}</td>
                    <td>{{ paymentName(post1.typeNota) }}</td>
                    <td>{{ post1.tglNota }}</td>
                    <td>{{ post1.noMeja }}</td>
                    <td>{{ post1.pax }}</td>
                    <td>{{ post1.taxNota | currency }}</td>
                    <td>{{ post1.diskonNota | currency }}</td>
                    <td>{{ post1.totalNota | currency }}</td>
                  </tr>
                  <tr>
                    <th colspan="5">Total</th>
                    <th>{{ pax }}</th>
                    <th>{{ pajakS | currency }}</th>
                    <th>{{ diskonS | currency }}</th>
                    <th>{{ totalS | currency }}</th>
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

<style type="text/css">
  #salesPeriodPrint {
    display: none;
  }

  .report-total {
    font-size: 26px;
    white-space: nowrap;
  }

  @media print {
    @page {
      margin: 12mm;
    }
  }
</style>

<script>
import Vue from 'vue';
import "@andresouzaabreu/vue-data-table/dist/DataTable.css";
import DataTable from "@andresouzaabreu/vue-data-table";

import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import VueHtmlToPaper from 'vue-html-to-paper';

const options = {
  name: '_blank',
  specs: [
    'fullscreen=yes',
    'titlebar=yes',
    'scrollbars=yes'
  ],
  styles: ['/assets/bower_components/bootstrap/dist/css/bootstrap.min.css'],
};

Vue.use(VueHtmlToPaper, options);

import ActionButtons from './componentAksi.vue';
Vue.component("data-table", DataTable);
export default {
  components: { DatePicker },
  data() {
    return {
      posts: [],
      posts1: [],
      startDate: '',
      endDate: '',
      typeNotaCari: '0',
      typePelangganCari: 'Cash',
      validation: '',
      pelanggans: [],
      totalS: 0,
      pajakS: 0,
      diskonS: 0,
      pax: 0,
      load: false,
      hasPeriodReport: false,
    };
  },
  computed: {
    bindings() {
      return {
        actionMode: 'multiple',
        columns: [
          { key: 'noNota', title: 'No. Nota', sortable: false },
          { key: 'noMeja', title: 'No. Meja', sortable: false },
          { key: 'pelangganNota', title: 'Pelanggan', sortable: false },
          { key: 'tglNota', title: 'Tanggal Nota', sortable: false },
          { key: 'taxNota', title: 'PPn', sortable: false, searchable: false },
          { key: 'diskonNota', title: 'Diskon', sortable: false, searchable: false },
          { key: 'totalNota', title: 'Total', sortable: false, searchable: false },
          { key: 'bayarNota', title: 'Dibayar', sortable: false, searchable: false },
          { key: 'kembalianNota', title: 'Kembalian', sortable: false, searchable: false },
          {
            title: 'Aksi',
            sortable: false,
            searchable: false,
            component: ActionButtons,
            index: 100,
          },
        ],
        data: this.posts,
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
    this.loadPelanggan();
  },
  methods: {
    paymentName(type) {
      const paymentTypes = {
        1: 'Cash',
        2: 'Debit',
        3: 'E-Money',
      };
      return paymentTypes[type] || '-';
    },
    print() {
      this.$htmlToPaper('salesPeriodPrint');
    },
    loadData() {
      this.axios.get('/api/penjualan')
        .then(response => {
          this.posts = response.data.data;
        })
        .catch(() => {
          alert('Gagal memuat daftar penjualan');
        });
    },
    loadPelanggan() {
      this.axios.get('/api/pelanggan')
        .then(response => {
          this.pelanggans = response.data.data;
        })
        .catch(() => {
          alert('Gagal memuat daftar pelanggan');
        });
    },
    lapPenjualan() {
      if (!this.startDate || !this.endDate) {
        this.validation = 'Tanggal mulai dan tanggal selesai wajib diisi.';
        return;
      }
      if (this.startDate > this.endDate) {
        this.validation = 'Tanggal mulai tidak boleh melewati tanggal selesai.';
        return;
      }

      this.load = true;
      this.validation = '';
      this.axios.post('/api/lapPenjualan', {
        startDate: this.startDate,
        endDate: this.endDate,
        typeNotaCari: this.typeNotaCari,
        typePelangganCari: this.typePelangganCari,
      })
        .then(response => {
          this.posts1 = response.data.data || [];
          this.totalS = response.data.notaSum || 0;
          this.pajakS = response.data.pajakSum || 0;
          this.diskonS = response.data.diskonSum || 0;
          this.pax = response.data.paxSum || 0;
          this.hasPeriodReport = true;
        })
        .catch(() => {
          this.validation = 'Gagal memuat laporan penjualan. Silakan coba kembali.';
        })
        .then(() => {
          this.load = false;
        });
    },
  },
};
</script>