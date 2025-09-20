<?php

use App\Http\Controllers\CAuth;
use App\Http\Controllers\CBebanUsaha;
use App\Http\Controllers\CCategory;
use App\Http\Controllers\CProduct;
use App\Http\Controllers\CSupplier;
use App\Http\Controllers\CUom;
use App\Http\Controllers\CCustomer;
use App\Http\Controllers\CDashboard;
use App\Http\Controllers\CEkspedisi;
use App\Http\Controllers\CEmployee;
use App\Http\Controllers\CLaporanBeliBarang;
use App\Http\Controllers\CMutasiCustomer;
use App\Http\Controllers\COpnameSatuan;
use App\Http\Controllers\COrder;
use App\Http\Controllers\CPembayaran;
use App\Http\Controllers\CPembukuan;
use App\Http\Controllers\CPendapatanusaha;
use App\Http\Controllers\CPiutang;
use App\Http\Controllers\CPosBebanUsaha;
use App\Http\Controllers\CPosPendapatan;
use App\Http\Controllers\CPrivilege;
use App\Http\Controllers\CReturjual;
use App\Http\Controllers\CReturbeli;
use App\Http\Controllers\CSale;
use App\Http\Controllers\CStock;
use Illuminate\Support\Facades\Route;

Route::view('/password',   'auth.update'            );
Route::view('/guide',      'z_guide'                );
Route::view('/nota',       'nota'                   );
Route::view('/password',   'auth.update'            );
Route::view('/transaksi',  'transaksi/transaksilain');
Route::view('/guide',      'z_guide'                );
Route::view('/notaretur',  'nota_retur'             );
Route::view('/setting',    'master/setting'         );
Route::view('/notabaru', 'notabaru');


Route::controller(CPrivilege::class)->group(function () {
    Route::get ('/sessions',   'sessions');
    Route::get ('/user',       'index'   );
    Route::post('/user-store', 'store'   );
    Route::get ('/user-akses', 'akses'   );
});

Route::controller(CStock::class)->group(function () {
    Route::get ('/laporanstokbarang',             'index'           )->name('stock_barang');
    Route::get ('/laporanstokbarangcetak',        'indexcetak'      );
    Route::get ('/laporanstokbaranghistory',      'indexHistory'    )->name('stock_barang_history');
    Route::get ('/inoutbarang',                   'inoutbarang'     )->name('stock_barang');
    Route::get ('/inoutbarang-detail',            'detail'          );
});

Route::controller(CDashboard::class)->group(function () {
    Route::get ('/dashboard', 'index');
});

Route::controller(CProduct::class)->group(function () {
    Route::get ('/master-produk',              'index'        )->name('produk');
    Route::post('/master-produk/store',        'store'        );
    Route::post('/master-produk/firststock',   'fstock'       );
    Route::post('/master-produk/update',       'update'       );
    Route::get ('/master-produk/visible/{id}', 'visible'      );
    Route::get ('/master-produk/edit',         'edit'         );
    Route::get ('/migrasi',                    'migrasi'      );
    Route::get ('/migrasi-stock',              'stock'        );
    Route::get ('/migrasi-store',              'mstore'       );
    Route::get ('/opname',                     'opname'       )->name('penyesuaian_stock');
    Route::post('/opname-store',               'storeopname'  );
    Route::post('/opname-update',              'updateopname' );
    Route::post('/opname-approve',             'approveopname');
    Route::get ('/opname-list',                'listopname'   );
    Route::get ('/pricelist',                  'pricelist'    )->name('pricelist');
    Route::get ('/getproduct/{id}',            'getProduct'   )->name('pricelist');
});

Route::controller(CUom::class)->group(function () {
    Route::get ('/master-satuan',              'index'  )->name('satuan');
    Route::post('/master-satuan/store',        'store'  );
    Route::post('/master-satuan/update',       'update' );
    Route::post('/master-satuan/visible/{id}', 'visible');
});

Route::controller(CCategory::class)->group(function () {
    Route::get ('/master-kategori',              'index'  )->name('kategori_produk');
    Route::post('/master-kategori/store',        'store'  );
    Route::post('/master-kategori/update',       'update' );
    Route::get ('/master-kategori/visible/{id}', 'visible');
});

