<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeBannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BrandFaqController;
use App\Http\Controllers\Admin\BrandCatalogueController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\MilestoneController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\TextBlockController;
use App\Http\Controllers\Admin\AboutusController;
use App\Http\Controllers\Admin\MissionController;
use App\Http\Controllers\Admin\ValueController;
use App\Http\Controllers\Admin\ProductOurBrandController;
use App\Http\Controllers\Admin\ProductPartnerBrandController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\Admin\CkeditorController;
use App\Http\Controllers\Admin\JobOpeningController;
use App\Models\BrandProductCatalogue;
use App\Http\Controllers\Admin\BrandProductCatalogueController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\Admin\BrandProductWarrantyCardController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\SubscribeController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventarController;
use App\Http\Controllers\Admin\WallpaperController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\Admin\BannerButtonController;
use App\Http\Controllers\Admin\ProductSubProductController;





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


Route::get('/', [HomeController::class, 'index'])->name('/');


Route::get('/test', [SupportController::class, 'bcenquiry2']);

Route::get('/success', [SupportController::class, 'result']);
Route::get('/homepage', [ContactUsController::class, 'homepage']);
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog');

Route::get('/privacy', [\App\Http\Controllers\BlogController::class, 'privacy'])->name('privacy');
Route::get('/privacy-ar', [\App\Http\Controllers\BlogController::class, 'privacyar'])->name('privacy-ar');
Route::get('/blog/details/{slug}', [\App\Http\Controllers\BlogController::class, 'details'])->name('blog.details');
Route::get('/events/details/{slug}/{id}', [\App\Http\Controllers\EventController::class, 'details'])->name('event.details');
Route::get('/eventsar/details/{slug}/{id}', [\App\Http\Controllers\EventController::class, 'detailsar'])->name('eventar.details');
Route::get('/news', [\App\Http\Controllers\NewsController::class, 'index'])->name('news');
Route::get('/news/details/{slug}', [\App\Http\Controllers\NewsController::class, 'details'])->name('news.details');
Route::get('/job-opening/details/{slug}', [\App\Http\Controllers\JobOpeningController::class, 'details'])->name('job-opening.details');
Route::post('/jobcontact', [\App\Http\Controllers\JobOpeningController::class, 'getdata'])->name('job-opening.contact');

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    return "All cache cleared";
});
Route::get('/test', function() {
    
    return view('website.test');
});

Route::post('/product/get-brand', [\App\Http\Controllers\ProductController::class, 'getBrandByProductId'])->name('product.get-brand');
Route::post('/get-brand', [ProductController::class, 'getBrandByProductId'])->name('product.get-brand');
// Route::post('/getcatalogue', [ProductController::class, 'getcatalogue'])->name('product.getcatalogue');


// Route::get('/get-sub-products', [ProductController::class, 'getSubProductsByProductId']);
// Route::get('/get-brands', [ProductController::class, 'getBrandByProductId']);
// Route::post('/download-catalogue', [ProductController::class, 'getcatalogue'])->name('product.getcatalogue');

// Add these GET routes
// Route::get('/get-sub-products', [ProductController::class, 'getSubProductsByProductId']);
// Route::get('/get-brands-by-product', [ProductController::class, 'getBrandsByProductId']);
// Route::get('/get-brands-by-subproduct', [ProductController::class, 'getBrandBySubProductId']);

// Route::get('/get-sub-products', [ProductController::class, 'getSubProductsByProductId']);
// Route::get('/get-brands', [ProductController::class, 'getBrandByProductId']);






Route::get('/brand/details/{slug}', [\App\Http\Controllers\BrandController::class, 'details'])->name('brand.details');





// Route::get('/brand/details/{slug}', function ($slug) {
//     $slugKeywords = [
//         'Pirelli' => 'pirelli-uae-keyword',
//         'Michelin' => 'michelin-uae-keyword',
//     ];
//     if (array_key_exists($slug, $slugKeywords)) {
//         $slugWithKeywords = $slug . '-' . $slugKeywords[$slug];
//         // Create an instance of BrandController
//         $brandController = new BrandController();
//         // Call the details method on the instance
//         return $brandController->details($slugWithKeywords, app('request'));
//     } else {
//         // Create an instance of BrandController
//         $brandController = new BrandController();
//         // Call the details method on the instance
//         return $brandController->details($slug, app('request'));
//     }
// });



Route::get('/product/details/{slug}', [\App\Http\Controllers\ProductController::class, 'details'])->name('product.details');

