<?php

use App\Http\Controllers\activitylogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Critical_StockController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InboundOrderController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\OutboundOrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductLocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//route / otomatically redirects to /login
Route::redirect('/', '/login');
//route register is disabled otomatically redirects to /login
Route::redirect('/register', '/login');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:administrator'])->prefix('admin')->name('admin.')->group(function () {
    //route for admin dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    //profile routes
    Route::get('/admin/profile/edit', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::patch('/admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::put('password', [ProfileController::class, 'updatepassword'])->name('password.update2');
    //settings routes
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::patch('/settings', [SettingController::class, 'update'])->name('settings.update');
    // Resource route for products
    Route::resource('products', ProductController::class);
    // Additional route for DataTables server-side processing
    Route::get('/product/data', [ProductController::class, 'data'])->name('admin.product.data');
    Route::get('/units/data', [UnitController::class, 'data'])->name('admin.units.data');
    // Resource route for units
    Route::resource('units', UnitController::class);
    // Resource route for categories
    Route::resource('categories', CategoryController::class);
    // Route untuk DataTables AJAX Category
    Route::get('/category/data', [CategoryController::class, 'data'])->name('category.data');
    // Resource route for suppliers
    Route::resource('suppliers', SupplierController::class);
    // Route untuk DataTables AJAX Supplier
    Route::get('/supplier/data', [SupplierController::class, 'data'])->name('supplier.data');
    // Resource route for customers
    Route::resource('customers', CustomerController::class);
    // Route untuk DataTables AJAX Customer
    Route::get('/customer/data', [CustomerController::class, 'data'])->name('customer.data');
    // Resource route for warehouses
    Route::resource('warehouses', WarehouseController::class);
    // Route untuk DataTables AJAX Warehouse
    Route::get('/warehouse/data', [WarehouseController::class, 'data'])->name('warehouse.data');
    // Activity Log routes
    Route::get('/activitylog', [activitylogController::class, 'index'])->name('activitylog.index');
    Route::get('/activitylog/data', [activitylogController::class, 'Data'])->name('activitylog.data');
    Route::get('/activitylog/{id}', [activitylogController::class, 'show'])->name('activitylog.show');
    Route::get('/activitylog/del/{id}', [activitylogController::class, 'destroy'])->name('activitylog.delete');
    // Inventory routes
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/data', [InventoryController::class, 'data'])->name('inventory.data');
    //Inbound Order Routes
    Route::get('inboundorders/data', [InboundOrderController::class, 'data'])->name('inbound-orders.data');
    Route::get('inboundorders/{inboundOrder}/printpdf', [InboundOrderController::class, 'printPdf'])->name('inbound-orders.print_pdf');
    Route::resource('inboundorders', InboundOrderController::class);
    //Outbound Order Routes
    Route::get('outboundorders/data', [OutboundOrderController::class, 'data'])->name('outbound-orders.data');
    Route::get('outbound-orders/{outboundOrder}/print-pdf', [OutboundOrderController::class, 'printPdf'])->name('outbound-orders.print_pdf');
    Route::resource('outboundorders', OutboundOrderController::class);
    // Critical Stock Route
    Route::get('/stock/critical', [Critical_StockController::class, 'criticalStock'])->name('stock.critical');
    // Generate General Report
    Route::get('generate/report', [AdminController::class, 'generateGeneralReport'])->name('generate.report');
    // Users Management
    Route::resource('Users', UsersController::class);
    // Users DataTables route
    Route::get('/users/data', [UsersController::class, 'getData'])->name('users.data');
    // Stock Opname Routes
    Route::get('/stockopname', [StockOpnameController::class, 'index'])->name('stockopname.index');
    Route::get('/stockopname/data', [StockOpnameController::class, 'getProductsData'])->name('stockopname.data');
    Route::post('/stockopname/store', [StockOpnameController::class, 'store'])->name('stockopname.store');
    // Product Location Routes
    Route::resource('product_locations', App\Http\Controllers\ProductLocationController::class);
    Route::get('/product_location/data', [App\Http\Controllers\ProductLocationController::class, 'data'])->name('product_locations.data');
});