Route::controller(CSupplier::class)->group(function () {
    Route::get ('/master-supplier',              'index'  )->name('supplier');
    Route::post('/master-supplier/store',        'store'  );
    Route::post('/master-supplier/update',       'update' );
    Route::post('/master-supplier/visible/{id}', 'visible');
});

Route::controller(CCustomer::class)->group(function () {
    Route::get ('/master-customer',              'index'  )->name('customer');
    Route::post('/master-customer/store',        'store'  );
    Route::post('/master-customer/update',       'update' );
    Route::post('/master-customer/visible/{id}', 'visible');
    //Route::get ('/master-customer/plafon',       'plafon' );
});

Route::controller(CEmployee::class)->group(function () {
    Route::get ('/master-pegawai',              'index'  )->name('pegawai');
    Route::post('/master-pegawai/store',        'store'  );
    Route::post('/master-pegawai/update',       'update' );
    Route::get ('/master-pegawai/visible/{id}', 'visible');
});

Route::controller(CAuth::class)->group(function () {
    Route::get ('/',                    'index' );
    Route::post('/login',               'login' );
    Route::get ('/logout',              'logout');
    Route::post('/password-update',     'update');
    Route::get ('/password-reset/{id}', 'reset' );
});

Route::controller(COrder::class)->group(function () {
    Route::get ('/order',           'index'       )->name('beli');
    Route::post('/order-store',     'store'       );
    Route::get ('/order-edit',      'edit'        );
    Route::post('/order-update',    'update'      );
    Route::get ('/order-list ',     'list'        );
    Route::get ('/order-price',     'price'       );
    Route::get ('/order-invoice',   'invoice'     );
    Route::post('/order-product',   'addProduct'  );
    Route::post('/order-supplier',  'addSupplier' );
    Route::post('/order-ekspedisi', 'addEkspedisi');
});

Route::controller(CSale::class)->group(function () {
    Route::get ('/sale',                'index'         )->name('jual');
    Route::post('/sale-store',          'store'         );
    Route::get ('/sale-edit',           'edit'          );
    Route::post('/sale-update',         'update'        );
    Route::post('/sale-destroy',        'destroy'       );
    Route::get ('/sale-product',        'prodList'      );
    Route::post('/sale-ongkir',         'ongkir'        );
    Route::get ('/sale-invoice',        'invoice'       );
    Route::get ('/sale-faktur',         'faktur'        );
    Route::get ('/sale-print',          'print'         );
    Route::get ('/sale-pending',        'pending'       );
    Route::get ('/sale-search',         'search'        );
    Route::get ('/sale-additem',        'item'          );
    Route::post('/sale-save-customer',  'savecustomer'  );
    Route::post('/sale-save-ekspedisi', 'saveekspedisi' );
    Route::post('/sale-save-salesman',  'savesalesman'  );
    Route::get ('/sale-nofaktur',       'nofaktur'      );
    Route::post('/sale-update-plafon',  'updateplafon'  );
    Route::get ('/sale-old-price',      'oldprice'      );
});

Route::controller(CPembayaran::class)->group(function () {
    Route::get ('/pembayaranbeli',                        'index'  )->name('pembayaran_beli');
    Route::get ('/pembayaranjual',                        'index2' )->name('pembayaran_jual');
    Route::get ('/pembayaranbeli-nota',                   'nota'   );
    Route::get ('/pembayaranjual-nota',                   'nota2'  );
    Route::get ('/pembayaranbeli-detail',                 'detail' );
    Route::get ('/pembayaranjual-detail',                 'detail2');
    Route::post('/pembayaranbeli/store',                  'store'  );
    Route::post('/pembayaranjual/store',                  'store2' );
    Route::post('/transaksi-pembayaranbeli/store',        'store'  );
    Route::post('/transaksi-pembayaranbeli/update',       'update' );
    Route::get ('/transaksi-pembayaranbeli/visible/{id}', 'visible');
});

Route::controller(CEkspedisi::class)->group(function () {
    Route::get ('/master-ekspedisi',         'index' )->name('ekspedisi');
    Route::post('/master-ekspedisi/store',   'store' );
    Route::post('/master-ekspedisi/update',  'update');
});

