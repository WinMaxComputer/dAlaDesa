<template>
    <div class="card-body">
                        <status-login></status-login>
    <section class="content-header">
      <h1>Dashboard</h1>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Info boxes -->
      <div class="row">
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="fa fa-calendar-check-o"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Today </span>
              <span class="info-box-number">{{tglToday}}</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-red"><i class="fa fa-th-list"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Meja Terisi</span>
              <span class="info-box-number">{{akupansimeja}}</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->

        <!-- fix for small devices only -->
        <div class="clearfix visible-sm-block"></div>

        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-green"><i class="ion ion-ios-cart-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Penjualan Hari Ini</span>
              <span class="info-box-number">{{totalPenjualanHariIni | currency}}</span>
              <span class="info-box-text">{{notaToday}} nota</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-yellow"><i class="ion ion-ios-people-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">User</span>
              <span class="info-box-number">{{jumlahuser}}</span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->

      <div class="row">
        <div class="col-md-6">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Stok Menipis (&lt; 20)</h3>
            </div>
            <div class="box-body">
              <div class="row" style="margin-bottom: 10px;">
                <div class="col-sm-8">
                  <input type="search" class="form-control" v-model="stokSearch" placeholder="Cari nama / kode barang">
                </div>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th><button type="button" class="btn btn-link" @click="sortStok('nmBarang')">Nama Barang {{stokSortBy === 'nmBarang' ? (stokSortDesc ? 'desc' : 'asc') : ''}}</button></th>
                      <th><button type="button" class="btn btn-link" @click="sortStok('stkInventori')">Stok {{stokSortBy === 'stkInventori' ? (stokSortDesc ? 'desc' : 'asc') : ''}}</button></th>
                      <th>Satuan</th>
                      <th v-if="$session.get('roleID') === 'Admin'">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="st in paginatedStokT" :key="st.id">
                      <td>{{st.nmBarang}} <small class="text-muted">({{st.kdBarang}})</small></td>
                      <td>{{st.stkInventori}}</td>
                      <td>{{st.satuanBarang}}</td>
                      <td v-if="$session.get('roleID') === 'Admin'">
                        <button class="btn btn-sm btn-success" @click="showModal(st.kdBarang, st.nmBarang)">Input Inventori</button>
                      </td>
                    </tr>
                    <tr v-if="stokT.length === 0">
                      <td :colspan="$session.get('roleID') === 'Admin' ? 4 : 3" class="text-center text-muted">Tidak ada stok menipis.</td>
                    </tr>
                    <tr v-else-if="filteredStokT.length === 0">
                      <td :colspan="$session.get('roleID') === 'Admin' ? 4 : 3" class="text-center text-muted">Barang tidak ditemukan.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="clearfix" v-if="filteredStokT.length > stokPageSize">
                <span class="text-muted">Halaman {{stokPage}} dari {{stokTotalPages}}</span>
                <div class="pull-right">
                  <button type="button" class="btn btn-default btn-sm" @click="stokPage--" :disabled="stokPage <= 1">Sebelumnya</button>
                  <button type="button" class="btn btn-default btn-sm" @click="stokPage++" :disabled="stokPage >= stokTotalPages">Berikutnya</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Makanan Terlaris</h3>
              <span class="text-muted pull-right">{{periodeTerlaris}}</span>
            </div>
            <div class="box-body">
              <ol class="list-unstyled">
                <li v-for="(menu, index) in menuMakananTerlaris" :key="menu.kdBarang" class="clearfix" style="margin-bottom: 10px;">
                  <span>{{index + 1}}. {{menu.nmBarang}}</span>
                  <strong class="pull-right">{{menu.totalQty}} terjual</strong>
                </li>
              </ol>
              <p v-if="menuMakananTerlaris.length === 0" class="text-muted">Belum ada penjualan makanan bulan ini.</p>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Minuman Terlaris</h3>
              <span class="text-muted pull-right">{{periodeTerlaris}}</span>
            </div>
            <div class="box-body">
              <ol class="list-unstyled">
                <li v-for="(menu, index) in menuMinumanTerlaris" :key="menu.kdBarang" class="clearfix" style="margin-bottom: 10px;">
                  <span>{{index + 1}}. {{menu.nmBarang}}</span>
                  <strong class="pull-right">{{menu.totalQty}} terjual</strong>
                </li>
              </ol>
              <p v-if="menuMinumanTerlaris.length === 0" class="text-muted">Belum ada penjualan minuman bulan ini.</p>
            </div>
          </div>
        </div>
      </div>

      
      <!-- /.row -->
    </section>

