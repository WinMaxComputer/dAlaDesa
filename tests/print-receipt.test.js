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
  const listeners = {};
  const attributes = {};
  const ticks = [];
  const alerts = [];
  const timers = [];
  const errors = [];
  const elements = {
    printMe: { cloneNode: deep => { assert.equal(deep, true); return { id: 'printMe' }; } },
    printMeSplit: { cloneNode: deep => { assert.equal(deep, true); return { id: 'printMeSplit' }; } }
  };
  const children = [];
  const document = {
    body: {
      getAttribute: name => attributes[name] || null,
      setAttribute: (name, value) => { attributes[name] = value; },
      removeAttribute: name => { delete attributes[name]; },
      appendChild: child => children.push(child),
      removeChild: child => children.splice(children.indexOf(child), 1)
    },
    getElementById: id => elements[id],
    createElement: () => ({
      children: [],
      appendChild(child) { this.children.push(child); }
    })
  };
  const window = {
    addEventListener: (name, listener) => { listeners[name] = listener; },
    removeEventListener: name => { delete listeners[name]; },
    print: () => {},
    location: {}
  };
  const context = {
    component: null, document, window, DatePicker: {}, VueSingleSelect: {}, Print: {},
    alert: message => alerts.push(message),
    console: { error: (...args) => errors.push(args) },
    setTimeout: (callback, delay) => timers.push({ callback, delay }),
    localStorage: { removeItem: () => {}, setItem: () => {} },
    FormData: class { append() {} }
  };
  vm.runInNewContext(script, context);
  const instance = {
    ...context.component.methods,
    $nextTick: callback => ticks.push(callback),
    $session: { get: () => 'user' },
    post: { id: 1 },
    subtotal: 100,
    subtotaltp: 100,
    pajak: 0,
    diskon: 0,
    taxDebit: 0,
    totalBayar: 100
  };
  return { instance, document, window, listeners, ticks, alerts, timers, elements, errors, children };
}

for (const [method, target] of [['printBill', 'bill'], ['printBillSplit', 'split']]) {
  test(`${target} waits for rendering and keeps the print target until afterprint`, () => {
    const env = setup();
    let completed = 0;
    let printed = 0;
    env.window.print = () => {
      printed++;
      assert.equal(env.document.body.getAttribute('data-print-target'), target);
      assert.equal(env.children[0].id, 'receipt-print-container');
      assert.equal(env.children[0].children[0].id, target === 'bill' ? 'printMe' : 'printMeSplit');
    };
    env.instance[method](() => completed++);
    assert.equal(printed, 0);
    env.ticks.shift()();
    assert.equal(printed, 1);
    assert.equal(completed, 0);
    assert.equal(env.document.body.getAttribute('data-print-target'), target);
    env.listeners.afterprint();
    assert.equal(env.document.body.getAttribute('data-print-target'), null);
    assert.equal(completed, 1);
    assert.equal(env.listeners.afterprint, undefined);
    assert.equal(env.children.length, 0);
  });
}

test('print failure restores the previous target and warns without completing', () => {
  const env = setup();
  let completed = false;
  env.document.body.setAttribute('data-print-target', 'previous');
  env.window.print = () => { throw new Error('print unavailable'); };
  env.instance.printBill(() => { completed = true; });
  env.ticks.shift()();
  assert.equal(env.document.body.getAttribute('data-print-target'), 'previous');
  assert.equal(env.listeners.afterprint, undefined);
  assert.equal(env.children.length, 0);
  assert.equal(completed, false);
  assert.match(env.alerts[0], /Pembayaran sudah tersimpan/);
  assert.equal(env.errors.length, 1);
});

test('handles browsers that dispatch afterprint synchronously', () => {
  const env = setup();
  let completed = 0;
  env.document.body.setAttribute('data-print-target', 'previous');
  env.window.print = () => env.listeners.afterprint();
  env.instance.printBill(() => completed++);
  env.ticks.shift()();
  assert.equal(completed, 1);
  assert.equal(env.document.body.getAttribute('data-print-target'), 'previous');
  assert.equal(env.listeners.afterprint, undefined);
});

test('warns when the receipt is not available instead of opening a blank preview', () => {
  const env = setup();
  let printed = false;
  delete env.elements.printMe;
  env.window.print = () => { printed = true; };
  env.instance.printBill();
  env.ticks.shift()();
  assert.equal(printed, false);
  assert.match(env.alerts[0], /Nota tidak tersedia/);
});

test('successful payment renders the saved items before printing and redirects only after preview', async () => {
  const env = setup();
  env.instance.axios = {
    post: () => Promise.resolve({ data: { data: [{ id: 1, nmBarang: 'Nasi', qty: 1, hrgJual: 100, total: 100 }] } })
  };
  env.instance.PostTransaksi();
  await Promise.resolve();
  assert.equal(env.instance.trxs[0].nmBarangTmp, 'Nasi');
  assert.equal(env.timers.length, 0);
  env.ticks.shift()();
  assert.equal(env.timers.length, 0);
  env.listeners.afterprint();
  assert.equal(env.timers[0].delay, 13000);
});

test('split payment retains receipt data until after preview', async () => {
  const env = setup();
  env.instance.splitNota = [{ id: 1 }];
  env.instance.totalItem = 100;
  env.instance.totalBayarS = 100;
  env.instance.$route = { params: { id: 1 } };
  env.instance.noNota = 'INV-1';
  env.instance._splitTable = '1';
  env.instance._splitInvoice = 'INV-1';
  env.instance.groupNota = 0;
  env.instance.axios = { post: () => Promise.resolve({ data: { success: true } }) };
  env.instance.PostSplit();
  await Promise.resolve();
  env.ticks.shift()();
  assert.equal(env.instance.totalBayar, 100);
  assert.equal(env.instance.splitNota.length, 1);
  env.listeners.afterprint();
  assert.equal(env.instance.totalBayar, '');
  assert.equal(env.instance.splitNota.length, 0);
  assert.equal(env.instance.splitSaving, false);
});
