<template>
    <div class="card-body">
      <status-login></status-login>
    <section class="content meja-detail">
      <div class="detail-heading">
        <div>
          <router-link :to="{ name: 'meja' }" class="detail-back"><i class="fa fa-arrow-left" aria-hidden="true"></i> Kembali ke daftar meja</router-link>
          <p class="detail-eyebrow">PESANAN AKTIF</p>
          <h1>Meja {{ post.noMeja }}</h1>
          <p class="detail-muted"><i class="fa fa-user" aria-hidden="true"></i> {{ post.paxMeja }} pax <span aria-hidden="true">&middot;</span> Pelayan: {{ post.name }}</p>
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 col-lg-3 detail-sidebar">
          <div class="detail-panel detail-billing">
            <div class="detail-panel-title"><i class="fa fa-file-text-o" aria-hidden="true"></i> Informasi Tagihan</div>
            <div class="detail-field">
              <label>Tanggal Nota</label>
              <date-picker v-model="tglNota" value-type="format" format="YYYY/MM/DD HH:mm:ss" style="width: 100%"></date-picker>
            </div>
            <div class="detail-field">
              <label for="detailCustomer">Pelanggan</label>
              <select id="detailCustomer" v-model="pelanggan" class="form-control">
                <option v-for="pel in pelanggans" :key="pel.id" :value="pel.nmPelanggan">{{ pel.nmPelanggan }}</option>
              </select>
            </div>
            <div class="detail-field">
              <label for="detailInvoice">Nomor Nota</label>
              <input id="detailInvoice" type="text" class="form-control" v-model="noNota" disabled>
            </div>
            <div class="detail-field">
              <label for="detailWaiter">Pelayan</label>
              <input id="detailWaiter" type="text" class="form-control" v-model="post.name" disabled>
            </div>
            <input type="hidden" class="form-control" :value="subtotal" :name="totalTransaksi">
            <div class="detail-total">
              <span>Subtotal pesanan</span>
              <strong>{{ Math.floor(subtotal) || 0 | currency }}</strong>
              <small>Sebelum pajak dan diskon</small>
            </div>
            <button type="button" class="btn btn-success btn-block detail-pay" @click="showModalBayar = true">
              <i class="fa fa-credit-card" aria-hidden="true"></i> Pembayaran
            </button>
            <button type="button" class="btn btn-default btn-block detail-split" :disabled="splitLoading" @click="opensplit">
              Split Payment
            </button>
          </div>
        </div>
        <div class="col-md-8 col-lg-9">
          <div class="detail-panel detail-orders">
            <div class="detail-orders-heading">
              <div>
                <h2>Daftar Pesanan</h2>
                <p class="detail-muted">Menu dan jumlah yang dipesan di meja ini.</p>
              </div>
              <div class="detail-actions">
                <button type="button" class="btn btn-success" @click="showModalMenu = true"><i class="fa fa-plus" aria-hidden="true"></i> Tambah Menu</button>
                <button v-if="orders.length != 0 || orders1.length != 0" type="button" class="btn btn-default" @click="openOrder(post.id)"><i class="fa fa-print" aria-hidden="true"></i> Cetak Order</button>
                <button type="button" class="btn btn-default" @click="showModalMove = true"><i class="fa fa-exchange" aria-hidden="true"></i> Pindah Meja</button>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-hover detail-table">
                <thead>
                  <tr><th>Menu</th><th class="text-right">Qty</th><th class="text-right">Harga</th><th class="text-right">Total</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                  <tr v-for="trx in trxs" :key="trx.id">
                    <td class="detail-menu-name">{{ trx.nmBarangTmp }}</td>
                    <td class="text-right">{{ trx.qtyTmp }}</td>
                    <td class="text-right">{{ trx.hrgJualTmp | currency }}</td>
                    <td class="text-right">{{ trx.totalTmp | currency }}</td>
                    <td class="text-center detail-row-actions">
                      {{ trx.stsPrintOrder }}
                      <button type="button" @click.prevent="PostEditTrx(trx.id, trx.kdBarangTmp, trx.noMejaTmp, trx.nmBarangTmp, trx.qtyTmp)" class="btn btn-default btn-sm" :aria-label="'Ubah qty ' + trx.nmBarangTmp" title="Ubah qty"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                      <button type="button" @click.prevent="PostDeleteTrx(id = trx.id, kode=trx.kdBarangTmp, meja = trx.noMejaTmp,nama= trx.nmBarangTmp, aksi='hapus')" class="btn btn-danger btn-sm" :aria-label="'Hapus ' + trx.nmBarangTmp" title="Hapus"><i class="fa fa-trash" aria-hidden="true"></i></button>
                    </td>
                  </tr>
                  <tr v-if="trxs.length === 0"><td colspan="5" class="detail-empty">Belum ada menu. Pilih <strong>Tambah Menu</strong> untuk memulai.</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>

<!-- modal Order start -->
  <div v-if="showModalOrder">

              <div id="lastOrder">
              <div>
              <h5>ke 1 | Nama Waiter : {{post.name}}</h5> 
                <span v-if=" orders.length != 0 ">
                  <h3 class="profile-username text-center">Meja No: {{ post.noMeja }} | Makanan | Nama Waiter : {{post.name}}</h3>
                 
                  <table style="font-size:18px;font-family: Courier New;width:100%">
                    <thead>
                      <tr>
                        <th>Menu</th>
                        <th>Qty</th>
                        <th>Jam</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="order in orders" :key="order.id">
                        <td>{{ order.nmMenu }}<br>
                            {{order.noteOrder }}</td>
                        <td>{{ order.qtyOrder }}</td>
                        <td>{{ new Date(order.wktOrder).toLocaleTimeString() }}</td>
                      </tr>
                    </tbody>
                  </table>
                </span>
                <br>
        
                <span v-if=" orders1.length != 0 ">
                <h3 class="profile-username text-center">Meja No: {{ post.noMeja }} | Minuman</h3>
                  <table style="font-size:18px;font-family: Courier New;width:100%">
                    <thead>
                    <tr>
                      <th>Menu</th>
                      <th>Qty</th>
                      <th>Jam</th>
                    </tr>
                    </thead>
                    <tbody>
                      <tr v-for="order in orders1" :key="order.id">
                        <td>{{ order.nmMenu }}<br>
                            {{order.noteOrder }}</td>
                        <td>{{ order.qtyOrder }}</td>
                        <td>{{ new Date(order.wktOrder).toLocaleTimeString() }}</td>
                      </tr>
                    </tbody>
                  </table>                
                </span>
                </div>
                <p>
                <p>
                <h3 class="profile-username text-center">===============================</h3>
                </p>
                </p>
                <div>
                <h5>ke 2 | Nama Waiter : {{post.name}}</h5>
                <span v-if=" orders.length != 0 ">
                  <h3 class="profile-username text-center">Meja No: {{ post.noMeja }} | Makanan</h3>
                 
                  <table style="font-size:18px;font-family: Courier New;width:100%">
                    <thead>
                      <tr>
                        <th>Menu</th>
                        <th>Qty</th>
                        <th>Jam</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="order in orders" :key="order.id">
                        <td>{{ order.nmMenu }}<br>
                            {{order.noteOrder }}</td>
                        <td>{{ order.qtyOrder }}</td>
                        <td>{{ new Date(order.wktOrder).toLocaleTimeString() }}</td>
                      </tr>
                    </tbody>
                  </table>
                </span>
                <br>
        
                <span v-if=" orders1.length != 0 ">
                <h3 class="profile-username text-center">Meja No: {{ post.noMeja }} | Minuman</h3>
                  <table style="font-size:18px;font-family: Courier New;width:100%">
                    <thead>
                    <tr>
                      <th>Menu</th>
                      <th>Qty</th>
                      <th>Jam</th>
                    </tr>
                    </thead>
                    <tbody>
                      <tr v-for="order in orders1" :key="order.id">
                        <td>{{ order.nmMenu }}<br>
                            {{order.noteOrder }}</td>
                        <td>{{ order.qtyOrder }}</td>
                        <td>{{ new Date(order.wktOrder).toLocaleTimeString() }}</td>
                      </tr>
                    </tbody>
                  </table>                
                </span>
                </div>
              </div>

    <transition name="modal">
      <div class="modal-mask">
        <div class="modal-wrapper">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" @click="showModalOrder=false">
                  <span aria-hidden="true">&times;</span> CLOSE
                </button>
                <h4 class="modal-title">List Order</h4>
              </div>
              <div class="modal-body">

                <span v-if=" orders.length != 0 ">
                  <h3 class="profile-username text-center">Meja No: {{ post.noMeja }}</h3>
                 
                  <table class="table table-striped" width="100%">
                    <thead>
                      <tr>
                        <th>No.</th>
                        <th>Menu</th>
                        <th>Qty</th>
                        <th>Jam</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="order in orders" :key="order.id">
                        <td><a @click.prevent="PostDeleteTrxO(id = order.id)" ><i class="fa fa-trash"></i></a></td>
                        <td>{{ order.nmMenu }}<br>
                            {{order.noteOrder }}</td>
                        <td>{{ order.qtyOrder }}</td>
                        <td>{{ new Date(order.wktOrder).toLocaleTimeString() }}</td>
                      </tr>
                    </tbody>
                  </table>
                </span>
                <br>
                <br>
                <br>

                <span v-if=" orders1.length != 0 ">
                <h3 class="profile-username text-center">Meja No: {{ post.noMeja }}</h3>
                  <table class="table table-striped" width="100%">
                    <thead>
                    <tr>
                      <th>No.</th>
                      <th>Menu</th>
                      <th>Qty</th>
                      <th>Jam</th>
                    </tr>
                    </thead>
                    <tbody>
                      <tr v-for="order in orders1" :key="order.id">
                        <td><a @click.prevent="PostDeleteTrxO(id = order.id)" ><i class="fa fa-trash"></i></a></td>
                        <td>{{ order.nmMenu }}<br>
                            {{order.noteOrder }}</td>
                        <td>{{ order.qtyOrder }}</td>
                        <td>{{ new Date(order.wktOrder).toLocaleTimeString() }}</td>
                      </tr>
                    </tbody>
                  </table>                
                </span>
                
              <a href="#"  @click="printOrder(id= post.id)" class="btn btn-success" >Print Order</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
  <!------End Modal Order ----->

