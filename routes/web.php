<?php

use App\Http\Controllers\Admin\CacheManagementController;
use App\Http\Controllers\Admin\Cms\CmsAboutContentController;
use App\Http\Controllers\Admin\Cms\CmsArticleController;
use App\Http\Controllers\Admin\Cms\CmsEventController;
use App\Http\Controllers\Admin\Cms\CmsHeroSlideController;
use App\Http\Controllers\Admin\Cms\CmsLeadershipMessageController;
use App\Http\Controllers\Admin\Cms\CmsMenuController;
use App\Http\Controllers\Admin\Cms\CmsNoticeController;
use App\Http\Controllers\Admin\Cms\CmsResourceController;
use App\Http\Controllers\Admin\Cms\CommitteeController;
use App\Http\Controllers\Admin\Cms\EventCategoryController;
use App\Http\Controllers\Admin\Cms\GalleryManagementController;
use App\Http\Controllers\Admin\FinancialLedgerController;
use App\Http\Controllers\Admin\FinancialReportController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LawyerAssistantController;
use App\Http\Controllers\Admin\MembershipFeeController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\PaymentTransactionController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TransactionCategoryController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VakalatnamaOrderController;
use App\Http\Controllers\Admin\VakalatnamaPrintController;
use App\Http\Controllers\Admin\VakalatnamaStickerController;
use App\Http\Controllers\Admin\VakalatnamaStickerSettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\TwoStepVerificationController;
use App\Http\Controllers\Cms\AboutController;
use App\Http\Controllers\Cms\ArticleController;
use App\Http\Controllers\Cms\CommitteePageController;
use App\Http\Controllers\Cms\EventPageController;
use App\Http\Controllers\Cms\HomeController;
use App\Http\Controllers\Cms\LeadershipMessageController;
use App\Http\Controllers\Cms\MemberController;
use App\Http\Controllers\Cms\NoticePageController;
use App\Http\Controllers\Cms\PublicGalleryController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Member\InvoiceController as MemberInvoiceController;
use App\Http\Controllers\Member\TransactionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductShowcaseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VakalatnamaVerificationController;
use Illuminate\Support\Facades\Route;




















// Route::get('/', fn () => view('cms.pages.home'))->name('home');
Route::get('/contact', fn () => view('cms.pages.contact'))->name('contact');
// Route::get('/articles', fn () => view('cms.pages.articles'))->name('articles');
// Route::get('/notices', fn () => view('cms.pages.notices'))->name('notices');
// Route::get('/committee', fn () => view('cms.pages.committees'))->name('committee');
// Route::get('/events', fn () => view('cms.pages.events'))->name('events');

Route::get('/founders', fn () =>  view('cms.pages.founders'))->name('founders');
Route::get('/digitalization-committee', fn () =>  view('cms.pages.digitalization-committee'))->name('digitalization.committee');




Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create',])->name('login');
    Route::post('/login', [LoginController::class, 'store',])->middleware('throttle:login')->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm',])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink',])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password', [PasswordResetController::class, 'resetForm',])->name('password.reset');
    Route::post('/reset-password/verify-otp', [PasswordResetController::class,'verifyResetOtp'])->middleware('throttle:5,1')->name('password.verify-otp');
    Route::post('/reset-password', [PasswordResetController::class, 'reset',])->middleware('throttle:5,1')->name('password.update');
    Route::prefix('login/verify')->name('auth.2fa.')->controller(TwoStepVerificationController::class)->group(function () {
        Route::get('/', 'create')->name('create');
        Route::post('/', 'verifyLogin')->middleware('throttle:5,1')->name('store');
    });

});