Route::post('/product/getcatalogue', [\App\Http\Controllers\ProductController::class, 'getcatalogue'])->name('product.getcatalogue');
Route::post('/support/getwarrantycard', [\App\Http\Controllers\SupportController::class, 'getwarrantycard'])->name('support.getwarrantycard');

Route::get('/about-us/zafco-overview', [\App\Http\Controllers\AboutUsController::class, 'details'])->name('about-us.overview');
Route::get('/about-us/vision-mission', [\App\Http\Controllers\AboutUsController::class, 'mission'])->name('about-us.vision-mission');
Route::get('/about-us/life-at-zafco', [\App\Http\Controllers\AboutUsController::class, 'life'])->name('about-us.life-at-zafco');

Route::get('/contact', [SupportController::class, 'bcenquiry'])->name('contact');
Route::post('/contact-us', [ContactUsController::class, 'update'])->name('contact-us');
Route::post('/contact-us2', [ContactUsController::class, 'contact'])->name('contact-us2');
Route::post('/subscribe', [SubscribeController::class, 'update'])->name('subscribe');


Route::get('/support/catalogue', [SupportController::class, 'catalogue'])->name('support.catalogue');
Route::get('/support/technicalinfo', [SupportController::class, 'technicalinfo'])->name('support.technicalinfo');
Route::get('/support/warranty-center', [SupportController::class, 'warrantycenter'])->name('support.warranty-center');
Route::get('/support/b2b-enquiry]', [SupportController::class, 'bbenquiry'])->name('support.b2b-enquiry');
Route::get('/support/b2c-enquiry]', [SupportController::class, 'bcenquiry'])->name('support.b2c-enquiry');
Route::get('/support/contact-us', [SupportController::class, 'bcenquiry'])->name('support.contact');
Route::get('/change-language/{lang}', [HomeController::class, 'changeLanguage'])->name('change-language');


Route::get('/wallpapers', [GalleryController::class, 'index'])->name('wallpapers.index');
Route::get('/wallpapers/{id}/download', [GalleryController::class, 'download'])->name('wallpapers.download');
Route::get('/Zeetex/ZOHSuper', [PdfController::class, 'view'])->name('pdf.view');
Route::get('/Armstrong', [PdfController::class, 'viewArmstrong'])->name('pdf.armstrong');

Route::get('/Webshop_tutorial', function () {
    return view('website.youtube_video', ['productList' => []]);
});




Route::get('/ar', [\App\Http\Controllers\Ar\HomeController::class,'index'])->name('/ar');

Route::get('/ar/blog', [\App\Http\Controllers\Ar\BlogController::class, 'index'])->name('ar.blog');
Route::get('/ar/blog/details/{slug}', [\App\Http\Controllers\Ar\BlogController::class, 'details'])->name('ar.blog.details');
Route::get('/ar/news', [\App\Http\Controllers\Ar\NewsController::class, 'index'])->name('ar.news');
Route::get('/ar/news/details/{slug}', [\App\Http\Controllers\Ar\NewsController::class, 'details'])->name('ar.news.details');
Route::get('/ar/job-opening/details/{slug}', [\App\Http\Controllers\Ar\JobOpeningController::class, 'details'])->name('ar.job-opening.details');

Route::post('/ar/product/get-brand', [\App\Http\Controllers\Ar\ProductController::class, 'getBrandByProductId'])->name('ar.product.get-brand');

Route::get('/ar/brand/details/{slug}', [\App\Http\Controllers\Ar\BrandController::class, 'details'])->name('ar.brand.details');
Route::get('/ar/product/details/{slug}', [\App\Http\Controllers\Ar\ProductController::class, 'details'])->name('ar.product.details');

Route::post('/ar/product/getcatalogue', [\App\Http\Controllers\Ar\ProductController::class, 'getcatalogue'])->name('ar.product.getcatalogue');
Route::post('/ar/support/getwarrantycard', [\App\Http\Controllers\Ar\SupportController::class, 'getwarrantycard'])->name('ar.support.getwarrantycard');

Route::get('/ar/about-us/zafco-overview', [\App\Http\Controllers\Ar\AboutUsController::class, 'details'])->name('ar.about-us.overview');
Route::get('/ar/about-us/vision-mission', [\App\Http\Controllers\Ar\AboutUsController::class, 'mission'])->name('ar.about-us.vision-mission');
Route::get('/ar/about-us/life-at-zafco', [\App\Http\Controllers\Ar\AboutUsController::class, 'life'])->name('ar.about-us.life-at-zafco');