<!-- modal start -->
  <div v-if="showModalMove">
    <transition name="modal">
      <div class="modal-mask">
        <div class="modal-wrapper">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" @click="showModalMove=false">
                  <span aria-hidden="true">&times;</span>CLOSE
                </button>
                <h4 class="modal-title">Pindah Ke Meja</h4>
              </div>
              <div class="modal-body">

                
                <select v-model='move1' class="form-control">
                  <option v-for='move1 in mejaKosong' v-bind:value='move1' :key="move1.id">Meja No.{{move1.noMeja}}</option>
                </select>

                <div v-if="move1">
                  <form  @submit.prevent="PostMove" >
                    <div class="form-group">
                      <input type="hidden" v-model="post.id">
                      <input type="hidden" v-model="post.waiterMeja">
                      <input type="hidden" class="form-control" v-model="move1.id">
                    </div>
                    <div class="form-group">
                    <button type="submit" class="btn btn-success">Pindah</button>
                    </div>
                  </form>
                </div>
                <div v-else>
                  no Selected
                </div>
                

              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
  <!------End Modal Move ----->

  <!-- modal Auth start -->
  <div v-if="showModalAuth">
    <transition name="modal">
      <div class="modal-mask">
        <div class="modal-wrapper">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" @click="showModalAuth=false">
                  <span aria-hidden="true">&times;</span>CLOSE
                </button>
                <h4 class="modal-title">Auth Require</h4>
              </div>
              <div class="modal-body">
                <form @submit.prevent="postAuthCek">
                  <div class="form-group has-feedback">
                    <input type="hidden" class="form-control" v-model="idWillDelete" disabled>
                    <input type="hidden" class="form-control" v-model="menuWillEdit" disabled>
                    <input type="hidden" class="form-control" v-model="mejaWillEdit" disabled>
                    <input type="text" class="form-control" v-model="aksi" disabled>
                    <input type="hidden" class="form-control" v-model="username" disabled>
                    <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                  </div>
                  <div class="form-group has-feedback">
                    <input type="password" class="form-control" v-model="password" placeholder="Password">
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                  </div>
                  <div class="row">
                    <div class="col-xs-4" v-if="aksi === 'ubah'">
                      <h4 class="modal-title">Masukkan Jumlah {{ namaWillEdit }}</h4>
                    </div>
                    <div class="col-xs-4" v-if="aksi === 'ubah'">
                      <input type="number" min="1" step="1" required class="form-control" v-model.number="newqty" placeholder="new Qty">
                    </div>
                    
                    <!-- /.col -->
                    <div class="col-xs-4">
                      <button type="submit" class="btn btn-primary btn-block btn-flat">Authorize</button>
                    </div>
                    <!-- /.col -->
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
  <!------End Modal Auth ---->

  <!-- modal edit start -->
  <div v-if="showModalEdit">
    <transition name="modal">
      <div class="modal-mask">
        <div class="modal-wrapper">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" @click="showModalEdit=false">
                  <span aria-hidden="true">&times;</span>CLOSE
                </button>
                <h4 class="modal-title">Edit Qty</h4>
              </div>
              <div class="modal-body">
                <form @submit.prevent="SimpanEdit">
                  <div class="form-group has-feedback">
                    <input type="hidden" class="form-control" v-model="idWillDelete" disabled>
                    <input type="hidden" class="form-control" v-model="menuWillEdit" disabled>
                    <input type="hidden" class="form-control" v-model="mejaWillEdit" disabled>
                    <!-- <span class="glyphicon glyphicon-envelope form-control-feedback"></span> -->
                  </div>
                  <div class="row">
                      <div class="col-xs-9" >
                        <h4 class="modal-title">Masukkan Jumlah {{namaWillEdit}}</h4>
                      </div>
                      <div class="col-xs-4" >
                        <input type="number" min="1" step="1" required class="form-control" v-model.number="newqty" placeholder="new Qty">
                      </div>
                      
                      <!-- /.col -->
                      <div class="col-xs-4">
                        <button type="submit" class="btn btn-primary btn-block btn-flat">Ubah</button>
                      </div>
                      <!-- /.col -->
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
  <!------End Modal Edit ---->


  
  <div v-if="showModalMenu">
    <transition name="modal">
      <div class="modal-mask">
        <div class="modal-wrapper">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" @click="showModalMenu=false">
                  <span aria-hidden="true">&times;</span> Tutup
                </button>
                <h4 class="modal-title">Tambah Menu</h4>
              </div>
              <div class="modal-body detail-modal">
                <div class="detail-field">
                  <label for="menuSearch">Cari Menu</label>
                  <input id="menuSearch" type="text" ref="menu" v-model="menu" v-on:keyup="get_menu" class="form-control" placeholder="Ketik nama makanan atau minuman">
                  <ul v-if="menuss.length" class="list-group detail-menu-results">
                    <li v-for="menu in menuss" :key="menu.id" class="list-group-item autocomplete-box-li">
                      <button type="button" class="btn btn-primary detail-menu-option" @click="select_menu(menu)">{{ menu.nmMenu }}</button>
                    </li>
                  </ul>
                </div>

                <div v-if="post2">
                  <form  @submit.prevent="PostMenu" >
                    <div class="form-group">
                      
                      <input type="hidden" v-model="post.noMeja">
                      <input type="hidden" v-model="noNota" placeholder="No nota">
                      <input type="hidden" v-model="post2.id">
                      <input type="hidden" v-model="post2.kdMenu">
                      <input type="hidden" v-model="post2.ktgMenu">
                      <input type="hidden" v-model="post2.promoMenu">
                      <input type="hidden" class="form-control" v-model="post2.nmMenu">
                    </div>
                    <div class="form-group">
                      <label for="menuNote">Catatan</label>
                      <textarea id="menuNote" class="form-control" v-model="note" rows="2" placeholder="Catatan untuk dapur (opsional)"></textarea>
                    </div>
                    <div class="form-group">
                      <label for="menuPrice">Harga</label>
                      <input id="menuPrice" type="number" class="form-control" v-model="post2.hargaMenu" placeholder="Harga" @keypress="onlyNumber" required disabled>
                    </div>
                    <div class="form-group">
                      <label for="menuQty">Jumlah</label>
                      <input id="menuQty" type="number" class="form-control" v-model="qtyBarang" placeholder="Qty" @keypress="onlyNumber" required>
                    </div>
                    <div class="form-group">
                      <label for="menuTotal">Total</label>
                      <input id="menuTotal" type="text" class="form-control" :value="(post2.hargaMenu * qtyBarang) || 0" :name="total" disabled>
                    </div>
                    <div class="form-group">
                    <button type="submit" class="btn btn-success"><i class="fa fa-plus" aria-hidden="true"></i> Tambah ke Pesanan</button>
                    </div>
                  </form>
                </div>
                <div v-else>
                  Belum ada menu yang dipilih.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>

