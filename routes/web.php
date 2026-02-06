<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Livewire\Admin\Index;
use App\Livewire\Admin\Categories\Category;
use App\Livewire\Admin\Categories\AddCategory;
use App\Livewire\Admin\Products\Product;
use App\Livewire\Admin\Products\AddProduct;
use App\Livewire\Admin\Categories\CategoryPhotos;
use App\Livewire\Admin\Orders\Order;
use App\Livewire\Admin\Payments\Payments;
use App\Livewire\Admin\Users\User;
use App\Livewire\Admin\Donations\Donation;
use App\Livewire\Admin\Blogs\Blog;
use App\Livewire\Admin\Blogs\AddBlog;
use App\Livewire\Admin\Blogs\BlogPhotos;
use App\Livewire\Admin\Partnerships\Partnership;
use App\Livewire\Admin\Partnerships\AddPartnership;
use App\Livewire\Admin\Testimonials\Testimonial;
use App\Livewire\Admin\Testimonials\AddTestimonial;
use App\Livewire\Admin\Galleries\AddGallery;
use App\Livewire\Admin\Galleries\Galleries;

use App\Livewire\Admin\Promotions\PromotionCodes;
use App\Livewire\Admin\Promotions\AddPromotionCode;

use App\Livewire\Admin\Faqs\Faq;
use App\Livewire\Admin\Faqs\AddFaq;
use App\Livewire\Admin\Conditions\Conditions;
use App\Livewire\Admin\Conditions\AddCondition;

use App\Http\Controllers\IndexController;
use App\Http\Controllers\GoogleController;
use App\Livewire\Clients\Shop;
use App\Livewire\Clients\Cart;
use App\Livewire\Clients\Checkout;
use App\Livewire\Clients\Account;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PortefeuilleController;
use App\Http\Controllers\VirementController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\FaqController;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*Route::controller(GoogleController::class)->group(function(){
    Route::get('/auth/google', 'redirectToGoogle')->name('auth.google');
    Route::get('/auth/google/callback', 'handleGoogleCallback');
});*/

Route::get('/auth/google',[GoogleController::class,'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback',[GoogleController::class,'handleGoogleCallback']);

Route::middleware(['auth', 'role:donor,buyer'])->group(function () {
    Route::get('/clients/account', Account::class)->name('account');
});

Route::get('/',[IndexController::class,'index'])->name('index');
Route::get('/products/category/{categoryId}', [IndexController::class, 'fetchProductsByCategory']);
Route::get('/about',[IndexController::class,'about'])->name('about');
Route::get('/condition',[IndexController::class,'condition'])->name('condition');
Route::get('/clients/categories/{slug}', [IndexController::class, 'show'])->name('categories.show');
Route::get('/clients/shop', Shop::class)->name("shop");
Route::get('/clients/cart', Cart::class)->name('cart.show');
Route::get('/clients/checkout', Checkout::class)->name('checkout');
Route::get('/clients/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/clients/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/clients/blogs', [BlogController::class, 'index'])->name('blog');
Route::get('/clients/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/clients/galleries', [GalleryController::class, 'index'])->name('galery');

Route::get('/clients/donation', [DonationController::class, 'index'])->name('donation.page');
Route::post('/clients/donation', [DonationController::class, 'store'])->name('donation.store');
Route::get('/donation/payment/{reference}', [DonationController::class, 'payment'])->name('donation.payment');

Route::get('/clients/donation/success', [DonationController::class, 'success'])->name('donation.success');

Route::get('/paiement/{reference}', [PaymentController::class, 'index'])->name('payment.page');
Route::post('/paiement/{reference}',[PaymentController::class,'processPayment'])->name('payment.process');
Route::get('/paiement2/{reference}', [CheckoutController::class, 'index'])->name('payment2.page');

Route::get('/paiement/portefeuille/{reference}', [PortefeuilleController::class, 'index'])->name('portefeuille.page');
Route::post('/paiement/portefeuille/{reference}',[PortefeuilleController::class,'processPayment'])->name('portefeuille.process');

Route::get('/paiement/virement/{reference}', [VirementController::class, 'index'])->name('virement.page');
Route::post('/paiement/virement/{reference}',[VirementController::class,'processPayment'])->name('virement.process');

Route::get('/clients/paiement/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/clients/paiement/failure', [PaymentController::class, 'failure'])->name('payment.failure');
Route::get('/clients/paiement/return/{reference}', [PaymentController::class, 'handlePaymentReturn'])->name('payment.return');

Route::get('/create-checkout-session/{reference}', [CheckoutController::class, 'processPayment'])->name('checkout.session');

Route::get('/clients/faqs', [FaqController::class, 'index'])->name('client.faqs');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', Index::class)->name("admin");
    Route::get('/admin/categories', Category::class)->name("category");
    Route::get('/admin/categories/add', AddCategory::class)->name("addcategory");
    Route::get('/admin/categories/{id}/edit', AddCategory::class)->name('editcategory');
    Route::get('/admin/categories/{categoryId}/photos', CategoryPhotos::class)->name('category.photos');


    Route::get('/admin/products', Product::class)->name("products");
    Route::get('/admin/products/add', AddProduct::class)->name("addproduct");
    Route::get('/admin/products/{id}/edit', AddProduct::class)->name('editproduct');

    Route::get('/admin/orders', Order::class)->name("orders");
    Route::get('/admin/users', User::class)->name("users");
    Route::get('/admin/donations', Donation::class)->name("donations");
    Route::get('/admin/payments', Payments::class)->name("payments");

    Route::get('/admin/blogs', Blog::class)->name("blogs");
    Route::get('/admin/blogs/add', AddBlog::class)->name("addblog");
    Route::get('/admin/blogs/{id}/edit', AddBlog::class)->name('editblog');
    Route::get('/admin/blogs/{blogId}/photos', BlogPhotos::class)->name('blog.photos');

    Route::get('/admin/partnerships', Partnership::class)->name("partnerships");
    Route::get('/admin/partnerships/add', AddPartnership::class)->name("addpartnership");
    Route::get('/admin/partnerships/{id}/edit', AddPartnership::class)->name('editpartnership');

    Route::get('/admin/testimonials', Testimonial::class)->name("testimonials");
    Route::get('/admin/testimonials/add', AddTestimonial::class)->name("addtestimonial");
    Route::get('/admin/testimonials/{id}/edit', AddTestimonial::class)->name('edittestimonial');

    Route::get('/admin/galleries', Galleries::class)->name("galleries");
    Route::get('/admin/galleries/add', AddGallery::class)->name("addgallery");
    Route::get('/admin/galleries/{id}/edit', AddGallery::class)->name('editgallery');

    Route::get('/admin/promotions', PromotionCodes::class)->name("promotions");
    Route::get('/admin/promotions/add', AddPromotionCode::class)->name("addpromotion");
    Route::get('/admin/promotions/{id}/edit', AddPromotionCode::class)->name('editpromotion');

    Route::get('/admin/faqs', Faq::class)->name("faqs");
    Route::get('/admin/faqs/add', AddFaq::class)->name("addfaq");
    Route::get('/admin/faqs/{id}/edit', AddFaq::class)->name('editfaq');

    Route::get('/admin/conditions', Conditions::class)->name("conditions");
    Route::get('/admin/conditions/add', AddCondition::class)->name("addcondition");
    Route::get('/admin/conditions/{id}/edit', AddCondition::class)->name('editcondition');

});

require __DIR__.'/auth.php';