Route::controller(CBebanUsaha::class)->group(function () {
    Route::get ('/master-beban',         'index' )->name('beban_usaha');
    Route::post('/master-beban/store',   'store' );
    Route::post('/master-beban/update',  'update');

});

Route::controller(CPendapatanusaha::class)->group(function(){
    Route::get ('/master-pendapatanusaha',         'index' )->name('pendapatan_usaha');
    Route::post('/master-pendapatanusaha/store',   'store' );
    Route::post('/master-pendapatanusaha/update',  'update');
});

Route::controller(CPosBebanUsaha::class)->group(function () {
    Route::get ('/master-posbebanusaha',         'index' )->name('pos_beban_usaha');
    Route::post('/master-posbebanusaha/store',   'store' );
    Route::post('/master-posbebanusaha/update',  'update');
});

Route::controller(CPosPendapatan::class)->group(function () {
    Route::get ('/master-pospendapatan',         'index' )->name('pos_pendapatan_usaha');
    Route::post('/master-pospendapatan/store',   'store' );
    Route::post('/master-pospendapatan/update',  'update');
});

Route::controller(CReturbeli::class)->group(function () {
    Route::get ('/order-returbeli',   'index'         )->name('retur_beli');
    Route::get ('/order-listnota',    'list'          );
    Route::get ('/order-listbarang',  'barang'        );
    Route::post('/order-retur/store', 'store'         );
    Route::get ('/order-retur/list',  'listR'         );
    Route::get ('/order-retur-invoice',  'invoice'    );
    Route::get ('/order-retur/statusbarang', 'status' );

});

Route::controller(CReturjual::class)->group(function () {
    Route::get ('/sale-retur',              'index'        )->name('retur_jual');
    Route::get ('/sale-listnota',           'list'         );
    Route::get ('/sale-listbarang',         'barang'       );
    Route::post('/sale-retur/store',        'store'        );
    Route::get ('/sale-retur/list',         'listReturSale');
    Route::get ('/sale-retur-invoice',      'invoice'      );
    Route::get ('/sale-retur/statusbarang', 'status'       );
});

Route::controller(CPembukuan::class)->group(function () {
    Route::get ('/pembukuan-besar',               'bukubesar')->name('buku_besar');
    Route::get ('/pembukuan-besar/query',         'bbq'      );
    Route::get ('/pembukuan-labarugi',            'labarugi' )->name('laba/rugi_usaha');
    Route::get ('/pembukuan-labarugi/query',      'lrq'      );
    Route::get ('/pembukuan-bukubantu',           'bukubantu')->name('buku_besar_pembantu');
    Route::get ('/pembukuan-bukubantu/query',     'buq'      );
    Route::get ('/pembukuan-neraca',              'neraca'   )->name('neraca');
    Route::get ('/pembukuan-neraca/query',        'nrq'      );
    Route::get ('/pembukuan-sales',               'sls'      )->name('laporan_penjualan');
    Route::get ('/pembukuan-sales/query',         'slq'      );
    Route::get ('/pembukuan-sales-grouped',       'slsg'     )->name('laporan_penjualan');
    Route::get ('/pembukuan-sales-grouped/query', 'slgq'     );
    Route::get ('/pembukuan-order',               'ord'      )->name('laporan_pembelian');
    Route::get ('/pembukuan-order/query',         'ordq'     );
    Route::get ('/pembukuan-barang',              'slsp'     )->name('laporan_penjualan_barang');
    Route::get ('/pembukuan-barang/query',        'slspq'    );
});

Route::controller(CPiutang::class)->group(function(){
    Route::get ('/piutang',        'index' );
    Route::post('/piutang-search', 'search');
});

Route::controller(COpnameSatuan::class)->group(function(){
    Route::get ('/opname-satuan',       'index');
    Route::post('/opname-satuan-store', 'store');
});

Route::controller(CLaporanBeliBarang::class)->group(function(){
    Route::get('/lap-pembelian-produk', 'index');
    Route::get('/lap-pembelian-produk-query', 'query');
});

Route::controller(CMutasiCustomer::class)->group(function(){});