<div v-if="showModalSplit">

  <div id="printMeSplit">
                <!-- info row -->
                <p class="text-muted text-center">
                <img :src="'/image/logoNota.png'" id="logono" >
                </p>
                <p class="text-bold text-center">
               
                    Phone / Wa: 081 239 099 998<br>
                    Email: warungdaladesa@gmail.com<br>
                    FB : warungdaladesa<br>
                    IG : warung.daladesa.sangeh
                  
                </p>
              <div class="row invoice-info">
                <div class="col-xs-6">
                  <p class="text-muted" style="margin-top: 2px;">
                  <address>
                    <strong>Customer :</strong> {{pelanggan}}<br>
                    <b> Tgl : </b>{{tglNota}}<br>
                    <b> Meja No : </b>{{post.noMeja}}<br>
                    <b>Waiter : </b>{{post.name}}<br>
                  </address>
                  </p> 
                </div>
                <!-- /.col -->
                <div class="col-xs-6">
                  <p class="text-muted" style="margin-top: 2px;">
                  <address>
                  <b>No Inv: </b>{{noNota}}<br>
                  <b>Kasir : </b>{{$session.get('user')}}<br>
                  <b>Pax: </b>{{post.paxMeja}}<br>
                  <b>Type : </b>
                  <span v-if="pembayaran === '1'">
                    Cash
                  </span>
                  <span v-else-if="pembayaran === '2'">
                    Debit
                  </span>
                  <span v-else-if="pembayaran === '3'">
                    E-Money
                  </span>
                  </address>
                  </p>
                </div>

                <!-- /.col -->
              <!-- /.row -->

                <div class="col-xs-12 table-responsive">
                  <table class="table table-striped">
                      <thead>
                      <tr>
                          <th>Nama </th>
                          <th>Qty</th>
                          <th>Harga</th>
                          <th>Total</th>
                      </tr>
                      </thead>
                      <tbody>
                      <tr v-for="trx in splitNota" :key="trx.id">
                          <td >{{ trx.nmBarangTmp }} </td>
                          <td >{{ trx.qtyTmp}}</td>
                          <td >{{ trx.hrgJualTmp | currency }}</td>
                          <td >{{ trx.qtyTmp * trx.hrgJualTmp | currency }}</td>
                      </tr>
                      </tbody>
                          <tr>
                              <th colspan="3">subTotal :</th>
                              <th>{{totalItem | currency}}</th>
                          </tr>
                          <tr>
                              <th colspan="3">Tax & Service : {{ pajak }} %</th>
                              <th>{{ Math.floor(totalItem * pajak / 100 ) | currency}}</th>
                          </tr>
                          <tr>
                              <th colspan="3">Discount : {{ diskon }} %</th>
                              <th>{{ Math.floor(totalItem * diskon / 100) | currency}}</th>
                          </tr>
                          <tr>
                              <th colspan="3">subTotal :</th>
                              <th>{{ Math.floor((totalItem * pajak / 100 + totalItem) - (totalItem * diskon / 100))  || 0 | currency }}</th>
                          </tr>

                          <tr v-if="pembayaran === '1'">
                          </tr>
                          <tr v-else-if="pembayaran === '2'">
                              <th colspan="3">Card Charge : {{ taxDebit }} %</th>
                              <th>{{ Math.floor((totalItem * pajak / 100 + totalItem) - (groupNota * diskon / 100)) * taxDebit / 100 | currency }}</th>
                          </tr>

                          <tr>
                              <th colspan="3">Payment :</th>
                              <th>{{ totalBayarS | currency }}</th>
                          </tr>

                          <tr v-if="pembayaran === '1'">
                              <th colspan="3">Kembalian :</th>
                              <th>{{ Math.floor(totalBayarS - ((totalItem * pajak / 100 + totalItem) - (totalItem * diskon / 100)))  || 0 | currency }}</th>
                          </tr>
                          <tr v-else-if="pembayaran === '2'">
                          </tr>

                  </table>
                  <p class="text-bold text-center">
                      Terima Kasih <br>
                      Belanja Anda Hal Baik Bagi Dunia<br>
                      Tidak enak Kasi Tau Kami, ENAK kasi tau temanmu<br>                              
                  </p>
                </div>
              </div>
    </div>

    
    <transition name="modal">
      <div class="modal-mask">
        <div class="modal-wrapper">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" @click="showModalSplit=false">
                  <span aria-hidden="true">&times;</span>CLOSE
                </button>
                <h4 class="modal-title">Split Bill</h4>
              </div>
              <div class="modal-body">
                <table class="table table-hover table-bordered">
                  <thead>
                    <tr>
                      <th colspan="5">Barang Yang Belum di bayar</th>
                    </tr>
                    <tr>
                      <th>Nama </th>
                      <th>Harga</th>
                      <th>Qty</th>
                      <th>Total</th>
                      <th>AKSI</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(trx, index) in crt" :key="trx.id" >
                      <td v-if="trx.qtyTmp > 0">{{ trx.nmBarangTmp }} </td>
                      <td v-if="trx.qtyTmp > 0">{{ trx.hrgJualTmp | currency }}</td>
                      <td v-if="trx.qtyTmp > 0">
                        <input type="number" min="1" :max="trx.qtyTmp" step="1" v-model="qtySplit[index]" :disabled="splitSaving" />
                          <div hidden>
                          <vue-numeric-input v-model="qtySplit[index]" :min="0" :max="trx.qtyTmp" :value="1" required></vue-numeric-input>
                          </div>
                      </td>
                      <td v-if="trx.qtyTmp > 0">{{ trx.hrgJualTmp * qtySplit[index] | currency }}</td>
                      <td v-if="trx.qtyTmp > 0" class="text-center">
                        <div v-if="qtySplit[index] >= '1'">
                          <button @click.prevent="updateItem(trx.id, index)" class="btn btn-success" :disabled="splitSaving">Tambah</button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <table class="table table-hover table-bordered">
                 <thead>
                   <tr>
                     <th colspan="4">Barang Yang akan di bayar</th>
                   </tr>
                  <tr>
                      <th>Nama </th>
                      <th>Harga</th>
                      <th>Qty</th>
                      <th>Total</th>
                      <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr v-for="(trx, index) in splitNota" :key="trx.id">                                    
                      <td>{{ trx.nmBarangTmp }} </td>
                      <td>{{ trx.hrgJualTmp | currency }}</td>
                      <td>{{ trx.qtyTmp }}</td>
                      <td>{{ trx.hrgJualTmp * trx.qtyTmp | currency }}</td>
                      <td>
                        <button @click.prevent="batalItem(trx.id)" class="btn btn-danger" :disabled="splitSaving">Batal</button>
                      </td>
                  </tr>
                  </tbody>
                </table> 
                <form  @submit.prevent="PostSplit" >
                <input type="hidden" class="form-control" v-model="tglNota" >
                <input type="hidden" class="form-control" v-model="pelanggan" placeholder="Customer">
                <input type="hidden" class="form-control" v-model="noNota" placeholder="No nota">
                <input type="hidden" class="form-control" v-model="totalItem">
                <input type="hidden" class="form-control" v-model="post.waiterMeja">
                <input type="hidden" class="form-control" v-model="subtotaltp">
                <input type="hidden" class="form-control" v-model="groupNota">
                <p class="text-muted text-center">
                  <input type="hidden" class="form-control" :value="((totalItem * pajak / 100 + totalItem) - (totalItem * diskon / 100))  || 0 " :name="totalTransaksiBayar"  >
                  <h3 class="profile-username ">Total {{ Math.floor(((totalItem * pajak / 100 + totalItem) - (totalItem * diskon / 100)) + ((totalItem * pajak / 100 + totalItem) - (totalItem * diskon / 100)) * taxDebit / 100)  || 0 | currency }}</h3>
                  <div class="row input-group">
                    <div class="col-xs-4">
                      <span class="input-group-addon">Tax in %</span>
                      <input type="number" step=".01" class="form-control " v-model="pajak" placeholder="Tax">
                      <input type="hidden" class="form-control" :value="(totalItem * pajak / 100 + totalItem)" :name="totalTransaksipjk" >
                    </div>
                    <div class="col-xs-4">
                      <span class="input-group-addon">Disc in %</span>
                      <input type="number" step=".01" class="form-control" v-model="diskon" placeholder="Diskon">
                      <input type="hidden" class="form-control" :value="totalItem * diskon / 100" :name="diskon1" >
                    </div>
                  </div>
                </p>
              <br>
                            <select class='form-control' v-model='pembayaran' >
                                <option value='1' selected>Cash</option>
                                <option value='2'>Debit</option>
                                <option value='3'>E-Money</option>
                            </select>
                            <br>
                            <div v-if="pembayaran === '1'">
                              <div class="input-group">
                                    <span class="input-group-addon">Rp.</span>
                                    <input type="number" class="form-control" v-model="totalBayarS" placeholder="Bayar" required>
                                  </div>
                                  <input type="hidden" class="form-control" :value="Math.floor(totalBayarS - ((totalItem * pajak / 100 + totalItem) - (totalItem * diskon / 100)))" :name="kembalianS" >
                                  <h3 class="profile-username ">Kembali : {{ Math.floor(totalBayarS - ((totalItem * pajak / 100 + totalItem) - (totalItem * diskon / 100)))  || 0 | currency  }}</h3>
                                  <p class="text-muted text-center">
                                  <button type="submit" class="btn btn-success" v-if="tombolBayar === true" :disabled="splitSaving">Bayar</button>
                                  </p>
                            </div>
                            <div v-else-if="pembayaran === '2'">
                              <div class="input-group">
                                    <span class="input-group-addon">Card Carge %</span>
                                    <input type="number" step=".01" class="form-control" v-model="taxDebit" placeholder="0" >
                                    <input type="hidden" class="form-control" :value="((totalItem * pajak / 100 + subtotal) - ((totalItem * pajak / 100 + totalItem) * diskon / 100)) * taxDebit / 100 " :name="pajakKartu" >
                                  </div>
                                  <p>
                                  <div class="input-group">
                                    <span class="input-group-addon">Card No.</span>
                                    <input type="number" class="form-control" v-model="noDebit" placeholder="No Kartu" >
                                  </div>
                                  </p>
                                  <p>
                                  <div class="input-group">
                                    <span class="input-group-addon">Rp.</span>
                                    <input type="number" class="form-control" v-model="totalBayarS" placeholder="Bayar" required>
                                  </div>
                                  </p>  
                                  <br>
                                  <p class="text-muted text-center">
                                  <button type="submit" class="btn btn-success" v-if="tombolBayar === true" :disabled="splitSaving">Bayar</button>
                                          
                                  </p>
                            </div>
                            <div v-else-if="pembayaran === '3'">
                              Emoney
                            </div>

               
              </form>

              
              


              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