Route::middleware(['auth', 'active.user', 'two-factor.complete', 'session.harden'])->group(function () {


    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route::prefix('dashboard')->name('dashboard.')->group(function () {
    //     Route::get('/super-admin', [SuperAdminDashboardController::class, 'index'])->middleware('role:super-admin')->name('super-admin');
    //     Route::get('/general-secretary', [GeneralSecretaryDashboardController::class, 'index'])->middleware('role:general-secretary')->name('general-secretary');
    //     Route::get('/office-staff', [OfficeStaffDashboardController::class, 'index'])->middleware('role:office-staff')->name('office-staff');
    //     Route::get('/member', [MemberDashboardController::class, 'index'])->middleware('role:member')->name('member');
    //     Route::get('/apprentice', [ApprenticeDashboardController::class, 'index'])->middleware('role:user-apprentice')->name('apprentice');
    // });


    Route::prefix('users')->name('users.')->controller(UserController::class)->group(function () {
        Route::get('/', 'index')->middleware('permission:users.view')->name('index');
        Route::get('/create', 'create')->middleware('permission:users.create')->name('create');
        Route::post('/', 'store')->middleware('permission:users.create')->name('store');

        Route::get('/{user}/images/{type}', [UserController::class,'image',])->name('image');
        Route::get('/{user}/qr-pdf', [UserController::class, 'qrPdf'])->name('qr.pdf');

        Route::get('/{user}', 'show')->whereNumber('user')->middleware('permission:users.view')->name('show');
        Route::get('/{user}/edit', 'edit')->whereNumber('user')->middleware('permission:users.edit')->name('edit');
        Route::put('/{user}', 'update')->whereNumber('user')->middleware('permission:users.edit')->name('update');

        Route::patch('/{user}/approval', 'updateApproval')->whereNumber('user')->middleware('permission:users.approve')->name('approve');
        Route::patch('/{user}/member-status', 'changeStatus')->whereNumber('user')->middleware('permission:users.change_status')->name('change-status');

        Route::delete('/{user}', 'destroy')->whereNumber('user')->middleware('permission:users.delete')->name('destroy');
        Route::patch('/{user}/role',[UserController::class, 'updateRole'])->name('roles.update');
        Route::get('/{user}/unpaid-invoices', [UserController::class, 'unpaidInvoices'])->middleware('permission:transactions.create')->name('unpaid-invoices');


        Route::get('/export/csv', [ UserController::class,'exportCsv',])->name('export.csv');
        Route::get('/export/pdf', [ UserController::class,'exportPdf',])->name('export.pdf');

        
    });
        

    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->middleware('permission:roles.view')->name('index');
        Route::get('/create', [RoleController::class, 'create'])->middleware('permission:roles.create')->name('create');
        Route::post('/', [RoleController::class, 'store'])->middleware('permission:roles.create')->name('store');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->whereNumber('role')->middleware('permission:roles.edit')->name('edit');
        Route::put('/{role}', [RoleController::class, 'update'])->whereNumber('role')->middleware('permission:roles.edit')->name('update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->whereNumber('role')->middleware('permission:roles.delete')->name('destroy');
        Route::get('/{role}', [RoleController::class, 'show'])->whereNumber('role')->middleware('permission:roles.view')->name('show');
    });

    Route::prefix('assistants')->name('assistants.')->controller(LawyerAssistantController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{assistant}', 'show')->whereNumber('assistant')->name('show');
    });

    Route::prefix('products')->name('products.')->controller(ProductController::class)->group(function () {

        Route::get('/', 'index')->middleware('permission:products.view')->name('index');
        Route::get('/create', 'create')->middleware('permission:products.create')->name('create');
        Route::post('/', 'store')->middleware('permission:products.create')->name('store');
        Route::get('/{product}', 'show')->whereNumber('product')->middleware('permission:products.view')->name('show');
        Route::get('/{product}/edit', 'edit')->whereNumber('product')->middleware('permission:products.edit')->name('edit');
        Route::put('/{product}', 'update')->whereNumber('product')->middleware('permission:products.edit')->name('update');
        Route::delete('/{product}', 'destroy')->whereNumber('product')->middleware('permission:products.delete')->name('destroy');
    });

    Route::prefix('orders')->name('orders.')->controller(OrderController::class)->group(function () {

        Route::get('/', 'index')->middleware('permission:orders.view')->name('index');
        Route::get('/create', 'create')->middleware('permission:products.buy')->name('create');
        Route::post('/', 'store')->middleware('permission:products.buy')->name('store');
        Route::get('/{order}', 'show')->whereNumber('order')->middleware('permission:orders.view')->name('show');
        Route::patch('/{order}/status', 'updateStatus')->whereNumber('order')->middleware('permission:orders.status_update')->name('update-status');
        Route::post('/{order}/payment', [OrderController::class, 'submitPayment'])->middleware('auth')->name('payment');
        Route::get('/{order}/print', [OrderController::class, 'printInvoice'])->name('print');
        
        Route::get('/search', [OrderController::class, 'searchSuggestions'])->name('search'); 

    });

    Route::prefix('shop')->name('shop.')->controller(ProductShowcaseController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        // Route::get('/my-orders', 'orderHistory')->name('orders');
    });

    Route::prefix('profile')->name('profile.')->controller(ProfileController::class)->group(function () {
        Route::get('/', 'show')->name('show');
        Route::get('/password', 'editPassword')->name('password.edit');
        Route::put('/password', 'updatePassword')->name('password.update');
        // Route::get('/two-factor', 'showTwoFactor')->name('two-factor.show');
        // Route::post('/two-factor/enable', 'enableTwoFactor')->middleware('throttle:5,1')->name('two-factor.enable');
        // Route::post('/two-factor/verify', 'verifyTwoFactor')->middleware('throttle:5,1')->name('two-factor.verify');
        // Route::delete('/two-factor', 'disableTwoFactor')->middleware('throttle:5,1')->name('two-factor.disable');

        Route::prefix('two-step-verification')->name('two-factor.')->controller(TwoStepVerificationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/authenticator/setup', 'setupAuthenticator')->middleware('throttle:5,1')->name('authenticator.setup');
            Route::post('/authenticator/confirm', 'confirmAuthenticator')->middleware('throttle:5,1')->name('authenticator.confirm');
            Route::post('/authenticator/disable', 'disableAuthenticator')->middleware('throttle:5,1')->name('authenticator.disable');
            Route::post('/sms/setup', 'setupSms')->name('sms.setup');
        });
    });

    Route::prefix('system/cache')->name('system.cache.')->group(function () {
        Route::get('/', [CacheManagementController::class,'index',])->name('index');
        Route::post('/clear', [CacheManagementController::class,'clear',])->name('clear');
    });

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::prefix('membership-fees')->name('membership-fees.')->controller(MembershipFeeController::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:fees.manage')->name('index');
            Route::put('/', 'update')->middleware('permission:fees.manage')->name('update');
        });

        Route::prefix('payment-gateways')->name('payment-gateways.')->controller(PaymentGatewayController::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:gateways.manage')->name('index');
            Route::post('/', 'store')->middleware('permission:gateways.manage')->name('store');
            Route::put('/{gateway}', 'update')->middleware('permission:gateways.manage')->name('update');
            Route::delete('/{gateway}', 'destroy')->middleware('permission:gateways.manage')->name('destroy');
        });

        Route::prefix('invoices')->name('invoices.')->controller(InvoiceController::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:invoices.view')->name('index');
            Route::post('/', 'store')->middleware('permission:invoices.create')->name('store');
            Route::get('/{invoice}/print', [InvoiceController::class, 'print'])->middleware('permission:invoices.view')->name('print');
        });

        Route::prefix('transactions')->name('transactions.')->controller(AdminTransactionController::class)->group(function () {
            Route::post('/', [AdminTransactionController::class, 'store'])->middleware('permission:transactions.create')->name('store');
            Route::post('/manual', [AdminTransactionController::class, 'storeManual'])->middleware('permission:transactions.create')->name('manual.store');
            Route::get('/manual/create', [AdminTransactionController::class, 'createManual'])->middleware('permission:transactions.create')->name('manual.create');
        });

        Route::prefix('transaction-categories')->name('transaction-categories.')->controller(TransactionCategoryController::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:finance_categories.view')->name('index');
            Route::post('/', 'store')->middleware('permission:finance_categories.create')->name('store');
            Route::put('/{category}', 'update')->middleware('permission:finance_categories.edit')->name('update');
            Route::delete('/{category}', 'destroy')->middleware('permission:finance_categories.delete')->name('destroy');
        });

        Route::prefix('payment-transactions')->name('payment-transactions.')->controller(PaymentTransactionController::class)->group(function () {
            Route::get('/', 'index')->middleware('permission:transactions.view')->name('index');
            Route::post('/{transaction}/verify', 'verify')->middleware('permission:transactions.verify')->name('verify');
        });

        Route::get('/finance/transactions', [FinancialLedgerController::class, 'index'])->middleware('permission:transactions.view_all')->name('finance.transactions.index');
        Route::get('/finance/reports', [FinancialReportController::class, 'index'])->middleware('permission:finance.reports')->name('finance.reports.index');
        Route::get('/finance/transactions/export/csv', [FinancialLedgerController::class,'exportCsv'])->name('finance.transactions.export.csv');
        Route::get('/finance/transactions/export/pdf', [FinancialLedgerController::class,'exportPdf',])->name('finance.transactions.export.pdf');

        Route::prefix('vakalatnama-stickers')->name('vakalatnama.')->group(function () {
            Route::middleware('permission:vakalatnama.settings')->group(function () {
                Route::get('/settings', [VakalatnamaStickerSettingsController::class,'index',])->name('settings');
                Route::put('/settings', [VakalatnamaStickerSettingsController::class, 'update',])->name('settings.update');
            });

            Route::middleware('permission:vakalatnama.create')->group(function () {
                Route::get('/create', [VakalatnamaOrderController::class,'adminCreate',])->name('create');
                Route::post('/', [ VakalatnamaOrderController::class, 'adminStore',])->name('store');
            });
            Route::middleware('permission:vakalatnama.pay')->group(function () {
                Route::post('/{order}/payment', [VakalatnamaOrderController::class,'adminPay',])->whereNumber('order')->name('pay');
            });
            Route::middleware('permission:vakalatnama.view')->group(function () {
                Route::get('/', [VakalatnamaOrderController::class,'adminIndex',])->name('index');
                Route::get('/{order}', [VakalatnamaOrderController::class,'adminShow',])->whereNumber('order')->name('show');
            });
            Route::post('/orders/{order}/print',[VakalatnamaOrderController::class, 'adminPrint'])->middleware('permission:vakalatnama.print')->name('print');
        });


        Route::prefix('cms')->name('cms.')->group(function () {

            // Reusable CMS Resource Routes
            $registerCmsResource = function ($slug, $resource, $name) {
                Route::prefix($slug)->name($name . '.')->controller(CmsResourceController::class)->group(function () use ($resource) {
                    Route::get('/', 'index')->defaults('cmsResource', $resource)->name('index');
                    Route::get('/create', 'create')->defaults('cmsResource', $resource)->name('create');
                    Route::post('/', 'store')->defaults('cmsResource', $resource)->name('store');
                    Route::get('/{record}/edit', 'edit')->defaults('cmsResource', $resource)->whereNumber('record')->name('edit');
                    Route::put('/{record}', 'update')->defaults('cmsResource', $resource)->whereNumber('record')->name('update');
                    Route::delete('/{record}', 'destroy')->defaults('cmsResource', $resource)->whereNumber('record')->name('destroy');
                });
            };

            // CMS Settings
            Route::middleware('permission:cms.settings.manage')->prefix('settings')->name('settings.')->group(function () use ($registerCmsResource) {
                $resources = [
                    'menus' => 'menus',
                    'page-headers' => 'page-headers',
                    'footer' => 'footer',
                    'social-links' => 'social-links',
                    'quick-links' => 'quick-links',
                    'emergency-contacts' => 'emergency-contacts',
                ];

                foreach ($resources as $slug => $resource) {
                    $registerCmsResource($slug, $resource, $resource);
                }
            });

            // Homepage Management
            // Route::middleware('permission:cms.home.manage')->prefix('home')->name('home.')->group(function () use ($registerCmsResource) {
            //     $resources = [
            //         'hero-slides' => 'hero-slides',
            //         'about-contents' => 'about-contents',
            //         'core-values' => 'core-values',
            //         'statistics' => 'statistics',
            //         'leadership-messages' => 'leadership-messages',
            //     ];

            //     foreach ($resources as $slug => $resource) {
            //         $registerCmsResource($slug, $resource, $resource);
            //     }
            // });

            Route::prefix('hero-slides')->name('hero-slides.')->controller(CmsHeroSlideController::class)->middleware('permission:cms.home.manage')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{heroSlide}/edit', 'edit')->name('edit');
                Route::put('/{heroSlide}', 'update')->name('update');
                Route::delete('/{heroSlide}', 'destroy')->name('destroy');
            });

            // Notices
            Route::middleware('permission:cms.notices.manage')->prefix('notices')->name('notices.')->controller(CmsNoticeController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{notice}/edit', 'edit')->name('edit');
                Route::put('/{notice}', 'update')->name('update');
                Route::delete('/{notice}', 'destroy')->name('destroy');
            });

            // Hero Slides
            Route::middleware('permission:cms.home.manage')->prefix('home/hero-slides')->name('home.hero-slides.')->controller(CmsHeroSlideController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{heroSlide}/edit', 'edit')->name('edit');
                Route::put('/{heroSlide}', 'update')->name('update');
                Route::delete('/{heroSlide}', 'destroy')->name('destroy');
            });
            
            // About Contents
            Route::middleware('permission:cms.home.manage')->prefix('about-contents')->name('about-contents.')->controller(CmsAboutContentController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{about}/edit', 'edit')->name('edit');
                Route::put('/{about}', 'update')->name('update');
                Route::delete('/{about}', 'destroy')->name('destroy');
            });

            // =====================================================
            // Events Management
            // =====================================================

            Route::middleware('permission:cms.events.manage')->prefix('event-categories')->name('event-categories.')->controller(EventCategoryController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{category}/edit', 'edit')->name('edit');
                Route::put('/{category}', 'update')->name('update');
                Route::delete('/{category}', 'destroy')->name('destroy');
            });

            Route::middleware('permission:cms.events.manage')->prefix('events')->name('events.')->controller(CmsEventController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{event}/edit', 'edit')->name('edit');
                Route::put('/{event}', 'update')->name('update');
                Route::delete('/{event}', 'destroy')->name('destroy');
                Route::get('/{event}/export/pdf', 'exportPdf')->name('export.pdf');
                Route::get('/{event}/export/csv', 'exportCsv')->name('export.csv');
                Route::get('/{event}', 'show')->name('show');
            });
            
            // Gallery
            Route::middleware('permission:cms.gallery.manage')->prefix('gallery')->name('gallery.')->group(function () {

                // Gallery Categories
                Route::prefix('categories')->name('categories.')->controller(GalleryManagementController::class)->group(function () {

                    Route::get('/', 'categoryIndex')->name('index');
                    Route::get('/create', 'categoryCreate')->name('create');
                    Route::post('/', 'categoryStore')->name('store');
                    Route::get('/{category}/edit', 'categoryEdit')->whereNumber('category')->name('edit');
                    Route::put('/{category}', 'categoryUpdate')->whereNumber('category')->name('update');
                    Route::delete('/{category}', 'categoryDestroy')->whereNumber('category')->name('destroy');
                });

                // Gallery Items
                Route::prefix('items')->name('items.')->controller(GalleryManagementController::class)->group(function () {

                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{item}/edit', 'edit')->whereNumber('item')->name('edit');
                    Route::put('/{item}', 'update')->whereNumber('item')->name('update');
                    Route::delete('/{item}', 'destroy')->whereNumber('item')->name('destroy');
                });
            });

            // Committee Management
            Route::prefix('committee')->name('committee.')->controller(CommitteeController::class)->group(function () {

                Route::middleware('permission:cms.committee.view')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/designations', 'designations')->middleware('permission:cms.designations.manage')->name('designations.index');
                    Route::get('/terms/{term}/edit', 'edit')->name('edit');
                });

                Route::middleware('permission:cms.committee.create')->group(function () {
                    Route::get('/terms/create', 'createTerm')->name('terms.create');
                    Route::post('/terms', 'storeTerm')->name('terms.store');
                });

                Route::middleware('permission:cms.committee.edit')->group(function () {
                    Route::get('/terms/{term}/edit-details', 'editTerm')->name('terms.edit');
                    Route::put('/terms/{term}', 'updateTerm')->name('terms.update');
                    Route::post('/terms/{term}/current', 'setCurrent')->name('terms.current');
                    Route::put('/terms/{term}/board', 'updateBoard')->name('board.update');
                });

                Route::middleware('permission:cms.committee.delete')->group(function () {
                    Route::delete('/terms/{term}', 'destroyTerm')->name('terms.destroy');
                });

                Route::middleware('permission:cms.designations.manage')->group(function () {
                    Route::post('/designations', 'storeDesignation')->name('designations.store');
                    Route::put('/designations/{designation}', 'updateDesignation')->name('designations.update');
                    Route::delete('/designations/{designation}', 'destroyDesignation')->name('designations.destroy');
                });

                Route::middleware('permission:cms.committee.create')->get('/members/search', 'searchMembers')->name('members.search');
            });

            // Articles
            Route::prefix('articles')->name('articles.')->controller(CmsArticleController::class)->group(function () {

                Route::get('/', 'index')->name('index');

                Route::middleware('permission:cms.articles.create')->group(function () {
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::post('/upload-image', 'uploadImage')->name('upload-image');
                });

                Route::middleware('permission:cms.articles.publish')->post('/{article}/publish', 'publish')->name('publish');

                Route::middleware('permission:cms.articles.reject')->post('/{article}/reject', 'reject')->name('reject');

                // Delete
                Route::middleware('permission:cms.articles.delete')->delete('/{article}', 'destroy')->name('destroy');
                Route::get('/{article}/edit', 'edit')->name('edit');
                Route::put('/{article}', 'update')->name('update');
            });

            Route::middleware('permission:cms.leadership_messages.manage')->prefix('leadership-messages')->name('leadership-messages.')->controller(CmsLeadershipMessageController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{leadershipMessage}/edit', 'edit')->name('edit');
                Route::put('/{leadershipMessage}', 'update')->name('update');
                Route::delete('/{leadershipMessage}', 'destroy')->name('destroy');
            });

        });



    });

    Route::prefix('member')->name('member.')->controller(MemberInvoiceController::class)->group(function () {
        Route::get('/invoices', 'index')->name('invoices.index');
        Route::post('/invoices/{invoice}/pay', 'pay')->name('invoices.pay');


        Route::prefix('vakalatnama-stickers')->name('vakalatnama.')->group(function () {
            Route::get('/',[VakalatnamaOrderController::class, 'memberIndex'])->name('index');
            Route::get('/create',[VakalatnamaOrderController::class, 'memberCreate'])->name('create');
            Route::post('/',[VakalatnamaOrderController::class, 'memberStore'])->name('store');
            Route::get('/{order}',[VakalatnamaOrderController::class, 'memberShow'])->whereNumber('order')->name('show');
            Route::post('/{order}/payment', [VakalatnamaOrderController::class, 'memberPay'])->whereNumber('order')->name('payment');

        Route::post('/{order}/print', [VakalatnamaOrderController::class, 'memberPrint'])->whereNumber('order')->middleware('permission:vakalatnama.print_own')->name('print'); 
        });

    });

    Route::middleware(['permission:transactions.view_own'])->prefix('member')->name('member.')->group(function () {
        Route::get('/transactions', [TransactionController::class,'index',])->name('transactions.index');
    });

    Route::get('/id/{ppt}/pdf', [UserController::class, 'memberCardPdf'])->where('ppt', '[A-Za-z0-9]{32,64}')->middleware('throttle:30,1')->name('member.card.pdf');
    

});



