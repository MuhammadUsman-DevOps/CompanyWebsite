<?php

use App\Http\Controllers\Billing\ProductPlanController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DevlintsController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\HiringController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DevlintsController::class, 'homeView'])->name('home');
Route::get('/about-us/', [DevlintsController::class, 'aboutView'])->name('about_us');
Route::permanentRedirect('/service-detail', '/services')->name('service_detail');
Route::permanentRedirect('/talent-detail', '/dedicated-team')->name('talent_detail');
Route::get('/contact-us/', [DevlintsController::class, 'contactUsView'])->name('contact_us');
Route::get('/careers/', [DevlintsController::class, 'careerView'])->name('careers');
Route::get('/privacy-policy', [DevlintsController::class, 'privacyPolicyView'])->name('privacy_policy');
Route::get('/terms-conditions', [DevlintsController::class, 'termsConditionsView'])->name('terms_conditions');
Route::get('/products', [DevlintsController::class, 'devlintsAppsView'])->name('devlints_apps');
Route::permanentRedirect('/devlintsapps', '/products');

// Niche site (Nov 2026)
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/work', [SiteController::class, 'work'])->name('work');
Route::get('/work/uk-tree-care-platform', [SiteController::class, 'treeCare'])->name('work.tree_care');
Route::get('/preview/home-a', [SiteController::class, 'homeA'])->name('preview.home_a');
Route::get('/preview/home-c', [SiteController::class, 'homeC'])->name('preview.home_c');
Route::get('/preview/home-b', [SiteController::class, 'homeB'])->name('preview.home_b');
Route::get('/automations', [SiteController::class, 'automations'])->name('automations');
Route::get('/dedicated-team', [SiteController::class, 'dedicatedTeam'])->name('dedicated_team');
Route::get('/{slug}', [SiteController::class, 'industry'])
    ->whereIn('slug', ['field-service', 'logistics', 'commerce'])
    ->name('industry');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-pages.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');
Route::get('/sitemap-blogs.xml', [SitemapController::class, 'blogs'])->name('sitemap.blogs');

// Legacy service pages (pre Nov 2026): 301 to the niche site. Names kept so old route() calls still resolve.
Route::permanentRedirect('/services/web-app-development', '/services')->name('web_app_development');
Route::permanentRedirect('/services/mobile-app-development', '/services')->name('mobile_app_development');
Route::permanentRedirect('/services/blockchain-development', '/services')->name('blockchain_development');
Route::permanentRedirect('/services/ui-ux-development', '/services')->name('ui_ux_development');
Route::permanentRedirect('/services/ecommerce-development', '/commerce')->name('ecommerce_development');
Route::permanentRedirect('/services/wordpress-development', '/services')->name('wordpress_development');
Route::permanentRedirect('/services/digital-marketing', '/services')->name('digital_marketing');
Route::permanentRedirect('/services/quality-assurance', '/services')->name('quality_assurance');
Route::permanentRedirect('/services/full-stack-development', '/services')->name('full_stack_development');
Route::permanentRedirect('/services/ai-development', '/services#ai')->name('ai_development');
Route::permanentRedirect('/services/game-development', '/services')->name('game_development');
Route::permanentRedirect('/services/android-ios-app-development', '/services')->name('app_development');


// Legacy hire pages: 301 to the single dedicated-team page.
Route::permanentRedirect('/hire/hire-web-app-developers', '/dedicated-team')->name('hire_web_app_developers');
Route::permanentRedirect('/hire/hire-mobile-app-developers', '/dedicated-team')->name('hire_mobile_app_developers');
Route::permanentRedirect('/hire/hire-block-chain-developers', '/dedicated-team')->name('hire_block_chain_developers');
Route::permanentRedirect('/hire/hire-ui-ux-developers', '/dedicated-team')->name('hire_ui_ux_developers');
Route::permanentRedirect('/hire/hire-ecommerce-developers', '/dedicated-team')->name('hire_ecommerce_developers');
Route::permanentRedirect('/hire/hire-wordpress-developers', '/dedicated-team')->name('hire_wordpress_developers');
Route::permanentRedirect('/hire/hire-digital-marketers', '/dedicated-team')->name('hire_digital_marketers');
Route::permanentRedirect('/hire/hire-quality-assurance', '/dedicated-team')->name('hire_quality_assurance');
Route::permanentRedirect('/hire/hire-full-stack-developers', '/dedicated-team')->name('hire_full_stack_developers');
Route::permanentRedirect('/hire/hire-ai-developers', '/dedicated-team')->name('hire_ai_developers');


Route::post('/contact', [ContactController::class, 'send']);

Route::get('/case-study/{slug}', [CaseStudyController::class, 'caseStudyView'])->name('case_study_detail');
Route::permanentRedirect('/case-studies', '/work')->name('all_case_studies');

Route::get('/blog/{slug}', [BlogController::class, 'blogDetailView'])->name('blog_detail');
Route::get('/blogs', [BlogController::class, 'allBlogView'])->name('all_blogs');

Route::get('/internal/docs', [DocumentationController::class, 'index'])->name('api_documentation');