<!---- Modal Bayar End ---->
  

  <div v-if="showModalBayar">

    <div id="printMe">
                <section class="invoice">
                <!-- info row -->
                <p class="text-muted text-center">
                <img :src="'/image/logoNota.png'" id="logono">
                </p>
                <p class="text-bold text-center">
               
                    Phone / Wa: 081 239 099 998<br>
                    Email: warungdaladesa@gmail.com<br>
                    FB : warungdaladesa<br>
                    IG : warung.daladesa.sangeh
                  
                </p>
              <div class="row invoice-info">
                <div class="col-xs-6">
                  <p class="text-muted" style="margin-top: 2px;">
                  <address>
                    <strong>Customer :</strong> {{pelanggan}}<br>
                    <b> Tgl : </b>{{tglNota}}<br>
                    <b> Meja No : </b>{{post.noMeja}}<br>
                    <b>Waiter : </b>{{post.name}}<br>
                  </address>
                  </p>
                </div>
                <!-- /.col -->
                <div class="col-xs-6">
                  <p class="text-muted" style="margin-top: 2px;">
                  <address>
                  <b>No Inv: </b>{{noNota}}<br>
                  <b>Kasir : </b>{{$session.get('user')}}<br>
                  <b>Pax: </b>{{post.paxMeja}}<br>
                  <b>Type : </b>
                  <span v-if="pembayaran === '1'">
                    Cash
                  </span>
                  <span v-else-if="pembayaran === '2'">
                    Debit
                  </span>
                  <span v-else-if="pembayaran === '3'">
                    E-Money
                  </span>
                  </address>
                  </p>
                </div>

                <!-- /.col -->
              <!-- /.row -->

                <div class="col-xs-12 table-responsive">
                  <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th>Nama </th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Total</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr v-for="trx in trxs" :key="trx.id">
                                    <td width="40%">{{ trx.nmBarangTmp }} </td>
                                    <td width="10">{{ trx.qtyTmp}}</td>
                                    <td width="25%">{{ trx.hrgJualTmp | currency }}</td>
                                    <td width="25%" style="text-align:right">{{ trx.totalTmp | currency }}</td>
                                </tr>
                                </tbody>
                                <tfoot style="display: table-row-group">
                                    <tr>
                                        <th colspan="2">subTotal :</th>
                                        <th colspan="2" style="text-align:right">{{subtotal | currency}}</th>
                                    </tr>
                                    <tr>
                                        <th colspan="2">Tax & Service : {{ pajak }} %</th>
                                        <th colspan="2" style="text-align:right">{{ Math.floor(subtotal * pajak / 100 ) | currency}}</th>
                                    </tr>
                                    <tr>
                                        <th colspan="2">Discount : {{ diskon }} %</th>
                                        <th colspan="2" style="text-align:right">{{ Math.floor(subtotaltp * diskon / 100) | currency}}</th>
                                    </tr>
                                    <tr>
                                        <th colspan="2">subTotal :</th>
                                        <th colspan="2" style="text-align:right">{{ Math.floor((subtotal * pajak / 100 + subtotal) - (subtotaltp * diskon / 100))  || 0 | currency }}</th>
                                    </tr>

                                    <tr v-if="pembayaran === '1'">
                                      
                                    </tr>
                                    <tr v-else-if="pembayaran === '2'">
                                        <th colspan="2">Card Charge : {{ taxDebit }} %</th>
                                        <th colspan="2" style="text-align:right">{{ Math.floor((subtotal * pajak / 100 + subtotal) - (subtotaltp * diskon / 100)) * taxDebit / 100 | currency }}</th>
                                    </tr>

                                    <tr>
                                        <th colspan="2">Payment :</th>
                                        <th colspan="2" style="text-align:right">

                                        {{ totalBayar || 0 | currency }}
                                        

                                        </th>
                                    </tr>

                                    <tr v-if="pembayaran === '1'">
                                        <th colspan="2">Kembalian :</th>
                                        <th colspan="2" style="text-align:right">{{ Math.floor(totalBayar - ((subtotal * pajak / 100 + subtotal) - (subtotaltp * diskon / 100)))  || 0 | currency }}</th>
                                    </tr>
                                    <tr v-else-if="pembayaran === '2'">
                                    </tr>
                              </tfoot>
                            </table>
                            <p class="text-bold text-center">
                                Terima Kasih <br>
                                Belanja Anda Hal Baik Bagi Dunia<br>
                                Tidak enak Kasi Tau Kami, ENAK kasi tau temanmu<br>                              
                            </p>
                        </div>
                      </div>
                        </section>
            </div>


    <transition name="modal">
      <div class="modal-mask">
        <div class="modal-wrapper">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" @click="showModalBayar=false">
                  <span aria-hidden="true">&times;</span> Tutup
                </button>
                <h4 class="modal-title">Pembayaran</h4>
              </div>
              <div class="modal-body detail-modal">
                <form @submit.prevent="PostTransaksi">
                  <input type="hidden" class="form-control" v-model="tglNota" >
                  <input type="hidden" class="form-control" v-model="pelanggan" placeholder="Customer">
                  <input type="hidden" class="form-control" v-model="noNota" placeholder="No nota">
                  <input type="hidden" class="form-control" v-model="subtotal">
                  <input type="hidden" class="form-control" v-model="post.waiterMeja">
                  <input type="hidden" class="form-control" v-model="subtotaltp">
                  <input type="hidden" class="form-control" :value="((subtotal * pajak / 100 + subtotal) - (subtotaltp * diskon / 100)) || 0" :name="totalTransaksiBayar">

                  <div class="detail-payment-total">
                    <span>Total Pembayaran</span>
                    <strong>{{ Math.floor(((subtotal * pajak / 100 + subtotal) - (subtotaltp * diskon / 100)) + ((subtotal * pajak / 100 + subtotal) - (subtotaltp * diskon / 100)) * taxDebit / 100) || 0 | currency }}</strong>
                  </div>
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label for="paymentTax">Pajak &amp; layanan (%)</label>
                        <input id="paymentTax" type="number" step=".01" class="form-control" v-model="pajak" placeholder="Pajak">
                        <input type="hidden" class="form-control" :value="(subtotal * pajak / 100 + subtotal)" :name="totalTransaksipjk">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <label for="paymentDiscount">Diskon (%)</label>
                        <input id="paymentDiscount" type="number" step=".01" class="form-control" v-model="diskon" placeholder="Diskon">
                        <input type="hidden" class="form-control" :value="subtotaltp * diskon / 100" :name="diskon1">
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="paymentMethod">Metode Pembayaran</label>
                    <select id="paymentMethod" class="form-control" v-model="pembayaran">
                      <option value="1">Cash</option>
                      <option value="2">Debit</option>
                      <option value="3">E-Money</option>
                    </select>
                  </div>
                  <div v-if="pembayaran === '1'">
                    <div class="form-group">
                      <label for="cashAmount">Jumlah Bayar</label>
                      <div class="input-group">
                        <span class="input-group-addon">Rp.</span>
                        <input id="cashAmount" type="number" class="form-control" v-model="totalBayar" placeholder="Bayar" required>
                      </div>
                    </div>
                    <p class="detail-change">Kembalian <strong>{{ Math.floor(totalBayar - ((subtotal * pajak / 100 + subtotal) - (subtotaltp * diskon / 100))) || 0 | currency }}</strong></p>
                    <div class="detail-payment-actions">
                      <button type="submit" class="btn btn-success" v-if="tombolBayar === true">Bayar</button>
                      <button type="button" @click="printBill" class="btn btn-default"><i class="fa fa-print" aria-hidden="true"></i> Print Bill</button>
                    </div>
                  </div>
                  <div v-else-if="pembayaran === '2'">
                    <div class="form-group">
                      <label for="cardCharge">Biaya Kartu (%)</label>
                      <input id="cardCharge" type="number" step=".01" class="form-control" v-model="taxDebit" placeholder="0">
                      <input type="hidden" class="form-control" :value="((subtotal * pajak / 100 + subtotal) - ((subtotal * pajak / 100 + subtotal) * diskon / 100)) * taxDebit / 100" :name="pajakKartu">
                    </div>
                    <div class="form-group">
                      <label for="cardNumber">Nomor Kartu</label>
                      <input id="cardNumber" type="number" class="form-control" v-model="noDebit" placeholder="No Kartu">
                    </div>
                    <div class="form-group">
                      <label for="cardAmount">Jumlah Bayar</label>
                      <div class="input-group">
                        <span class="input-group-addon">Rp.</span>
                        <input id="cardAmount" type="number" class="form-control" v-model="totalBayar" placeholder="Bayar" required>
                      </div>
                    </div>
                    <div class="detail-payment-actions">
                      <button type="submit" class="btn btn-success" v-if="tombolBayar === true">Bayar</button>
                      <button type="button" @click="printBill" class="btn btn-default"><i class="fa fa-print" aria-hidden="true"></i> Print Bill</button>
                    </div>
                  </div>
                  <div v-else-if="pembayaran === '3'">Emoney</div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