// Manager Routes
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    //route for manager dashboard
    Route::get('/dashboard', [App\Http\Controllers\ManagerController::class, 'index'])->name('manager.dashboard');
    // Generate General Report
    Route::get('generate/manager/report', [ManagerController::class, 'generateGeneralReport'])->name('generate.report');
    //profile routes
    Route::get('/profile/edit', [ProfileController::class, 'edit2'])->name('manager.profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update2'])->name('manager.profile.update');
    Route::put('/password', [ProfileController::class, 'updatepassword2'])->name('password.update.manager');
    //Inbound Order Creation Routes
    Route::get('/inbound-orders', [InboundOrderController::class, 'index2'])->name('manager.inboundorders.index');
    Route::get('/inbound-orders/data', [InboundOrderController::class, 'data2'])->name('manager.inboundorders.data');
    Route::get('/inbound-orders/create', [InboundOrderController::class, 'create2'])->name('manager.inboundorders.create');
    Route::post('/inboundorders/store', [InboundOrderController::class, 'store2'])->name('inboundorders.store');
    Route::get('/inbound-orders/{inbound_order}', [InboundOrderController::class, 'show2'])->name('manager.inboundorders.show');
    Route::put('/inbound-orders/{inbound_order}', [InboundOrderController::class, 'update2'])->name('manager.inboundorders.update');
    Route::delete('/inbound-orders/{inbound_order}', [InboundOrderController::class, 'destroy2'])->name('manager.inboundorders.destroy');
    Route::get('/inbound-orders/{inboundOrder}/print-pdf', [InboundOrderController::class, 'printPdf2'])->name('manager.inboundorders.print_pdf');
    //Inbound Order Creation Routes
    Route::get('/outbound-orders', [OutboundOrderController::class, 'index2'])->name('manager.outboundorders.index');
    Route::get('/outbound-orders/data', [OutboundOrderController::class, 'data2'])->name('manager.outboundorders.data');
    Route::get('/outbound-orders/create', [OutboundOrderController::class, 'create2'])->name('manager.outboundorders.create');
    Route::post('/outboundorders/store', [OutboundOrderController::class, 'store2'])->name('outboundorders.store');
    Route::get('/outbound-orders/{Outbound_order}', [OutboundOrderController::class, 'show2'])->name('manager.outboundorders.show');
    Route::put('/outbound-orders/{outbound_order}', [OutboundOrderController::class, 'update2'])->name('manager.outboundorders.update');
    Route::delete('/outbound-orders/{outbound_order}', [OutboundOrderController::class, 'destroy2'])->name('manager.outboundorders.destroy');
    Route::get('/outbound-orders/{outboundOrder}/print-pdf', [OutboundOrderController::class, 'printPdf2'])->name('manager.outboundorders.print_pdf');
    // Inventory routes
    Route::get('/inventory', [InventoryController::class, 'index2'])->name('inventory.index');
    Route::get('/inventory/data', [InventoryController::class, 'data2'])->name('inventory.data');
    // Stock Opname Routes
    Route::get('/stockopname', [StockOpnameController::class, 'index2'])->name('stockopname.index');
    Route::get('/stockopname/data', [StockOpnameController::class, 'getProductsData2'])->name('stockopname.data');
    Route::post('/stockopname/store', [StockOpnameController::class, 'store2'])->name('stockopname.store');
    // Critical Stock Route
    Route::get('/stock/critical', [Critical_StockController::class, 'criticalStock2'])->name('stock.critical');
    // Resource route for products
    Route::get('/products', [ProductController::class, 'index2'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create2'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store2'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show2'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit2'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update2'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy2'])->name('products.destroy');
    Route::get('/product/data', [ProductController::class, 'data2'])->name('products.data');
    // unit routes
    Route::get('/units', [UnitController::class, 'index2'])->name('units.index');
    Route::get('/units/create', [UnitController::class, 'create2'])->name('units.create');
    Route::post('/units', [UnitController::class, 'store2'])->name('units.store');
    Route::get('/units/{unit}', [UnitController::class, 'show2'])->name('units.show');
    Route::get('/units/{unit}/edit', [UnitController::class, 'edit2'])->name('units.edit');
    Route::put( '/units/{unit}', [UnitController::class, 'update2'])->name('units.update');
    Route::delete('/units/{unit}', [UnitController::class, 'destroy2'])->name('units.destroy');
    Route::get('/unit/data', [UnitController::class, 'data2'])->name('units.data');
    // category routes
    Route::get('/categories', [CategoryController::class, 'index2'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create2'])->name('categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store2'])->name('categories.store');
    Route::get('/categories/{category}', [CategoryController::class, 'show2'])->name('categories.show');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit2'])->name('categories.edit');
    Route::put( '/categories/{category}', [CategoryController::class, 'update2'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy2'])->name('categories.destroy');
    Route::get('/categorie/data', [CategoryController::class, 'data2'])->name('categories.data');
    //supplier routes
    Route::get('/suppliers', [SupplierController::class, 'index2'])->name('suppliers.index');
    Route::get('/suppliers/create', [SupplierController::class, 'create2'])->name('suppliers.create');
    Route::post('/suppliers/store', [SupplierController::class, 'store2'])->name('suppliers.store');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show2'])->name('suppliers.show');
    Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit2'])->name('suppliers.edit');
    Route::put( '/suppliers/{supplier}', [SupplierController::class, 'update2'])->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy2'])->name('suppliers.destroy');
    Route::get('/supplier/data', [SupplierController::class, 'data2'])->name('suppliers.data');
    //customer routes
    Route::get('/customers', [CustomerController::class, 'index2'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create2'])->name('customers.create');
    Route::post('/customers/store', [CustomerController::class, 'store2'])->name('customers.store');
    Route::get('/customers/{customer}', [CustomerController::class, 'show2'])->name('customers.show');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit2'])->name('customers.edit');
    Route::put( '/customers/{customer}', [CustomerController::class, 'update2'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy2'])->name('customers.destroy');
    Route::get('/customer/data', [CustomerController::class, 'data2'])->name('customers.data');
    //warehouse routes
    Route::get('/warehouses', [WarehouseController::class, 'index2'])->name('warehouses.index');
    Route::get('/warehouses/create', [WarehouseController::class, 'create2'])->name('warehouses.create');
    Route::post('/warehouses/store', [WarehouseController::class, 'store2'])->name('warehouses.store');
    Route::get('/warehouses/{warehouse}', [WarehouseController::class, 'show2'])->name('warehouses.show');
    Route::get('/warehouses/{warehouse}/edit', [WarehouseController::class, 'edit2'])->name('warehouses.edit');
    Route::put( '/warehouses/{warehouse}', [WarehouseController::class, 'update2'])->name('warehouses.update');
    Route::delete('/warehouses/{warehouse}', [WarehouseController::class, 'destroy2'])->name('warehouses.destroy');
    Route::get('/warehouse/data', [WarehouseController::class, 'data2'])->name('warehouses.data');
    //product location routes
    Route::get('/productlocation', [ProductLocationController::class, 'index2'])->name('productlocation.index');
     Route::get('/productlocation/create', [ProductLocationController::class, 'create2'])->name('productlocation.create');
    Route::post('/productlocation/store', [ProductLocationController::class, 'store2'])->name('productlocation.store');
    Route::get('/productlocation/{productlocation}', [ProductLocationController::class, 'show2'])->name('productlocation.show');
    Route::get('/productlocation/{productlocation}/edit', [ProductLocationController::class, 'edit2'])->name('productlocation.edit');
    Route::put( '/productlocation/{productlocation}', [ProductLocationController::class, 'update2'])->name('productlocation.update');
    Route::delete('/productlocation/{productlocation}', [ProductLocationController::class, 'destroy2'])->name('productlocation.destroy');
    Route::get('/product_location/data', [ProductLocationController::class,'data2'])->name('productlocations.data');
});

//staff routes
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
      //profile routes
    Route::get('/profile/edit', [ProfileController::class, 'edit3'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update3'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatepassword3'])->name('password.update');
    //Inbound Order Creation Routes
    Route::get('/inbound-orders', [InboundOrderController::class, 'index3'])->name('inboundorders.index');
    Route::get('/inbound-orders/{inbound_order}', [InboundOrderController::class, 'show3'])->name('inboundorders.show');
    Route::put('/inbound-orders/{inbound_order}', [InboundOrderController::class, 'inboundOrdersReceive'])->name('inboundorders.recieve');
    //Outbound Order Creation Routes
    Route::get('/outbound-orders', [OutboundOrderController::class, 'outboundOrdersIndex'])->name('outboundorders.index');
    Route::get('/outbound-orders/{id}', [OutboundOrderController::class, 'outboundOrdersShow'])->name('outboundorders.show');
    Route::post('/outbound-orders/{id}/process', [OutboundOrderController::class, 'outboundOrdersProcess'])->name('outboundorders.process');
    //product stock
    Route::get('/product/stock', [ProductController::class, 'productStockIndex'])->name('productstock.index');
    //stock opname
    Route::get('/stockopname', [ProductController::class, 'stockOpnameIndex'])->name('stockopname.index');
    Route::post('/stockopname/adjust', [ProductController::class, 'stockOpnameAdjustStore'])->name('stockopname.adjustStore');
    //product location
    Route::get('/product-location', [ProductLocationController::class, 'productLocationIndex'])->name('productlocation.index');
});