Route::get('/id/{ppt}', [UserController::class, 'memberCardShow'])->where('ppt', '[A-Za-z0-9]{32,64}')->middleware('throttle:60,1')->name('member.card');

Route::prefix('vakalatnama')->name('vakalatnama.')->controller(VakalatnamaVerificationController::class)->group(function () {
    Route::get('/verify', 'index')->name('verify');
    Route::post( '/verify', 'lookup')->middleware('throttle:20,1')->name('verify.lookup');
    Route::get('/verify/{uniqueNumber}', 'verify')->where('uniqueNumber', '[0-9]{18}')->middleware('throttle:60,1')->name('verify.number');
});

Route::get('/committee', [CommitteePageController::class, 'index'])->name('committee');
Route::get('/committee/term/{term}', [CommitteePageController::class, 'term'])->whereNumber('term')->name('committee.term');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/notices', [NoticePageController::class, 'index'])->name('notices');
Route::prefix('events')->name('events.')->group(function () {
    Route::get('/', [EventPageController::class, 'index'])->name('index');
    Route::get('/members/search', [EventPageController::class, 'searchMembers'])->middleware('throttle:30,1')->name('members.search');
    Route::get('/registrations/{registration:token}', [EventPageController::class, 'show'])->name('registrations.show');
    Route::get('/registrations/{registration:token}/payment', [EventPageController::class, 'payment'])->name('registrations.payment');
    Route::post('/registrations/{registration:token}/payment', [EventPageController::class, 'submitPayment'])->middleware('throttle:10,1')->name('registrations.payment.submit');
    Route::get('/{event:slug}/register', [EventPageController::class, 'register'])->name('register');
    Route::post('/{event:slug}/register', [EventPageController::class, 'store'])->middleware('throttle:10,1')->name('store');
});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/gallery', [PublicGalleryController::class, 'index'])->name('gallery');

Route::get('/leadership-messages', [LeadershipMessageController::class, 'index'])->name('leadership.messages');
Route::controller(MemberController::class)->group(function () {
    Route::get('/members', 'index')->name('members');
    Route::get('/deceased-members', 'deceased')->name('members.deceased');
});

Route::controller(ArticleController::class)->group(function () {
    Route::get('/articles', 'index')->name('articles');
    Route::get('/articles/{slug}', 'show')->name('articles.show');
});