<!---- Modal End ---->
                    
    </div>


    

</template>

<style scoped>
.meja-detail { padding-top: 20px; }
.detail-heading { margin-bottom: 22px; }
.detail-heading h1 { margin: 0 0 7px; color: #1c3028; font-size: 30px; font-weight: 700; }
.detail-back { display: inline-block; margin-bottom: 18px; color: #397c59; font-weight: 600; }
.detail-back i { margin-right: 5px; }
.detail-eyebrow { margin-bottom: 6px; color: #37805d; font-size: 11px; font-weight: 700; letter-spacing: 1.2px; }
.detail-muted { margin: 0; color: #718078; }
.detail-muted i { margin-right: 4px; }
.detail-panel { margin-bottom: 18px; border: 1px solid #e6ede8; border-radius: 12px; background: #fff; box-shadow: 0 3px 14px rgba(27, 55, 39, .04); }
.detail-billing { padding: 20px; }
.detail-panel-title { margin-bottom: 20px; color: #243a2d; font-size: 16px; font-weight: 700; }
.detail-panel-title i { margin-right: 7px; color: #37805d; }
.detail-field { margin-bottom: 15px; }
.detail-field label, .detail-modal label { display: block; margin-bottom: 6px; color: #62736a; font-size: 12px; font-weight: 700; }
.detail-field .form-control, .detail-modal .form-control { border-color: #dfe8e2; border-radius: 7px; box-shadow: none; font-size: 15px; }
.detail-total { margin: 20px 0 16px; padding: 16px; border-radius: 9px; background: #edf8f1; }
.detail-total span, .detail-total small { display: block; color: #5f7c69; }
.detail-total strong { display: block; margin: 5px 0; color: #216f44; font-size: 22px; overflow-wrap: anywhere; }
.detail-total small { font-size: 11px; }
.detail-pay, .detail-split { min-height: 40px; border-radius: 7px; font-weight: 600; }
.detail-orders { padding: 20px; }
.detail-orders-heading { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 20px; }
.detail-orders-heading h2 { margin: 0 0 6px; color: #243a2d; font-size: 19px; font-weight: 700; }
.detail-actions { display: flex; flex-wrap: wrap; gap: 8px; }
.detail-actions .btn { border-radius: 7px; }
.detail-table { margin-bottom: 0; }
.detail-table thead th { padding: 12px; border-bottom: 1px solid #e7eee9; color: #75867c; font-size: 12px; white-space: nowrap; }
.detail-table tbody td { padding: 14px 12px; border-top: 1px solid #eff3f0; vertical-align: middle; }
.detail-menu-name { color: #2a3d31; font-weight: 600; }
.detail-row-actions { white-space: nowrap; }
.detail-row-actions .btn { border-radius: 6px; }
.detail-empty { padding: 32px 12px !important; color: #718078; text-align: center; }
.detail-modal { padding: 22px; }
.detail-menu-results { max-height: 200px; margin: 5px 0 0; overflow-y: auto; }
.detail-menu-results li { padding: 0; }
.detail-menu-option { display: block; width: 100%; padding: 10px 12px; text-align: left; }
.detail-payment-total { margin-bottom: 20px; padding: 16px; border-radius: 9px; background: #edf8f1; }
.detail-payment-total span { display: block; color: #5f7c69; }
.detail-payment-total strong { display: block; margin-top: 4px; color: #216f44; font-size: 24px; overflow-wrap: anywhere; }
.detail-change { display: flex; justify-content: space-between; gap: 12px; padding: 12px; border-radius: 7px; background: #f5f8f6; color: #51685a; }
.detail-change strong { color: #243a2d; }
.detail-payment-actions { display: flex; flex-wrap: wrap; gap: 8px; }
.detail-payment-actions .btn { min-width: 115px; border-radius: 7px; }
@media (max-width: 767px) {
  .detail-heading h1 { font-size: 25px; }
  .detail-orders, .detail-billing { padding: 16px; }
  .detail-actions { width: 100%; }
  .detail-actions .btn { flex: 1 1 auto; }
}
</style>

<style type="text/css">
.autocomplete-box-li:hover {
  background-color: #f2f2f2;
}
.autocomplete-box{
  position: absolute;
  z-index: 1;
}
.swal2-container {
  z-index: 20000 !important;
}

    #printMe { display: block; }
    #lastOrder { display: block; }
    #receipt-print-container { display: none; }

    @media print
    {
      @page{
        margin: 0;
        /* width: 90mm; */
        /* height: auto; */
        
      }
      body[data-print-target] > :not(#receipt-print-container) {
        display: none !important;
      }
      body[data-print-target] #receipt-print-container,
      body[data-print-target] #receipt-print-container * {
        visibility: visible;
        font-size: 8pt;
        font-family: Arial, Helvetica, sans-serif;
        line-height: 1.25;
      }
      body[data-print-target] #receipt-print-container,
      body[data-print-target] #receipt-print-container #printMe,
      body[data-print-target] #receipt-print-container #printMeSplit {
        display: block;
        width: 100%;
        height: auto;
      }
      body[data-print-target] #receipt-print-container .table-responsive {
        overflow: visible;
      }
      #logono {
        width: 90px;
      }
    }
    </style>


<script>
  import DatePicker from 'vue2-datepicker';
  import 'vue2-datepicker/index.css';
  import VueSingleSelect from "vue-single-select";
  import moment from 'moment'
  import Print from 'vue-print-plugin';
 

  
    export default {
      components: { DatePicker, VueSingleSelect, Print },
        data() {
            return {
              username: 'Supervisor',
              password: '',
              idWillDelete: '',
              menuWillEdit: '',
              mejaWillEdit: '',
              namaWillEdit: '',
              aksi: '',
              newqty: 1,
              post: {},
              waiters: {},
              statusMeja:{},
              orders:[],
              orders1:[],
              move1: null,
              post1: null,
              post2: [],
              waiter: {},
              users: {},
              menus: {},
              menu:'',
              menuss: [],
              trxs: [],
              mejaKosong: {},
              validation: [],
              showModalMove: false,
              showModalOrder: false,
              showModalAuth: false,
              showModalEdit: false,
              showModal: false,
              showModalMenu: false,
              showModalBayar: false,
              showModalSplit: false,
              nmBarang: '',
              idBarang: '',
              hargaJual: '',
              qtyBarang: 1,
              note:  '',
              sisaStok: '',
              noNota: '',
              pelanggans: {},
              pelanggan: 'Cash',
              noMeja: '',
              total: '',
              subtotal: '',
              subtotaltp: '',
              pajak: '0',
              diskon: '0',
              diskon1: '',
              totalTransaksi: '',
              totalTransaksipjk: '',
              totalBayar: '',
              totalBayarS: '',
              kembalianBayar: '0',
              totalTransaksiBayar: '',
              type: '',
              brg: '',
              taxDebit: '0',
              noDebit: '0',
              pembayaran: '1',
              pajakKartu:'',
              mytimer: 0,
              adminuser: '',
              nmMenu1: '',
              kdMenu1: '',
              qtySplit: [],
              printMe: '',
              printMeSplit: '',
              crt: [],
              splitNota: [],
              groupNota: 0,
              splitLoading: false,
              splitSaving: false,
              kembalianS: '',
              tombolBayar: true,
              //waitername : this.waiter.name,
              //optionLabel: users.nmBarang,
              // tglNota: new Date().toJSON().slice(0,10).replace(/-/g,'/'),
              tglNota: moment().format('YYYY/MM/DD HH:mm:ss'),
              // toDay: moment().format('YYYY/MM/DD'),
                
            }
        },
        beforeCreate: function () {
            if (!this.$session.exists()) {
            this.$router.push('/')
            }
        },
        created() {
            let uri = `/api/meja/${this.$route.params.id}`;
            this.axios.get(uri).then((response) => {
                this.post = response.data.data;
            });
            this.loadMejaKosong();
            this.loadTotal();
            this.loadTotalTnpPromo();
            this.loadNota();
            this.loadDataMenu();
            this.loadDataTransaksi();
            this.loadWaiter();
            this.ListOrder();
            this.ListOrder1();
            this.loadPelanggan();
            this.adminuser = this.$session.get('roleID');
        },
        watch: {
          post: function() {
            this.$emit('input', this.post);
          }
        },
        //props: ['value'],
        props: ['optionLabel','value',],

              
        methods: {
          postAuthCek(){
                let uri = '/api/authcek';
                this.axios.post(uri, {
                  username: this.username,
                  password: this.password
                }).then(response => {

                  if (response.data.success === true ) {
                    // alert(this.aksi)
                    if(this.aksi === 'hapus'){

                      this.axios.delete('/api/orderDelete/'+ this.idWillDelete)
                      .then(response => {
                          // alert('Berhasil Di Hapus');
                          this.$swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: 'Berhasil Di Hapus',
                            showConfirmButton: false,
                            timer: 1500
                          });
                          this.loadDataTransaksi();
                          this.loadTotal();
                          this.ListOrder();
                          this.ListOrder1();
                          this.showModalAuth = false;
                          this.password = '';
                      }).catch(error => {
                        alert('gagal hapus')
                      });

                    }else if(this.aksi === 'ubah'){

                      let uri = '/api/editqty';
                      this.axios.post(uri, {
                        id: this.idWillDelete,
                        qty: this.newqty
                      }).then(response => {
                        this.$swal.fire({
                          position: 'center',
                          icon: 'success',
                          title: 'Qty Di Update',
                          showConfirmButton: false,
                          timer: 1500
                        });
                        this.loadDataTransaksi();
                        this.loadTotal();
                        this.ListOrder();
                        this.ListOrder1();
                        this.showModalAuth = false;
                        this.password = '';
                      });
                      console.log('ubah qty dengan auth');

                    }

                  }else{
                    alert('you not authorize');
                  }

                }).catch(error => {
                  alert('gagal login')
                });
          },
          async opensplit() {
            if (this.splitLoading) return;
            if (this._splitPosting || this._printingReceipt) {
              alert('Tunggu pembayaran dan preview cetak selesai.');
              return;
            }
            if (!this.noNota) {
              alert('Nomor nota belum tersedia. Silakan coba lagi.');
              return;
            }
            const table = String(this.$route.params.id);
            const invoice = this.noNota;
            this.splitLoading = true;
            try {
              const [ordersResponse, paymentsResponse] = await Promise.all([
                this.axios.post(`/api/transaksi/${table}`),
                this.axios.get(`/api/grouppayment/${encodeURIComponent(invoice)}`)
              ]);
              if (this._isDestroyed || String(this.$route.params.id) !== table || this.noNota !== invoice) return;
              const orders = ordersResponse.data.data;
              const payments = paymentsResponse.data.databarang;
              if (!ordersResponse.data.success || !paymentsResponse.data.success ||
                  !Array.isArray(orders) || !Array.isArray(payments)) {
                throw new Error('Data pesanan atau pembayaran split tidak tersedia.');
              }
              const paidByItem = new Map();
              let group = 0;
              for (const payment of payments) {
                const qty = Number(payment.qtyBarang);
                const paymentGroup = Number(payment.groupNota);
                if (String(payment.noMeja) !== table || !Number.isInteger(qty) || qty <= 0 ||
                    !Number.isInteger(paymentGroup) || paymentGroup < 0) {
                  throw new Error('Data pembayaran split tidak sesuai dengan meja ini.');
                }
                const code = String(payment.kdBarang);
                paidByItem.set(code, (paidByItem.get(code) || 0) + qty);
                group = Math.max(group, paymentGroup);
              }
              const pending = this._splitTable === table && this._splitInvoice === invoice && !this.splitSaving
                ? this.splitNota : [];
              const selectedById = new Map(pending.map(item => [String(item.id), Number(item.qtyTmp)]));
              const seenCodes = new Set();
              const selected = [];
              const cart = orders.map(item => {
                const code = String(item.kdBarangTmp);
                const qty = Number(item.qtyTmp);
                const selectedQty = selectedById.get(String(item.id)) || 0;
                const paidQty = paidByItem.get(code) || 0;
                if (String(item.noMejaTmp) !== table || seenCodes.has(code) ||
                    !Number.isInteger(qty) || qty < 0 || !Number.isInteger(selectedQty) ||
                    selectedQty < 0 || paidQty + selectedQty > qty) {
                  throw new Error('Jumlah pesanan telah berubah atau tidak sesuai dengan pembayaran split.');
                }
                seenCodes.add(code);
                paidByItem.delete(code);
                selectedById.delete(String(item.id));
                const orderItem = { ...item, noNotaTmp: invoice };
                if (selectedQty) selected.push({ ...orderItem, qtyTmp: selectedQty });
                return { ...orderItem, qtyTmp: qty - paidQty - selectedQty };
              });
              if (paidByItem.size || selectedById.size) {
                throw new Error('Barang yang sudah dipilih atau dibayar tidak ditemukan di pesanan meja.');
              }
              this.trxs = orders;
              this.crt = cart;
              this.splitNota = selected;
              this.qtySplit = cart.map(() => 0);
              this.groupNota = group;
              this.splitSaving = false;
              if (this._splitTable !== table || this._splitInvoice !== invoice) this.totalBayarS = '';
              this._splitTable = table;
              this._splitInvoice = invoice;
              this.showModalSplit = true;
              history.pushState(null, null, location.href);
              window.onpopstate = function () {
                history.go(1);
              };
            } catch (error) {
              console.error('Gagal memuat split bill:', error);
              alert('Tidak dapat memuat split bill: ' + error.message);
            } finally {
              this.splitLoading = false;
            }
          },
          updateItem(id, index) {
            const item = this.crt[index];
            const qty = Number(this.qtySplit[index]);
            if (!item || item.id !== id || !Number.isInteger(qty) || qty < 1 || qty > item.qtyTmp) {
              alert('Jumlah harus berupa bilangan bulat dan tidak melebihi sisa pesanan.');
              return;
            }
            const selected = this.splitNota.find(entry => entry.id === id);
            item.qtyTmp -= qty;
            if (selected) {
              selected.qtyTmp += qty;
            } else {
              this.splitNota.push({ ...item, qtyTmp: qty });
            }
            this.$set(this.qtySplit, index, 0);
          },
          batalItem(id) {
            const item = this.crt.find(entry => entry.id === id);
            const index = this.splitNota.findIndex(entry => entry.id === id);
            if (!item || index < 0) {
              alert('Barang split tidak ditemukan. Tutup dan buka kembali Split Payment.');
              return;
            }
            item.qtyTmp += this.splitNota[index].qtyTmp;
            this.splitNota.splice(index, 1);
          },
          select_menu(menu){
                this.post2.id = menu.id
                this.post2.nmMenu = menu.nmMenu
                this.post2.kdMenu = menu.kdMenu
                this.post2.ktgMenu = menu.ktgMenu
                this.post2.promoMenu = menu.promoMenu
                this.post2.hargaMenu = menu.hargaMenu
                this.menu = menu.nmMenu
                this.menuss = [];
            },
          get_menu(){
                if(this.menu.length == 0){
                    this.menuss = [];
                }
                if(this.menu.length > 0){
                    axios.get('/api/carimenu',{params: {menu: this.menu}}).then(response => {
                        this.menuss = response.data.data;
                    });
                }
            },
          onlyNumber ($event) {
                //console.log($event.keyCode); //keyCodes value
                let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                    $event.preventDefault();
                }   
            },
            qtyOnsplit () {
                //console.log($event.keyCode); //keyCodes value
                let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                    $event.preventDefault();
                }   
            },

            cekStok() {
                this.brg = this.post1 - this.qtyBarang;
            },
            printBill(onComplete) {
              this.printSection('bill', typeof onComplete === 'function' ? onComplete : null);
            },
            printBillSplit(onComplete) {
              this.printSection('split', onComplete);
            },
            printSection(target, onComplete) {
              if (this._printingReceipt) {
                alert(onComplete
                  ? 'Pembayaran sudah tersimpan. Tutup preview cetak sebelumnya; jangan mengulangi pembayaran.'
                  : 'Tutup preview cetak sebelumnya sebelum mencetak lagi.');
                return;
              }
              this._printingReceipt = true;
              this.$nextTick(() => {
                if (this._isDestroyed) {
                  this._printingReceipt = false;
                  return;
                }
                const receiptId = target === 'bill' ? 'printMe' : 'printMeSplit';
                const receipt = document.getElementById(receiptId);
                if (!receipt) {
                  this._printingReceipt = false;
                  alert(onComplete
                    ? 'Pembayaran sudah tersimpan, tetapi nota tidak tersedia untuk dicetak. Jangan mengulangi pembayaran.'
                    : 'Nota tidak tersedia untuk dicetak.');
                  return;
                }
                const body = document.body;
                const previousTarget = body.getAttribute('data-print-target');
                const printContainer = document.createElement('div');
                printContainer.id = 'receipt-print-container';
                printContainer.appendChild(receipt.cloneNode(true));
                body.appendChild(printContainer);
                const cleanup = () => {
                  window.removeEventListener('afterprint', afterPrint);
                  body.removeChild(printContainer);
                  if (previousTarget === null) {
                    body.removeAttribute('data-print-target');
                  } else {
                    body.setAttribute('data-print-target', previousTarget);
                  }
                  this._printingReceipt = false;
                  this._cleanupPrint = null;
                };
                const afterPrint = () => {
                  cleanup();
                  if (onComplete) onComplete();
                };
                this._cleanupPrint = cleanup;
                body.setAttribute('data-print-target', target);
                window.addEventListener('afterprint', afterPrint);
                try {
                  window.print();
                } catch (error) {
                  cleanup();
                  console.error('Gagal membuka preview cetak nota:', error);
                  alert(onComplete
                    ? 'Pembayaran sudah tersimpan, tetapi preview nota gagal dibuka. Jangan mengulangi pembayaran.'
                    : 'Gagal membuka preview cetak nota. Silakan coba lagi.');
                }
              });
            },
            openOrder(){
              this.showModalOrder = true;
            },
            printOrder(id) {
                  var printOrder = document.getElementById("lastOrder");
                  const orderIds = (Array.isArray(this.orders) ? this.orders : [])
                    .concat(Array.isArray(this.orders1) ? this.orders1 : [])
                    .map(order => order.id);
                  var WinPrint = window.open('', '', 'width=900,height=650');
                  WinPrint.document.write('<html><head><title>reprint</title><link rel="stylesheet" href="assets/dist/css/AdminLTE.min.css">');
                  WinPrint.document.write('<link rel="stylesheet" href="assets/bower_components/font-awesome/css/font-awesome.min.css">');
                  // WinPrint.document.write('<script type="text/javascript" src="assets/bower_components/jquery/dist/jquery.min.js"></scr' + 'ipt>');
                  // WinPrint.document.write('<script src="assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></scr' + 'ipt>');
                  // WinPrint.document.write('<script src="assets/dist/js/adminlte.min.js"></scr' + 'ipt>');
                  WinPrint.document.write('<link rel="stylesheet" href="assets/bower_components/bootstrap/dist/css/bootstrap.min.css"></head><body>');
                  WinPrint.document.write(printOrder.innerHTML);
                  WinPrint.document.write('</body></html>');
                  WinPrint.document.close();
                  WinPrint.focus();
                  WinPrint.print();
                  setTimeout(() => WinPrint.close(), 15000);
                // alert('print last order'+ id);
                // window.print(printOrder);
                // setTimeout(function(){
                  let uri = '/api/afterorderprint/'+ id;
                  this.axios.post(uri, { orderIds })
                      .then((response) => {
                          //this.$router.push({name: 'posts'});
                          this.orders = response.data.data;
                          this.ListOrder();
                          this.ListOrder1();
                          console.log('print order sukses');
                          //this.intervalFetchData();
                      }).catch(error => {
                        // this.ListOrder();
                      //this.validation = error.response.data.data;
                        console.log('ada yang error stelah print');
                  });
                // }, 12000); 
                setTimeout(() => this.$router.push({name: 'meja'}), 12000);
            },
            ListOrder(){
              let uri = `/api/orderprint/${this.$route.params.id}`;
                this.axios.post(uri, this.post)
                    .then((response) => {
                        //this.$router.push({name: 'posts'});
                        this.orders = response.data.data;
                        // console.log(this.orders)
                    }).catch(error => {
                    //this.validation = error.response.data.data;
                      alert('ada yang error');
                });
            },
            ListOrder1(){
              let uri = `/api/orderprint1/${this.$route.params.id}`;
                this.axios.post(uri, this.post)
                    .then((response) => {
                        //this.$router.push({name: 'posts'});
                        this.orders1 = response.data.data;
                    }).catch(error => {
                    //this.validation = error.response.data.data;
                      alert('ada yang error');
                });
            },
            PostUpdate() {
                let uri = `/api/posts/update/${this.$route.params.id}`;
                this.axios.post(uri, this.post)
                    .then((response) => {
                        this.$router.push({name: 'posts'});
                    }).catch(error => {
                    this.validation = error.response.data.data;
                });
            },
            loadTotal:function(){
                let uri = `/api/totalTrx/${this.$route.params.id}`;
                this.axios.post(uri).then(response => {
                  this.subtotal = response.data.subTotal;
                }).catch(error => {
                    console.log(error.response)
                });
            },
            loadTotalTnpPromo:function(){
                let uri = `/api/totalTrxTnpPromo/${this.$route.params.id}`;
                this.axios.post(uri).then(response => {
                  this.subtotaltp = response.data.subTotal;
                }).catch(error => {
                    console.log(error.response)
                });
            },
            loadNota:function(){
                let uri = `/api/noNota/${this.$route.params.id}`;
                this.axios.post(uri).then(response => {
                this.noNota = response.data.noNota;
                
            });
            },
            loadDataMenu:function(){
                let uri = '/api/menu';
                this.axios.get(uri).then(response => {
                this.menus = response.data.data;
                
            });
            },
            loadPelanggan:function(){
                let uri = '/api/pelanggan';
                this.axios.get(uri).then(response => {
                this.pelanggans = response.data.data;
                
            });
            },
            loadDataTransaksi:function(){
                let uri = `/api/transaksi/${this.$route.params.id}`;
                this.axios.post(uri).then(response => {
                this.trxs = response.data.data;
                // console.log(this.trxs)
                
            });
            },
            PostMove() {
                let uri = '/api/meja/pindah';
                this.axios.post(uri, {
                  noMejaLama: this.post.id,
                  noMejaBaru: this.move1.id,
                  waiterMeja: this.post.waiterMeja,
                })
                    .then((response) => {
                        this.$router.push({name: 'meja'});
                    }).catch(error => {
                        this.$router.push({name: 'meja'});
                });
            },
            loadMejaKosong:function(){
                let uri = '/api/mejakosong/';
                this.axios.get(uri).then(response => {
                this.mejaKosong = response.data.data;
                
                
            });
            },
            loadWaiter: function(){
                axios.get('/api/user/')
                    .then(function (response) {
                        this.waiters = response.data.data;
                    }.bind(this));
            },
            PostDeleteTrx(id, sts){
              this.idWillDelete = id;
              if(this.$session.get('roleID') == 'Admin') {
                this.axios.delete(`/api/orderDelete/${id}`)
                    .then(response => {
                        this.$swal.fire({
                          position: 'center',
                          icon: 'success',
                          title: 'Berhasil Di Hapus',
                          showConfirmButton: false,
                          timer: 1500
                        });
                        this.loadDataTransaksi();
                        this.loadTotal();
                        this.ListOrder();
                        this.ListOrder1();
                    }).catch(error => {
                    
                });
              }else if(sts == '0'){
                this.axios.delete(`/api/orderDelete/${id}`)
                    .then(response => {
                        this.$swal.fire({
                          position: 'center',
                          icon: 'success',
                          title: 'Berhasil DI Hapus',
                          showConfirmButton: false,
                          timer: 1500
                        });
                        this.loadDataTransaksi();
                        this.loadTotal();
                        this.ListOrder();
                        this.ListOrder1();
                    }).catch(error => {
                    
                });
              }else if(sts == '1' | this.$session.get('roleID') != 'Admin'){
                this.showModalAuth = true ;
              }
            },

            PostEditTrx(id, kode, meja, nama, qty){
              this.idWillDelete = id;
              this.aksi = 'ubah';
              this.menuWillEdit = kode;
              this.mejaWillEdit = meja;
              this.namaWillEdit = nama;
              this.newqty = qty;
              // console.log(id+' dan '+meja);
              if(this.$session.get('roleID') == 'Admin') {

                this.showModalEdit = true ;
                console.log('langsung eksekusi')
              }else{
                this.axios.post('/api/getprintstatus/', { kodeMenu : kode, meja: meja})
                    .then(response => {
                      var sts = response.data.data;
                      // console.log(sts.stsPrintOrder)

                      if(sts.stsPrintOrder == 0){

                        console.log('langsung eksekusi blm di print order')
                        this.showModalEdit = true ;
                      }else if(this.$session.get('roleID') != 'Admin'){

                        this.showModalAuth = true ;
                      }

                    }).catch(error => {
                      console.log(error)
                    
                });                
              }

            },

            SimpanEdit(){
              // console.log('langsung ubah')
              // this.idWillDelete = id;
              let uri = '/api/editqty';
              this.axios.post(uri, {
                id: this.idWillDelete,
                qty: this.newqty
              }).then(response => {
                this.$swal.fire({
                  position: 'center',
                  icon: 'success',
                  title: 'Qty Di Update',
                  showConfirmButton: false,
                  timer: 1500
                });
                this.loadDataTransaksi();
                this.loadTotal();
                this.ListOrder();
                this.ListOrder1();
                this.showModalEdit = false;
              });
            },

            PostDeleteTrxO(id){
                this.axios.delete('/api/deleteneworder/'+id)
                    .then(response => {
                        this.$swal.fire({
                          position: 'center',
                          icon: 'success',
                          title: 'Berhasil Di Hapus',
                          showConfirmButton: false,
                          timer: 1500
                        })
                        this.loadDataTransaksi();
                        this.loadTotal();
                        this.ListOrder();
                        this.ListOrder1();
                    }).catch(error => {
                    
                });
              
            },
            
            PostMenu() {
                let uri = '/api/addMenu/store';
                var harga = this.post2.hargaMenu;
                var jumlah = this.qtyBarang;
                this.axios.post(uri, 
                {
                    noNota: this.noNota,
                    noMeja: this.post.id,
                    nmBarang: this.post2.nmMenu,
                    idBarang: this.post2.kdMenu,
                    hargaJual: this.post2.hargaMenu,
                    qtyBarang: this.qtyBarang,
                    total: Number(harga) * Number(jumlah),
                    type: this.post2.kdMenu,
                    tglNota: this.tglNota,
                    waiterOrder: this.post.name,
                    note: this.note,
                    ktgMenu: this.post2.ktgMenu,
                    promoMenu: this.post2.promoMenu
                }).then((response) => {
                        //alert('sukses donkkkkkkkk');
                        // alert('sukses ditambahkan');
                        this.$swal.fire({
                          position: 'center',
                          icon: 'success',
                          title: 'Menu di tambahkan',
                          showConfirmButton: false,
                          timer: 1500
                        });
                        this.loadDataTransaksi();
                        this.loadTotal();
                        this.loadTotalTnpPromo();
                        this.ListOrder();
                        this.ListOrder1();
                        this.menu= '';
                        this.note= '';
                        this.qtyBarang= 1;
                        this.post2.hargaMenu= '';
                        //this.cekStatusMeja()
                        //this.showModalMenu = false
                    });
                
            },
            PostTransaksi() {
              
              let totalinv = Math.floor((this.subtotal * this.pajak / 100 + this.subtotal) - (this.subtotaltp * this.diskon / 100)) + ((this.subtotal * this.pajak / 100 + this.subtotal) - (this.subtotaltp * this.diskon / 100)) * this.taxDebit / 100;
              if(this.totalBayar < totalinv){
                alert('Jumlah Bayar Kurang Dari Total Invoice');
                }else{
                  // totalBayar = this.totalBayar;
                  this.tombolBayar = false;
                  let uri = '/api/addTransaksi/store';
                  this.axios.post(uri, 
                  {
                      noNota: this.noNota,
                      noMeja: this.post.id,
                      pelanggan: this.pelanggan,
                      tglNota: this.tglNota,
                      taxNota: Math.floor(this.subtotal * this.pajak / 100),
                      chargeNota: Math.floor((this.subtotal * this.pajak / 100 + this.subtotal) - (this.subtotaltp * this.diskon / 100)) * this.taxDebit / 100,
                      diskonNota: Math.floor(this.subtotaltp * this.diskon / 100),
                      totalNota: Math.floor((this.subtotal * this.pajak / 100 + this.subtotal) - (this.subtotaltp * this.diskon / 100)) + ((this.subtotal * this.pajak / 100 + this.subtotal) - (this.subtotaltp * this.diskon / 100)) * this.taxDebit / 100,
                      bayarNota: this.totalBayar,
                      userNota: this.$session.get('userId'),
                      waiterNota: this.post.name,
                      typeNota: this.pembayaran,
                      pax: this.post.paxMeja,
                      pajakPembayaran: this.pajak,
                      diskonPembayaran: this.diskon,
                      chargePembayaran: this.taxDebit,
                      noKartuPembayaran: this.noDebit,
                      
                      kembalianNota: Math.abs(this.totalBayar - (((this.subtotal * this.pajak / 100 + this.subtotal) - (this.subtotaltp * this.diskon / 100)) + ((this.subtotal * this.pajak / 100 + this.subtotal) - (this.subtotal * this.diskon / 100)) * this.taxDebit / 100)),
                      
                  }).then((response) => {
                          // this.$print(printMe);
                          // response.data.success === true ? this.tombolBayar = false : this.tombolBayar = true;
                          this.trxs = response.data.data.map((item, index) => ({
                            id: item.id || index,
                            nmBarangTmp: item.nmBarang,
                            qtyTmp: item.qty,
                            hrgJualTmp: item.hrgJual,
                            totalTmp: item.total
                          }));
                          this.printBill(() => {
                            setTimeout(() => {
                              window.location.href = '/meja';
                              this.tombolBayar = true;
                            }, 13000);
                          });
                          // this.totalBayar = '';
                  }).catch(error => {
                      alert('error! bro');
                      //console.log(error.response.message)
                  });
              
                }
            },
            // intervalFetchData: function () {
            // this.mytimer = setInterval(() => {    
            //     this.ListOrder();
            //     }, 3000);    
            // },
            PostSplit() {
              if (this.splitSaving) return;
              if (!this.splitNota.length) {
                alert('Pilih barang yang akan dibayar.');
                return;
              }
              if (this._splitTable !== String(this.$route.params.id) || this._splitInvoice !== this.noNota) {
                alert('Meja atau nomor nota berubah. Tutup dan buka kembali Split Payment.');
                return;
              }
              const group = this.groupNota + 1;
              const change = Math.floor(this.totalBayarS - ((this.totalItem * this.pajak / 100 + this.totalItem) - (this.totalItem * this.diskon / 100)));
              const items = this.splitNota.map(item => ({
                ...item,
                noNotaTmp: this.noNota,
                groupNot: group,
                bayarS: this.totalBayarS,
                kembalianS: change
              }));
              const formData = new FormData();
              formData.append('data', JSON.stringify(items));
              this.splitSaving = true;
              this._splitPosting = true;
              this.axios.post('/api/addSplit/store', formData)
                .then(response => {
                  if (!response.data || response.data.success !== true) {
                    throw new Error('Pembayaran split tidak berhasil disimpan.');
                  }
                  this._splitPosting = false;
                  this.groupNota = group;
                  this.printBillSplit(() => {
                    this.splitNota = [];
                    this.totalBayar = '';
                    this.totalBayarS = '';
                    this.splitSaving = false;
                  });
                }).catch(error => {
                  this._splitPosting = false;
                  console.error('Gagal menyimpan pembayaran split:', error);
                  alert('Pembayaran split belum dapat dipastikan. Tutup dan buka kembali Split Payment untuk memeriksa sebelum mengulangi.');
                });
            },
        },
        mounted () {
            //this.intervalFetchData1();
            //this.intervalFetchData();
            //this.bindings()
            //loadData.call(this)
            this.loadTotalTnpPromo();
            // if(this.isicart > 0){
            // window.onbeforeunload = function() { return "Your work will be lost."; };
            // }
            
        },

        beforeDestroy () {
            if (this._cleanupPrint) this._cleanupPrint();
            clearInterval(this.mytimer)
            console.log('detail bersih')
        },

        computed: {
          totalItem: function(){
              let sum = 0;
              for(let i = 0; i < this.splitNota.length; i++){
                sum += (parseFloat(this.splitNota[i].hrgJualTmp) * parseFloat(this.splitNota[i].qtyTmp));
              }

            return sum;
          },
          
}
        
    }
</script>
