const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');
const compiler = require('vue-template-compiler');

const source = fs.readFileSync(path.join(__dirname, '..', 'resources', 'js', 'components', 'meja', 'Detail.vue'), 'utf8');
const script = compiler.parseComponent(source).script.content
  .replace(/^\s*import .+$/gm, '')
  .replace('export default {', 'component = {');

function setup() {
  const alerts = [];
  const posts = [];
  const records = {};
  const orders = {};
  let printComplete;
  const context = {
    component: null, DatePicker: {}, VueSingleSelect: {}, Print: {},
    console: { error() {} },
    alert: message => alerts.push(message),
    history: { pushState() {}, go() {} },
    location: { href: 'http://localhost/' },
    window: {},
    FormData: class {
      append(key, value) { this[key] = value; }
    }
  };
  vm.runInNewContext(script, context);
  const instance = {
    ...context.component.methods,
    $route: { params: { id: '1' } },
    $set: (array, index, value) => { array[index] = value; },
    noNota: 'INV-1', splitNota: [], crt: [], qtySplit: [],
    splitSaving: false, splitLoading: false, groupNota: 0,
    pajak: 0, diskon: 0, totalBayarS: 100,
    get totalItem() { return this.splitNota.reduce((sum, item) => sum + item.qtyTmp * item.hrgJualTmp, 0); },
    axios: {
      post: (url, body) => {
        if (url.startsWith('/api/transaksi/')) {
          return Promise.resolve({ data: { success: true, data: orders[url.split('/').pop()] || [] } });
        }
        posts.push(JSON.parse(body.data));
        return Promise.resolve({ data: { success: true } });
      },
      get: url => Promise.resolve({ data: { success: true, databarang: records[decodeURIComponent(url.split('/').pop())] || [] } })
    },
    printBillSplit: callback => { printComplete = callback; }
  };
  return { instance, alerts, orders, records, posts, finishPrint: () => printComplete() };
}

function order(table, id, code, name, qty) {
  return { id, noMejaTmp: table, noNotaTmp: `INV-${table}`, kdBarangTmp: code, nmBarangTmp: name, qtyTmp: qty, hrgJualTmp: 100 };
}

test('split uses the current table and subtracts previously paid quantities', async () => {
  const env = setup();
  env.orders['1'] = [order('1', 1, 'A', 'Nasi', 3)];
  env.orders['2'] = [order('2', 2, 'B', 'Mie', 2)];
  env.records['INV-1'] = [{ noMeja: '1', kdBarang: 'A', qtyBarang: 1, groupNota: 2 }];

  await env.instance.opensplit();
  assert.equal(env.instance.crt[0].nmBarangTmp, 'Nasi');
  assert.equal(env.instance.crt[0].qtyTmp, 2);
  assert.equal(env.instance.groupNota, 2);
  env.instance.qtySplit[0] = 1;
  env.instance.updateItem(1, 0);

  env.instance.$route.params.id = '2';
  env.instance.noNota = 'INV-2';
  await env.instance.opensplit();
  assert.equal(env.instance.crt.length, 1);
  assert.equal(env.instance.crt[0].nmBarangTmp, 'Mie');
  assert.equal(env.instance.crt[0].qtyTmp, 2);
  assert.equal(env.instance.splitNota.length, 0);
});

test('payment prints selected items and reopening uses the saved split from the server', async () => {
  const env = setup();
  env.orders['1'] = [order('1', 1, 'A', 'Nasi', 3), order('1', 2, 'B', 'Mie', 1)];
  await env.instance.opensplit();
  env.instance.qtySplit[0] = 2;
  env.instance.updateItem(1, 0);
  env.instance.PostSplit();
  await Promise.resolve();
  assert.equal(env.posts[0].length, 1);
  assert.equal(env.posts[0][0].nmBarangTmp, 'Nasi');
  assert.equal(env.posts[0][0].qtyTmp, 2);
  assert.equal(env.posts[0][0].noNotaTmp, 'INV-1');
  assert.equal(env.posts[0][0].groupNot, 1);
  assert.equal(env.instance.splitNota[0].nmBarangTmp, 'Nasi');
  env.finishPrint();
  env.records['INV-1'] = [{ noMeja: '1', kdBarang: 'A', qtyBarang: 2, groupNota: 1 }];
  await env.instance.opensplit();
  assert.deepEqual(Array.from(env.instance.crt, item => item.qtyTmp), [1, 1]);
  assert.equal(env.instance.splitNota.length, 0);
  assert.equal(env.instance.groupNota, 1);
});

test('reopening retains an unpaid selection and incorporates new orders', async () => {
  const env = setup();
  env.orders['1'] = [order('1', 1, 'A', 'Nasi', 2)];
  await env.instance.opensplit();
  env.instance.qtySplit[0] = 1;
  env.instance.updateItem(1, 0);
  env.orders['1'] = [order('1', 1, 'A', 'Nasi', 3), order('1', 2, 'B', 'Mie', 1)];
  await env.instance.opensplit();
  assert.deepEqual(Array.from(env.instance.crt, item => item.qtyTmp), [2, 1]);
  assert.equal(env.instance.splitNota[0].qtyTmp, 1);
});

test('rejects invalid quantities and inconsistent payment records', async () => {
  const env = setup();
  env.orders['1'] = [order('1', 1, 'A', 'Nasi', 2)];
  await env.instance.opensplit();
  env.instance.qtySplit[0] = 3;
  env.instance.updateItem(1, 0);
  assert.equal(env.instance.crt[0].qtyTmp, 2);
  assert.equal(env.instance.splitNota.length, 0);
  env.instance.qtySplit[0] = 1;
  env.instance.updateItem(1, 0);
  env.instance.batalItem(1);
  assert.equal(env.instance.crt[0].qtyTmp, 2);
  assert.equal(env.instance.splitNota.length, 0);
  env.records['INV-1'] = [{ noMeja: '2', kdBarang: 'A', qtyBarang: 1, groupNota: 1 }];
  env.instance.showModalSplit = false;
  await env.instance.opensplit();
  assert.equal(env.instance.showModalSplit, false);
  assert.match(env.alerts[env.alerts.length - 1], /tidak sesuai dengan meja/);
});

test('failed or uncertain payment remains locked until the server is rechecked', async () => {
  const env = setup();
  env.orders['1'] = [order('1', 1, 'A', 'Nasi', 1)];
  await env.instance.opensplit();
  env.instance.qtySplit[0] = 1;
  env.instance.updateItem(1, 0);
  env.instance.axios.post = () => Promise.reject(new Error('timeout'));
  env.instance.PostSplit();
  await new Promise(resolve => setImmediate(resolve));
  assert.equal(env.instance.splitSaving, true);
  assert.match(env.alerts[0], /belum dapat dipastikan/);
  env.records['INV-1'] = [{ noMeja: '1', kdBarang: 'A', qtyBarang: 1, groupNota: 1 }];
  env.instance.axios.post = url => Promise.resolve({ data: { success: true, data: env.orders[url.split('/').pop()] } });
  await env.instance.opensplit();
  assert.equal(env.instance.splitSaving, false);
  assert.equal(env.instance.crt[0].qtyTmp, 0);
  assert.equal(env.instance.splitNota.length, 0);
});