<div v-if="ModalInputInventori">
  <transition name="modal">
    <div class="modal-mask">
        <div class="modal-wrapper">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" @click="ModalInputInventori=false">
                <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">Input Inventori</h4>
            </div>
            <div class="modal-body">                                                                
                
                <form @submit.prevent="PostInput" id="anyName">
                    <div class="form-group">
                        <label>Nama Inventori</label>                        
                        <input type="text" class="form-control" v-model="nmBarang" disabled >
                        <input type="hidden" class="form-control" v-model="kdBarang" >
                        <input type="hidden" class="form-control" v-model="tglInv" >
                    </div>
                    <div class="form-group">
                        <label>Qty Inventori</label>
                        <input type="text" class="form-control" v-model="qty"
                                placeholder="Stok" required >
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-md btn-success">Input</button>
                    </div>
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


<script>
//import foto1 from '../image/logo.png';
  export default {
        data() {
            const today = new Date();
            const localDate = [
              today.getFullYear(),
              String(today.getMonth() + 1).padStart(2, '0'),
              String(today.getDate()).padStart(2, '0')
            ].join('/');

            return {
                tglToday: localDate,
                tglInv: localDate,
                image_src: '/image/logo.png',
                akupansimeja: '',
                notaToday: '',
                totalPenjualanHariIni: 0,
                jumlahuser: '',
                menuMakananTerlaris: [],
                menuMinumanTerlaris: [],
                stokT: [],
                stokSearch: '',
                stokSortBy: 'stkInventori',
                stokSortDesc: false,
                stokPage: 1,
                stokPageSize: 5,
                ModalInputInventori: false,
                kdBarang:'',
                nmBarang: '',
                qty: '',

            }
        },
        created(){
          this.loadAwal();
          this.stokMenipis();
        },
        methods: {
           loadAwal(){
              let uri = '/api/awaldashboard';
                this.axios.get(uri).then((response) => {
                        this.akupansimeja = response.data.akupansimeja;
                        this.notaToday = response.data.notaToday;
                        this.totalPenjualanHariIni = response.data.totalPenjualanHariIni || 0;
                        this.jumlahuser = response.data.jumlahuser;
                        this.menuMakananTerlaris = response.data.menuMakananTerlaris || [];
                        this.menuMinumanTerlaris = response.data.menuMinumanTerlaris || [];
                    }).catch(error => {
                      alert('ada yang error');
                });
            },
            stokMenipis(){
              let uri = '/api/stokkurang';
                this.axios.get(uri).then((response) => {
                        this.stokT = response.data.data;
                        this.stokPage = 1;
                    }).catch(error => {
                      alert('ada yang error');
                });
            },
            showModal(kdBarang, nmBarang) {
              this.kdBarang = kdBarang;
              this.nmBarang = nmBarang;
              this.ModalInputInventori = true;
            },
            sortStok(column) {
              if (this.stokSortBy === column) {
                this.stokSortDesc = !this.stokSortDesc;
              } else {
                this.stokSortBy = column;
                this.stokSortDesc = false;
              }
            },
            PostInput() {
                let uri = `/api/inputInventori`;
                this.axios.post(uri, {
                    kdBarang: this.kdBarang,
                    qty: this.qty,
                    tglInv: this.tglInv,
                })
                    .then((response) => {
                        // alert('inventori Berhasil di input');
                        this.stokMenipis();
                        // document.getElementById("anyName").reset();
                        // this.$router.push({name: 'kategori'});
                        this.ModalInputInventori = false;
                    }).catch(error => {
                    //this.validation = error.response.data.data;
                    alert('ada yang error');
                });
            },
        },
        computed: {
          filteredStokT() {
            const query = this.stokSearch.trim().toLowerCase();
            return this.stokT
              .filter(item => !query ||
                String(item.nmBarang).toLowerCase().includes(query) ||
                String(item.kdBarang).toLowerCase().includes(query))
              .sort((a, b) => {
                let comparison;
                if (this.stokSortBy === 'stkInventori') {
                  comparison = Number(a.stkInventori) - Number(b.stkInventori);
                } else {
                  comparison = String(a.nmBarang).localeCompare(String(b.nmBarang));
                }
                return this.stokSortDesc ? -comparison : comparison;
              });
          },
          paginatedStokT() {
            const start = (this.stokPage - 1) * this.stokPageSize;
            return this.filteredStokT.slice(start, start + this.stokPageSize);
          },
          stokTotalPages() {
            return Math.max(1, Math.ceil(this.filteredStokT.length / this.stokPageSize));
          },
          periodeTerlaris() {
            return new Date().toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
          }
        },
        watch: {
          stokSearch() {
            this.stokPage = 1;
          }
        },
        
    }
</script>