Route::get('/ar/contact', [\App\Http\Controllers\Ar\SupportController::class, 'bcenquiry'])->name('ar.contact');
Route::post('/ar/contact-us', [\App\Http\Controllers\Ar\ContactUsController::class, 'update'])->name('ar.contact-us');
Route::post('/ar/subscribe', [\App\Http\Controllers\Ar\SubscribeController::class, 'update'])->name('ar.subscribe');


Route::get('/ar/support/catalogue', [\App\Http\Controllers\Ar\SupportController::class, 'catalogue'])->name('ar.support.catalogue');
Route::get('/ar/support/technicalinfo', [\App\Http\Controllers\Ar\SupportController::class, 'technicalinfo'])->name('ar.support.technicalinfo');
Route::get('/ar/support/warranty-center', [\App\Http\Controllers\Ar\SupportController::class, 'warrantycenter'])->name('ar.support.warranty-center');
Route::get('/ar/support/b2b-enquiry]', [\App\Http\Controllers\Ar\SupportController::class, 'bbenquiry'])->name('ar.support.b2b-enquiry');
Route::get('/ar/support/b2c-enquiry]', [\App\Http\Controllers\Ar\SupportController::class, 'bcenquiry'])->name('ar.support.b2c-enquiry');
Route::get('/ar/support/contact-us', [\App\Http\Controllers\Ar\SupportController::class, 'bcenquiry'])->name('ar.support.contact');



Route::get('/events', [\App\Http\Controllers\EventController::class, 'index'])->name('event');
Route::get('/eventsar', [\App\Http\Controllers\EventController::class, 'indexar'])->name('eventar');


// -------------------------------------------------------------------------------------------------------------------

