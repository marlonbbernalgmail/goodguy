<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\DeliveryProductsController;
use App\Http\Controllers\GroceryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UploadsController;
use App\Http\Controllers\CocacolaController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\JtiController;
use App\Http\Controllers\SmbController;
use App\Http\Controllers\SController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\PriceTagController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\RcController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/test/ai', [\App\Http\Controllers\Test\AiController::class, 'index']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/', function () {
        return inertia('App');
    });

    Route::prefix('delivery')->group(function () {
        Route::controller(DeliveryController::class)->group(function () {
            Route::get('/', 'home');
            Route::get('/batch', 'batch');
            Route::get('/newBatch', 'newBatch');
            Route::post('/addCustomer', 'addCustomer');
            Route::get('/createOrder/{id}', 'createOrder');
            Route::post('/addCustomerOrder', 'addCustomerOrder');
            Route::post('/updateSpecialStatus', 'updateSpecialStatus');
            Route::get('/batchOrdersSummary/{id}', 'batchOrdersSummary');
            Route::get('/batches', 'batches');
            Route::get('/printReceipt/{batch_customer_id}', 'printReceipt');
            Route::post('/deleteOrder', 'deleteOrder');

            Route::middleware(['role:super admin'])->group(function () {
                Route::post('/deleteBatch/{id}', 'deleteBatch');
            });

            Route::middleware(['role:super admin,admin'])->group(function () {
                Route::post('/markCompleted/{id}', 'markCompleted');
                Route::post('/toggleLock/{id}', 'toggleLock');
            });
        });
    });


    // Route::get('/customer-create', function () {
    //     return inertia('CustomerCreate');
    // });
    Route::get('/customer-create', [CustomerController::class, 'index']);
    Route::post('/customer-create', [CustomerController::class, 'create_customer']);
    Route::get('/batches', [BatchController::class, 'index']);
    Route::post('/batch-create', [BatchController::class, 'create']);
    Route::get('/batch', [BatchController::class, 'batch']);
    // Route::get('/new-order', [BatchController::class, 'new_order']);
    Route::post('/batch-add-customer', [BatchController::class, 'add_customer']);
    Route::get('/create-order', [BatchController::class, 'create_order']);
    Route::get('/delivery-products', [DeliveryProductsController::class, 'index'])->name('delivery-products');
    Route::get('/edit-delivery-product', [DeliveryProductsController::class, 'edit']);
    Route::post('/update-delivery-product', [DeliveryProductsController::class, 'update']);
    Route::post('/delivery-product-create', [DeliveryProductsController::class, 'create']);
    Route::post('/add-customer-order', [BatchController::class, 'add_customer_order']);
    Route::post('/delivery-update-qty', [BatchController::class, 'update_qty']);
    Route::post('/ delivery-delete-order', [BatchController::class, 'delete_order']);
    Route::get('/batch-order-summary', [BatchController::class, 'batch_order_summary']);

    Route::middleware(['role:admin,super admin,laundry'])->group(function () {
        Route::prefix('laundry')->group(function () {
            Route::controller(\App\Http\Controllers\Laundry2Controller::class)->group(function () {
                Route::get('/', 'index');
                Route::get('/reports', 'reports');
                Route::get('/reports/daily-sales', 'reports_dailySales');
                Route::get('/reports/salesByDate/{date}', 'salesByDate');
                Route::get('/reports/taskDoneToday', 'taskDoneToday');
                Route::get('/reports/taskDoneDaily', 'tasksDoneDaily');

                Route::post('/drop', 'drop');
                Route::get('/list/{id}', 'list');
                Route::post('/list/{id}', 'updateList');
                Route::get('/pickups', 'pickups');
                Route::get('/pickup/{id}', 'pickup');
                Route::post('/update-status/{id}', 'updateStatus');
                Route::get('/tasks', 'tasks');
                Route::post('/pay/{id}', 'pay');
                Route::get('/pending', 'pending');
                Route::get('/ongoing', 'ongoing');
                Route::post('/update-pending-ongoing/{id}', 'updateStatusPendingOngoing');
                Route::middleware(['role:super admin'])->group(function () {
                    Route::prefix('admin')->group(function () {
                        Route::get('/', 'admin');
                        Route::get('/tags', 'admin_tags');
                        Route::get('/adminEdits', 'adminEdits');
                        Route::delete('/adminDelete/{id}', 'adminDelete');
                        Route::get('/adminEdit/{id}', 'adminEdit');
                        Route::post('/tag/{id}', 'adminTagList');
                        Route::delete('/delete/{id}', 'adminDeleteList');
                        Route::get('/received/{id}', 'adminReceived');
                        Route::post('/payment/update/{id}', 'adminUpdatePayment');
                        Route::delete('/payment/delete/{id}', 'adminDeletePayment');
                        Route::delete('/payment/delete2/{id}', 'adminDeletePayment2');
                    });
                    Route::post('/tag-as/{id}', 'tagAs');
                });
            });
        });
    });

    Route::middleware(['role:admin,super admin'])->group(function () {
        Route::prefix('employee')->group(function () {
            Route::controller(\App\Http\Controllers\Employee\EmployeeController::class)->group(function () {
                Route::get('/', 'index');
                Route::get('/create', 'createEmployee');
                Route::post('/store', 'storeEmployee');
                Route::get('/show/{id}', 'show');
                Route::get('/cash-advance/{id}', 'showCashAdvanceForm');
                Route::post('/cash-advance/store/{id}', 'storeCashAdvance');
                Route::get('/grocery-transactions/{id}', 'viewGroceryTransactions');
                Route::get('/salary-details/{id}', 'salaryDetails');
                Route::middleware(['role:super admin'])->group(function () {
                    Route::post('/grocery-transactions/mark-all-paid/{id}', 'markAllPaid');
                    Route::post('/cash-advance/mark-all-paid/{id}', 'markAllCashAdvancesPaid');
                    Route::get('/delete/{id}', 'deleteEmployee');
                    Route::get('/edit/{id}', 'editEmployee');
                    Route::post('/update/{id}', 'updateEmployee');
                    Route::post('/release-salary/{id}', 'releaseSalary');

                });
            });
            Route::controller(\App\Http\Controllers\Employee\AttendanceController::class)->group(function () {
                Route::prefix('attendance')->group(function () {
                    Route::get('/', 'index');
                    Route::post('/store', 'store');
                });
            });
        });
        Route::prefix('suppliers')->group(function () {
            Route::controller(\App\Http\Controllers\Supplier\SupplierController::class)->group(function () {
                Route::get('/', 'index');
                Route::post('/store', 'store');
                Route::delete('/delete/{id}', 'destroy');
                Route::post('/edit/{id}', 'update');
                
            });
            Route::controller(\App\Http\Controllers\Supplier\ProductController::class)->group(function () {
                Route::get('/{id}/products', 'index');
                Route::post('/products/store', 'store');
                Route::post('/products/bulk-upload', 'bulkUpload');
                Route::put('/products/{id}/edit', 'update');
            });
        });
    });

    Route::middleware(['role:admin,super admin'])->group(function () {

        Route::prefix('grocery')->group(function () {
            Route::controller(GroceryController::class)->group(function () {
                Route::get('/', 'index')->name('grocery-index');
                Route::get('/transact', 'transact')->name('grocery-transact');
                Route::post('/transact_add', 'transact_ad');
                Route::get('/transact_new', 'transact_new');
                Route::post('/transact_qty', 'transact_qty');
                Route::post('/transact_remove', 'transact_remove');
                Route::post('/checkout', 'checkout');
                Route::get('/transactions', 'transactions');
                Route::post('/tag_as', 'tag_as');
                Route::get('/test', 'test');
            });
            Route::controller(InventoryController::class)->group(function () {
                Route::get('/inventory', 'index');
                Route::get('/inventory/add', 'add')->name('inventory-add');
                Route::post('/inventory/get_or_create', 'get_or_create');
                Route::post('/inventory/update', 'update');
                Route::get('/inventory/suysing', 'suysing');
            });
            Route::prefix('reports')->group(function () {
                Route::controller(\App\Http\Controllers\Grocery\ReportsController::class)->group(function () {
                    Route::get('/', 'index');
                    Route::get('/transactions', 'transactions');
                    Route::get('/transaction-items/{id}', 'getTransactionItems');
                    Route::post('/update-item-quantity', 'updateItemQuantity');
                    Route::post('/delete-item', 'deleteItem');
                    Route::post('/pay-via-gcash', 'payViaGcash');
                    Route::get('/cash-registry', 'cashRegistry');
                    Route::post('/cash-registry/reset', 'resetCashRegistry');
                    Route::post('/cash-registry/update', 'updateCashRegistryFunds');
                });
            });
        });
        Route::get('/uploads', [UploadsController::class, 'index'])->name('uploads.form');
        Route::post('/uploads', [UploadsController::class, 'upload_file'])->name('uploads.file');
        Route::get('/price-editor', [UploadsController::class, 'price_editor']);
        Route::post('/price-editor', [UploadsController::class, 'price_update'])->name('price.edit');

        Route::prefix('coca-cola')->group(function () {
            Route::controller(CocacolaController::class)->group(function () {
                Route::get('/', 'index')->name('cocacola-index');
                Route::get('/calculator', 'calculator');
                Route::post('/calculator', 'calculator')->name('cocacola.calc');
            });
        });

        Route::prefix('arc')->group(function () {
            Route::controller(RcController::class)->group(function () {
                Route::get('/', 'index');
            });
        });

        Route::prefix('dashboard-delivery')->group(function () {
            Route::controller(DeliveryController::class)->group(function () {
                Route::get('/', 'index');
                Route::post('/save', 'save')->name('delivery.save');
            });
        });

        Route::prefix('jti')->group(function () {
            Route::controller(JtiController::class)->group(function () {
                Route::get('/', 'index');
            });
        });

        Route::prefix('smb')->group(function () {
            Route::controller(SmbController::class)->group(function () {
                Route::get('/', 'index');
                Route::get('/delivery', 'delivery');
                Route::post('/delivery', 'delivery')->name('smb.delivery');
            });
        });

        Route::prefix('s')->group(function () {
            Route::controller(SController::class)->group(function () {
                Route::get('/', 'index');
                Route::post('/', 'index')->name('s');
                Route::post('/save', 'save')->name('s-save');
                Route::get('/add', 'add');
                Route::post('/create', 'create');
            });
        });

        Route::prefix('reminder')->group(function () {
            Route::controller(ReminderController::class)->group(function () {
                Route::get('/', 'index');
                Route::get('/add', 'add');
                Route::post('/save', 'save')->name('reminders.add');
                Route::post('/delete/{id}', 'delete');
                Route::get('/edit/{id}', 'edit');
                Route::post('/update/{id}', 'update');
            });
        });

        Route::prefix('price-tags')->group(function () {
            Route::controller(PriceTagController::class)->group(function () {
                Route::get('/', 'index');
                Route::get('/add', 'add');
                Route::post('/save', 'save');
                Route::post('/delete/{id}', 'delete');
                Route::get('/edit/{id}', 'edit');
                Route::post('/update', 'update');
                Route::get('/generate', 'generate');
            });
        });

        Route::prefix('tags')->group(function () {
            Route::controller(TagController::class)->group(function () {
                Route::get('/', 'index');
                Route::post('/', 'index');
                Route::get('/transaction-details/{id}', 'getTransactionDetails');
                Route::post('/pay-transaction/{id}', 'markAsPaid');     
                Route::post('mark-all-as-paid', 'markAllAsPaid');
            });
        });

        Route::prefix('stocks')->group(function () {
            Route::controller(\App\Http\Controllers\StockController::class)->group(function () {
                Route::get('/', 'index');
                Route::get('/allProducts', 'allProducts');
                Route::get('/filtered', 'filtered');
                Route::get('/sales/{id}', 'dailySales');
                Route::get('/stockAlert', 'stockAlert');
                Route::middleware(['role:super admin, admin'])->group(function () {
                    Route::post('/product/update/{id}', 'update');
                });
                Route::middleware(['role:super admin'])->group(function () {
                    Route::post('/updateCount/{id}', 'updateCount');
                    Route::post('/updateStockLo/{id}', 'updateStockLo');
                });
            });
        });

        Route::prefix('logs')->group(function () {
            Route::controller(\App\Http\Controllers\Logs\LogsController::class)->group(function () {
                Route::get('/', 'index');
            });
            Route::prefix('cash-movements')->group(function () {
                Route::controller(\App\Http\Controllers\Logs\CashMovementsController::class)->group(function () {
                    Route::get('/', 'index');
                    Route::middleware(['role:super admin'])->group(function () {
                        Route::post('/store', 'store');
                    });
                });
            });
        });

        Route::prefix('finances')->group(function () {

            Route::controller(\App\Http\Controllers\Finance\FinanceController::class)->group(function () {
                Route::get('/', 'index');
            });

            Route::controller(\App\Http\Controllers\Finance\CashFlowController::class)->group(function () {
                Route::prefix('cashflow')->group(function () {
                    Route::get('/', 'index');
                    Route::middleware(['role:super admin'])->group(function () {
                        Route::post('/store', 'store');
                        Route::put('/update', 'update');
                        Route::delete('/delete/{id}', 'delete');
                    });
                });
            });


            Route::controller(\App\Http\Controllers\Finance\ProductController::class)->group(function () {
                Route::prefix('products')->group(function () {
                    Route::get('/add/{supplierId}', 'create');
                    Route::post('/store', 'store');
                });
            });

            Route::controller(\App\Http\Controllers\Finance\DeliveryController::class)->group(function () {
                Route::prefix('deliveries')->group(function () {
                    Route::get('/', 'index');
                    Route::get('/by-dates/{batchDate}', 'byDates');
                    Route::post('/store', 'storeDelivery');
                    Route::get('/details/{id}', 'showDetails');
                    Route::post('/details/update', 'update');
                    Route::post('/details/{financeId}/store', 'storeDeliveryDetail');
                    Route::post('/details/{financeId}/storeByCode', 'storeByCode');
                    Route::post('/details/{financeId}/storeByBarCode', 'storeByBarCode');
                    Route::post('/details/{financeId}/delete/{detailId}', 'deleteDeliveryDetail');
                    Route::get('/update-stocks/{financeId}', 'updateStocks');
                    Route::post('/details/bulk-upload', 'bulkUpload');
                    Route::post('/details/bulk-save', 'bulkSave');
                    Route::get('/details/select-products/{financeId}', 'selectProducts');
                    Route::post('/details/add-selected-products', 'addSelectedProducts');
                });
            });

            Route::controller(\App\Http\Controllers\Finance\ExpensesController::class)->group(function () {
                Route::prefix('expenses')->group(function () {
                    Route::get('/', 'index');
                    Route::post('/store', 'store');
                    Route::delete('delete/{id}', 'destroy');
                    Route::put('update', 'update');
                });
            });
            Route::controller(\App\Http\Controllers\Finance\GcashController::class)->group(function () {
                Route::prefix('gcash')->group(function () {
                    Route::get('/', 'index');
                    Route::post('/store', 'store');
                    Route::group(['middleware' => ['prevent.old.modification']], function () {
                        Route::delete('delete/{id}', 'destroy');
                        Route::put('update', 'update');
                    });
                    
                });
            });
            Route::controller(\App\Http\Controllers\Finance\DailyReportController::class)->group(function () {
                Route::prefix('dailyReport')->group(function () {
                    Route::get('/', 'index');
                    Route::post('/saveCash', 'saveCash');
                    Route::get('/cash-in/{batchDate}', 'cashIn');
                    Route::get('/cash-out/{batchDate}', 'cashOut');
                });
            });                      
        });

        Route::get('/counting-game', function () {
            return view('counting-game');
        });


    });
});

require __DIR__ . '/auth.php';
