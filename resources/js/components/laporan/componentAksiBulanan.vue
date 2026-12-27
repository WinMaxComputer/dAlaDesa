<template>
  <div>
    <button type="button" class="btn btn-primary btn-sm" @click="loadDetailPenjualan">
      <i class="fa fa-eye"></i> Detail
    </button>

    <div v-if="showModalPenjualan" class="modal-mask">
      <div class="modal-wrapper">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" aria-label="Tutup" @click="showModalPenjualan = false">
                <span aria-hidden="true">&times;</span>
              </button>
              <h4 class="modal-title">Detail Penjualan - {{ data.tglNota }}</h4>
            </div>
            <div class="modal-body">
              <p v-if="loading">Memuat detail penjualan...</p>
              <div v-else-if="error" class="alert alert-danger">{{ error }}</div>
              <div v-else class="table-responsive">
                <table class="table table-hover table-striped">
                  <thead>
                    <tr>
                      <th>No. Nota</th>
                      <th>Pelanggan</th>
                      <th>Waktu</th>
                      <th class="text-right">PPn</th>
                      <th class="text-right">Diskon</th>
                      <th class="text-right">Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="nota in posts" :key="nota.noNota">
                      <td>{{ nota.noNota }}</td>
                      <td>{{ nota.pelangganNota }}</td>
                      <td>{{ nota.tglNota }}</td>
                      <td class="text-right">{{ nota.taxNota | currency }}</td>
                      <td class="text-right">{{ nota.diskonNota | currency }}</td>
                      <td class="text-right">{{ nota.totalNota | currency }}</td>
                    </tr>
                    <tr v-if="posts.length === 0">
                      <td colspan="6" class="text-center text-muted">Tidak ada nota pada tanggal ini.</td>
                    </tr>
                  </tbody>
                  <tfoot v-if="posts.length">
                    <tr>
                      <th colspan="3">Total</th>
                      <th class="text-right">{{ pajakS | currency }}</th>
                      <th class="text-right">{{ diskonS | currency }}</th>
                      <th class="text-right">{{ totalS | currency }}</th>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ActionButtons',
  props: {
    data: {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      posts: [],
      showModalPenjualan: false,
      loading: false,
      error: '',
      pajakS: 0,
      diskonS: 0,
      totalS: 0,
    };
  },
  methods: {
    loadDetailPenjualan() {
      this.showModalPenjualan = true;
      this.loading = true;
      this.error = '';
      this.axios.post('/api/lapPenjualanHarian', { tanggal: this.data.tglNota })
        .then(response => {
          this.posts = response.data.data;
          this.totalS = response.data.notaSum;
          this.pajakS = response.data.pajakSum;
          this.diskonS = response.data.diskonSum;
        })
        .catch(() => {
          this.error = 'Gagal memuat detail penjualan. Tutup dan coba kembali.';
        })
        .then(() => {
          this.loading = false;
        });
    },
  },
};
</script>