Route::get('/rs', [\App\Http\Controllers\Rs\HomeController::class,'index'])->name('/rs');
Route::get('/rs/brand/details/{slug}', [\App\Http\Controllers\Rs\BrandController::class, 'details'])->name('rs.brand.details');
Route::get('/rs/blog', [\App\Http\Controllers\Rs\BlogController::class, 'index'])->name('rs.blog');
Route::get('/rs/blog/details/{slug}', [\App\Http\Controllers\Rs\BlogController::class, 'details'])->name('rs.blog.details');
Route::get('/rs/about-us/zafco-overview', [\App\Http\Controllers\Rs\AboutUsController::class, 'details'])->name('rs.about-us.overview');
Route::get('/rs/about-us/vision-mission', [\App\Http\Controllers\Rs\AboutUsController::class, 'mission'])->name('rs.about-us.vision-mission');
Route::get('/rs/about-us/life-at-zafco', [\App\Http\Controllers\Rs\AboutUsController::class, 'life'])->name('rs.about-us.life-at-zafco');
Route::get('/rs/eventsrs', [\App\Http\Controllers\EventController::class, 'indexrs'])->name('eventrs');
// Route::get('/rs/eventsrs', [\App\Http\Controllers\EventController::class, 'detailsrs'])->name('detailsrs');
route::get('/eventrs/details/{slug}/{id}', [\App\Http\Controllers\EventController::class, 'detailsrs'])->name('eventrs.details');
Route::get('/rs/about-us/life-at-zafco', [\App\Http\Controllers\Rs\AboutUsController::class, 'life'])->name('rs.about-us.life-at-zafco');
Route::post('/rs/product/get-brand', [\App\Http\Controllers\Rs\ProductController::class, 'getBrandByProductId'])->name('rs.product.get-brand');
Route::get('/rs/product/details/{slug}', [\App\Http\Controllers\Rs\ProductController::class, 'details'])->name('rs.product.details');
Route::get('/rs/support/catalogue', [\App\Http\Controllers\Rs\SupportController::class, 'catalogue'])->name('rs.support.catalogue');
Route::get('/rs/support/technicalinfo', [\App\Http\Controllers\Rs\SupportController::class, 'technicalinfo'])->name('rs.support.technicalinfo');
Route::get('/rs/support/warranty-center', [\App\Http\Controllers\Rs\SupportController::class, 'warrantycenter'])->name('rs.support.warranty-center');
Route::get('/rs/support/b2b-enquiry]', [\App\Http\Controllers\Rs\SupportController::class, 'bbenquiry'])->name('rs.support.b2b-enquiry');
Route::get('/rs/support/b2c-enquiry]', [\App\Http\Controllers\Rs\SupportController::class, 'bcenquiry'])->name('rs.support.b2c-enquiry');
Route::get('/rs/support/contact-us', [\App\Http\Controllers\Rs\SupportController::class, 'bcenquiry'])->name('rs.support.contact');
Route::get('/rs/news', [\App\Http\Controllers\rs\NewsController::class, 'index'])->name('rs.news');
Route::get('/rs/news/details/{slug}', [\App\Http\Controllers\Rs\NewsController::class, 'details'])->name('rs.news.details');
Route::get('/rs/job-opening/details/{slug}', [\App\Http\Controllers\Rs\JobOpeningController::class, 'details'])->name('rs.job-opening.details');
Route::post('/rs/product/getcatalogue', [\App\Http\Controllers\Rs\ProductController::class, 'getcatalogue'])->name('rs.product.getcatalogue');





Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::post('/admin/ckeditor/upload', [CkeditorController::class, 'upload'])->name('admin.ckeditor.upload');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::get('/admin/home-banner', [HomeBannerController::class, 'index'])->name('admin.home-banner');
    Route::get('/admin/home-banner/create', [HomeBannerController::class, 'create'])->name('admin.home-banner.create');
    Route::post('/admin/home-banner/store', [HomeBannerController::class, 'store'])->name('admin.home-banner.store');
    Route::post('/admin/home-banner/show', [HomeBannerController::class, 'store'])->name('admin.home-banner.show');
    Route::get('/admin/home-banner/edit/{id}', [HomeBannerController::class, 'edit'])->name('admin.home-banner.edit');
    Route::post('/admin/home-banner/update/{id}', [HomeBannerController::class, 'update'])->name('admin.home-banner.update');
    Route::get('/admin/home-banner/destroy/{id}', [HomeBannerController::class, 'destroy'])->name('admin.home-banner.destroy');
    



    Route::get('/admin/wallpaper', [WallpaperController::class, 'index'])->name('admin.wallpaper');
    Route::get('/admin/wallpaper/create', [WallpaperController::class, 'create'])->name('admin.wallpaper.create');
    Route::post('/admin/wallpaper/store', [WallpaperController::class, 'store'])->name('admin.wallpaper.store');
    Route::post('/admin/wallpaper/show', [WallpaperController::class, 'store'])->name('admin.wallpaper.show');
    Route::get('/admin/wallpaper/edit/{id}', [WallpaperController::class, 'edit'])->name('admin.wallpaper.edit');
    Route::put('/admin/wallpaper/update/{id}', [WallpaperController::class, 'update'])->name('admin.wallpaper.update');
    Route::delete('/admin/wallpaper/destroy/{id}', [WallpaperController::class, 'destroy'])->name('admin.wallpaper.destroy');




    
    Route::get('/admin/country', [CountryController::class, 'index'])->name('admin.country');
    Route::get('/admin/country/create', [CountryController::class, 'create'])->name('admin.country.create');
    Route::post('/admin/country/store', [CountryController::class, 'store'])->name('admin.country.store');
    Route::post('/admin/country/show', [CountryController::class, 'store'])->name('admin.country.show');
    Route::get('/admin/country/edit/{id}', [CountryController::class, 'edit'])->name('admin.country.edit');
    Route::post('/admin/country/update/{id}', [CountryController::class, 'update'])->name('admin.country.update');
    Route::get('/admin/country/destroy/{id}', [CountryController::class, 'destroy'])->name('admin.country.destroy');
    
    
    Route::get('/admin/brand', [BrandController::class, 'index'])->name('admin.brand');
    Route::get('/admin/brand/create', [BrandController::class, 'create'])->name('admin.brand.create');
    Route::post('/admin/brand/store', [BrandController::class, 'store'])->name('admin.brand.store');
    Route::post('/admin/brand/show', [BrandController::class, 'store'])->name('admin.brand.show');
    Route::get('/admin/brand/edit/{id}', [BrandController::class, 'edit'])->name('admin.brand.edit');
    Route::post('/admin/brand/update/{id}', [BrandController::class, 'update'])->name('admin.brand.update');
    Route::get('/admin/brand/destroy/{id}', [BrandController::class, 'destroy'])->name('admin.brand.destroy');

    Route::get('/admin/brand-faq', [BrandFaqController::class, 'index'])->name('admin.brand-faq');
    Route::get('/admin/brand-faq/create', [BrandFaqController::class, 'create'])->name('admin.brand-faq.create');
    Route::post('/admin/brand-faq/store', [BrandFaqController::class, 'store'])->name('admin.brand-faq.store');
    Route::post('/admin/brand-faq/show', [BrandFaqController::class, 'store'])->name('admin.brand-faq.show');
    Route::get('/admin/brand-faq/edit/{id}', [BrandFaqController::class, 'edit'])->name('admin.brand-faq.edit');
    Route::post('/admin/brand-faq/update/{id}', [BrandFaqController::class, 'update'])->name('admin.brand-faq.update');
    Route::get('/admin/brand-faq/destroy/{id}', [BrandFaqController::class, 'destroy'])->name('admin.brand-faq.destroy');


    Route::get('/admin/brand-catalogue', [BrandCatalogueController::class, 'index'])->name('admin.brand-catalogue');
    Route::get('/admin/brand-catalogue/create', [BrandCatalogueController::class, 'create'])->name('admin.brand-catalogue.create');
    Route::post('/admin/brand-catalogue/store', [BrandCatalogueController::class, 'store'])->name('admin.brand-catalogue.store');
    Route::post('/admin/brand-catalogue/show', [BrandCatalogueController::class, 'store'])->name('admin.brand-catalogue.show');
    Route::get('/admin/brand-catalogue/edit/{id}', [BrandCatalogueController::class, 'edit'])->name('admin.brand-catalogue.edit');
    Route::post('/admin/brand-catalogue/update/{id}', [BrandCatalogueController::class, 'update'])->name('admin.brand-catalogue.update');
    Route::get('/admin/brand-catalogue/destroy/{id}', [BrandCatalogueController::class, 'destroy'])->name('admin.brand-catalogue.destroy');

    Route::get('/admin/brand-catalogue-download', [BrandCatalogueController::class, 'down'])->name('admin.brand-catalogue-download');
    Route::get('/admin/brand-catalogue-download-destroy/{id}', [BrandCatalogueController::class, 'destroydown'])->name('admin.brand-catalogue-download.down');

    Route::get('/admin/blog', [BlogController::class, 'index'])->name('admin.blog');
    Route::get('/admin/blog/create', [BlogController::class, 'create'])->name('admin.blog.create');
    Route::post('/admin/blog/store', [BlogController::class, 'store'])->name('admin.blog.store');
    Route::post('/admin/blog/show', [BlogController::class, 'store'])->name('admin.blog.show');
    Route::get('/admin/blog/edit/{id}', [BlogController::class, 'edit'])->name('admin.blog.edit');
    Route::post('/admin/blog/update/{id}', [BlogController::class, 'update'])->name('admin.blog.update');
    Route::get('/admin/blog/destroy/{id}', [BlogController::class, 'destroy'])->name('admin.blog.destroy');



    Route::get('/admin/testimonial', [TestimonialController::class, 'index'])->name('admin.testimonial');
    Route::get('/admin/testimonial/create', [TestimonialController::class, 'create'])->name('admin.testimonial.create');
    Route::post('/admin/testimonial/store', [TestimonialController::class, 'store'])->name('admin.testimonial.store');
    Route::post('/admin/testimonial/show', [TestimonialController::class, 'store'])->name('admin.testimonial.show');
    Route::get('/admin/testimonial/edit/{id}', [TestimonialController::class, 'edit'])->name('admin.testimonial.edit');
    Route::post('/admin/testimonial/update/{id}', [TestimonialController::class, 'update'])->name('admin.testimonial.update');
    Route::get('/admin/testimonial/destroy/{id}', [TestimonialController::class, 'destroy'])->name('admin.testimonial.destroy');


    Route::get('/admin/event', [EventController::class, 'index'])->name('admin.event');
    Route::get('/admin/event/create', [EventController::class, 'create'])->name('admin.event.create');
    Route::post('/admin/event/store', [EventController::class, 'store'])->name('admin.event.store');
    Route::post('/admin/event/show', [EventController::class, 'store'])->name('admin.event.show');
    Route::get('/admin/event/edit/{id}', [EventController::class, 'edit'])->name('admin.event.edit');
    Route::post('/admin/event/update/{id}', [EventController::class, 'update'])->name('admin.event.update');
    Route::get('/admin/event/destroy/{id}', [EventController::class, 'destroy'])->name('admin.event.destroy');
    Route::get('/admin/event/img/{id}', [EventController::class, 'imgupload'])->name('admin.event.img');
    Route::post('/admin/event/storeimg', [EventController::class, 'storeimg'])->name('admin.event.img.store');
    Route::get('/admin/event/destroyimg/{id}', [EventController::class, 'destroyimg'])->name('admin.event.destroyimg');




    Route::get('/admin/eventar', [EventarController::class, 'index'])->name('admin.eventar');
    Route::get('/admin/eventar/create', [EventarController::class, 'create'])->name('admin.eventar.create');
    Route::post('/admin/eventar/store', [EventarController::class, 'store'])->name('admin.eventar.store');
    Route::post('/admin/eventar/show', [EventarController::class, 'store'])->name('admin.eventar.show');
    Route::get('/admin/eventar/edit/{id}', [EventarController::class, 'edit'])->name('admin.eventar.edit');
    Route::post('/admin/eventar/update/{id}', [EventarController::class, 'update'])->name('admin.eventar.update');
    Route::get('/admin/eventar/destroy/{id}', [EventarController::class, 'destroy'])->name('admin.eventar.destroy');
    Route::get('/admin/eventar/img/{id}', [EventarController::class, 'imgupload'])->name('admin.eventar.img');
    Route::post('/admin/eventar/storeimg', [EventarController::class, 'storeimg'])->name('admin.eventar.img.store');
    Route::get('/admin/eventar/destroyimg/{id}', [EventarController::class, 'destroyimg'])->name('admin.eventar.destroyimg');


    

    Route::get('/admin/news', [NewsController::class, 'index'])->name('admin.news');
    Route::get('/admin/news/create', [NewsController::class, 'create'])->name('admin.news.create');
    Route::post('/admin/news/store', [NewsController::class, 'store'])->name('admin.news.store');
    Route::post('/admin/news/show', [NewsController::class, 'store'])->name('admin.news.show');
    Route::get('/admin/news/edit/{id}', [NewsController::class, 'edit'])->name('admin.news.edit');
    Route::post('/admin/news/update/{id}', [NewsController::class, 'update'])->name('admin.news.update');
    Route::get('/admin/news/destroy/{id}', [NewsController::class, 'destroy'])->name('admin.news.destroy');
            
            
    Route::get('/admin/product', [ProductController::class, 'index'])->name('admin.product');
    Route::get('/admin/product/create', [ProductController::class, 'create'])->name('admin.product.create');
    Route::post('/admin/product/store', [ProductController::class, 'store'])->name('admin.product.store');
    Route::post('/admin/product/show', [ProductController::class, 'store'])->name('admin.product.show');
    Route::get('/admin/product/edit/{id}', [ProductController::class, 'edit'])->name('admin.product.edit');
    Route::post('/admin/product/update/{id}', [ProductController::class, 'update'])->name('admin.product.update');
    Route::get('/admin/product/destroy/{id}', [ProductController::class, 'destroy'])->name('admin.product.destroy');
            
                
    Route::get('/admin/milestone', [MilestoneController::class, 'index'])->name('admin.milestone');
    Route::get('/admin/milestone/create', [MilestoneController::class, 'create'])->name('admin.milestone.create');
    Route::post('/admin/milestone/store', [MilestoneController::class, 'store'])->name('admin.milestone.store');
    Route::post('/admin/milestone/show', [MilestoneController::class, 'store'])->name('admin.milestone.show');
    Route::get('/admin/milestone/edit/{id}', [MilestoneController::class, 'edit'])->name('admin.milestone.edit');
    Route::post('/admin/milestone/update/{id}', [MilestoneController::class, 'update'])->name('admin.milestone.update');
    Route::get('/admin/milestone/destroy/{id}', [MilestoneController::class, 'destroy'])->name('admin.milestone.destroy');
                    
    Route::get('/admin/textblock', [TextBlockController::class, 'index'])->name('admin.textblock');
    Route::get('/admin/textblock/create', [TextBlockController::class, 'create'])->name('admin.textblock.create');
    Route::post('/admin/textblock/store', [TextBlockController::class, 'store'])->name('admin.textblock.store');
    Route::get('/admin/textblock/edit/{id}', [TextBlockController::class, 'edit'])->name('admin.textblock.edit');
    Route::post('/admin/textblock/update/{id}', [TextBlockController::class, 'update'])->name('admin.textblock.update');




    Route::get('/admin/addprivacy', [TextBlockController::class, 'addprivacy'])->name('admin.addprivacy');
    Route::post('/admin/privacy/store/{id}', [TextBlockController::class, 'privacystore'])->name('admin.privacy.store');


    

    Route::get('/admin/aboutus', [AboutusController::class, 'index'])->name('admin.aboutus');
    Route::post('/admin/aboutus/store/{id}', [AboutusController::class, 'store'])->name('admin.aboutus.store');
    
    Route::get('/admin/mission', [MissionController::class, 'index'])->name('admin.mission');
    Route::post('/admin/mission/store/{id}', [MissionController::class, 'store'])->name('admin.mission.store');

    Route::get('/admin/value', [ValueController::class, 'index'])->name('admin.value');
    Route::get('/admin/value/create', [ValueController::class, 'create'])->name('admin.value.create');
    Route::post('/admin/value/store', [ValueController::class, 'store'])->name('admin.value.store');
    Route::post('/admin/value/show', [ValueController::class, 'store'])->name('admin.value.show');
    Route::get('/admin/value/edit/{id}', [ValueController::class, 'edit'])->name('admin.value.edit');
    Route::post('/admin/value/update/{id}', [ValueController::class, 'update'])->name('admin.value.update');
    Route::get('/admin/value/destroy/{id}', [ValueController::class, 'destroy'])->name('admin.value.destroy');
    
    Route::get('/admin/product-our-brand', [ProductOurBrandController::class, 'index'])->name('admin.product-our-brand');
    Route::get('/admin/product-our-brand/create', [ProductOurBrandController::class, 'create'])->name('admin.product-our-brand.create');
    Route::post('/admin/product-our-brand/store', [ProductOurBrandController::class, 'store'])->name('admin.product-our-brand.store');
    Route::get('/admin/product-our-brand/edit/{id}', [ProductOurBrandController::class, 'edit'])->name('admin.product-our-brand.edit');
    Route::post('/admin/product-our-brand/update/{id}', [ProductOurBrandController::class, 'update'])->name('admin.product-our-brand.update');
    Route::get('/admin/product-our-brand/destroy/{id}', [ProductOurBrandController::class, 'destroy'])->name('admin.product-our-brand.destroy');
    
   
    Route::get('/admin/product-partner-brand', [ProductPartnerBrandController::class, 'index'])->name('admin.product-partner-brand');
    Route::get('/admin/product-partner-brand/create', [ProductPartnerBrandController::class, 'create'])->name('admin.product-partner-brand.create');
    Route::post('/admin/product-partner-brand/store', [ProductPartnerBrandController::class, 'store'])->name('admin.product-partner-brand.store');
    Route::get('/admin/product-partner-brand/edit/{id}', [ProductPartnerBrandController::class, 'edit'])->name('admin.product-partner-brand.edit');
    Route::post('/admin/product-partner-brand/update/{id}', [ProductPartnerBrandController::class, 'update'])->name('admin.product-partner-brand.update');
    Route::get('/admin/product-partner-brand/destroy/{id}', [ProductPartnerBrandController::class, 'destroy'])->name('admin.product-partner-brand.destroy');


    Route::get('/admin/job-opening', [JobOpeningController::class, 'index'])->name('admin.job-opening');
    Route::get('/admin/job-opening/create', [JobOpeningController::class, 'create'])->name('admin.job-opening.create');
    Route::post('/admin/job-opening/store', [JobOpeningController::class, 'store'])->name('admin.job-opening.store');
    Route::get('/admin/job-opening/edit/{id}', [JobOpeningController::class, 'edit'])->name('admin.job-opening.edit');
    Route::post('/admin/job-opening/update/{id}', [JobOpeningController::class, 'update'])->name('admin.job-opening.update');
    Route::get('/admin/job-opening/destroy/{id}', [JobOpeningController::class, 'destroy'])->name('admin.job-opening.destroy');
    Route::get('/admin/job-applications', [JobOpeningController::class, 'application'])->name('admin.job-applications');
    Route::get('/admin/job-opening/download/{id}', [JobOpeningController::class, 'download'])->name('admin.job-opening.download');
            
        
    Route::get('/admin/brand-product-catalogue', [BrandProductCatalogueController::class, 'index'])->name('admin.brand-product-catalogue');
    Route::get('/admin/brand-product-catalogue/create', [BrandProductCatalogueController::class, 'create'])->name('admin.brand-product-catalogue.create');
    Route::post('/admin/brand-product-catalogue/store', [BrandProductCatalogueController::class, 'store'])->name('admin.brand-product-catalogue.store');
    Route::get('/admin/brand-product-catalogue/edit/{id}', [BrandProductCatalogueController::class, 'edit'])->name('admin.brand-product-catalogue.edit');
    // Route::post('/admin/brand-product-catalogue/update/{id}', [BrandProductCatalogueController::class, 'update'])->name('admin.brand-product-catalogue.update');
    Route::put('/admin/brand-product-catalogue/update/{id}', [BrandProductCatalogueController::class, 'update'])->name('admin.brand-product-catalogue.update');
    Route::get('/admin/brand-product-catalogue/destroy/{id}', [BrandProductCatalogueController::class, 'destroy'])->name('admin.brand-product-catalogue.destroy');

// Route::get('/admin/brand-product-catalogue', [BrandProductCatalogueController::class, 'index'])
//     ->name('admin.brand-product-catalogue.index');

// Route::get('/admin/brand-product-catalogue/create', [BrandProductCatalogueController::class, 'create'])
//     ->name('admin.brand-product-catalogue.create');

// Route::post('/admin/brand-product-catalogue/store', [BrandProductCatalogueController::class, 'store'])
//     ->name('admin.brand-product-catalogue.store');

// Route::get('/admin/brand-product-catalogue/edit/{id}', [BrandProductCatalogueController::class, 'edit'])
//     ->name('admin.brand-product-catalogue.edit');

// Route::get('/admin/brand-product-catalogue/destroy/{id}', [BrandProductCatalogueController::class, 'destroy'])
//     ->name('admin.brand-product-catalogue.destroy');
    
    
    
    Route::get('/admin/brand-product-warranty-card', [BrandProductWarrantyCardController::class, 'index'])->name('admin.brand-product-warranty-card');
    Route::get('/admin/brand-product-warranty-card/create', [BrandProductWarrantyCardController::class, 'create'])->name('admin.brand-product-warranty-card.create');
    Route::post('/admin/brand-product-warranty-card/store', [BrandProductWarrantyCardController::class, 'store'])->name('admin.brand-product-warranty-card.store');
    Route::get('/admin/brand-product-warranty-card/edit/{id}', [BrandProductWarrantyCardController::class, 'edit'])->name('admin.brand-product-warranty-card.edit');
    Route::post('/admin/brand-product-warranty-card/update/{id}', [BrandProductWarrantyCardController::class, 'update'])->name('admin.brand-product-warranty-card.update');
    Route::get('/admin/brand-product-warranty-card/destroy/{id}', [BrandProductWarrantyCardController::class, 'destroy'])->name('admin.brand-product-warranty-card.destroy');
    
    
    Route::get('/admin/contact-us', [\App\Http\Controllers\Admin\ContactUsController::class, 'index'])->name('admin.contact-us');
    Route::get('/admin/contact-us/destroy/{id}', [\App\Http\Controllers\Admin\ContactUsController::class, 'destroy'])->name('admin.contact-us.destroy');
    Route::get('/admin/contact-us/view/{id}', [\App\Http\Controllers\Admin\ContactUsController::class, 'view'])->name('admin.contact-us.view');


    Route::get('/admin/banner_button', [BannerButtonController::class, 'index'])->name('admin.banner_button.index');
    Route::get('/admin/banner_button/create', [BannerButtonController::class, 'create'])->name('admin.banner_button.create');
    Route::post('/admin/banner_button/store', [BannerButtonController::class, 'store'])->name('admin.banner_button.store');
    Route::get('/admin/banner_button/{id}/edit', [BannerButtonController::class, 'edit'])->name('admin.banner_button.edit');
    Route::put('/admin/banner_button/{id}/update', [BannerButtonController::class, 'update'])->name('admin.banner_button.update');
    Route::delete('/admin/banner_button/{id}/destroy', [BannerButtonController::class, 'destroy'])->name('admin.banner_button.destroy');


    Route::get('/admin/sub-products', [ProductSubProductController::class, 'index'])->name('admin.sub-products.index');
    Route::get('/admin/sub-products/create', [ProductSubProductController::class, 'create'])->name('admin.sub-products.create');
    Route::post('/admin/sub-products/store', [ProductSubProductController::class, 'store'])->name('admin.sub-products.store');
    Route::get('/admin/sub-products/{id}/edit', [ProductSubProductController::class, 'edit'])->name('admin.sub-products.edit');
    Route::put('/admin/sub-products/{id}/update', [ProductSubProductController::class, 'update'])->name('admin.sub-products.update');    
    // Route::delete('/admin/sub-products/{id}/destroy', [ProductSubProductController::class, 'destroy'])->name('admin.sub-products.destroy');
    Route::delete('/admin/sub-products/{id}', [ProductSubProductController::class, 'destroy'])->name('admin.sub-products.destroy');

                    

});
                                
require __DIR__.'/auth.php';

