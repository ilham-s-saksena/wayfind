<?php

use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\FloorController;
use App\Http\Controllers\Admin\InternshipApplicationReviewController;
use App\Http\Controllers\Admin\InternshipCertificateController;
use App\Http\Controllers\Admin\InternshipCmsController;
use App\Http\Controllers\Admin\InternshipDivisionController;
use App\Http\Controllers\Admin\InternshipDocumentController;
use App\Http\Controllers\Admin\InternshipParticipantController;
use App\Http\Controllers\Admin\Landing\GalleryController as LandingGalleryController;
use App\Http\Controllers\Admin\Landing\HeroController as LandingHeroController;
use App\Http\Controllers\Admin\Landing\NewsController as LandingNewsController;
use App\Http\Controllers\Admin\Landing\ProgramController as LandingProgramController;
use App\Http\Controllers\Admin\Landing\ScheduleController as LandingScheduleController;
use App\Http\Controllers\Admin\Landing\SectionController as LandingSectionController;
use App\Http\Controllers\Admin\Landing\SettingController as LandingSettingController;
use App\Http\Controllers\Admin\LandingCmsController;
use App\Http\Controllers\Admin\PlaceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InternshipApplicationController;
use App\Http\Controllers\InternshipCertificateDownloadController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\InternshipTrackingController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::get('/map', [MapController::class, 'index'])->name('map');
Route::get('/floors/{floor}/navigation', [MapController::class, 'navigation'])->name('floors.navigation');

Route::get('/magang', [InternshipController::class, 'index'])->name('internship.index');
Route::get('/magang/pendaftaran/berhasil', [InternshipApplicationController::class, 'success'])->name('internship.apply.success');
Route::get('/sertifikat/{certificate}/unduh', [InternshipCertificateDownloadController::class, 'download'])
    ->name('internship.certificate.download');
Route::get('/sertifikat/{certificate}/pratinjau', [InternshipCertificateDownloadController::class, 'preview'])
    ->name('internship.certificate.preview');

Route::get('/magang/{slug}/daftar', [InternshipApplicationController::class, 'create'])->name('internship.apply');
Route::post('/magang/{slug}/daftar', [InternshipApplicationController::class, 'store'])
    ->middleware('throttle:6,10')
    ->name('internship.apply.store');
Route::get('/magang/lacak/{token}', [InternshipTrackingController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('internship.track');

Route::get('/magang/{slug}', [InternshipController::class, 'show'])->name('internship.show');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/buildings', [BuildingController::class, 'index'])->name('buildings.index');
        Route::get('/buildings/create', [BuildingController::class, 'create'])->name('buildings.create');
        Route::post('/buildings', [BuildingController::class, 'store'])->name('buildings.store');
        Route::get('/buildings/{building}', [BuildingController::class, 'show'])->name('buildings.show');
        Route::get('/buildings/{building}/edit', [BuildingController::class, 'edit'])->name('buildings.edit');
        Route::put('/buildings/{building}', [BuildingController::class, 'update'])->name('buildings.update');
        Route::delete('/buildings/{building}', [BuildingController::class, 'destroy'])->name('buildings.destroy');
        Route::post('/buildings/{building}/toggle', [BuildingController::class, 'toggleStatus'])->name('buildings.toggle');

        Route::get('/buildings/{building}/floors', [FloorController::class, 'index'])->name('buildings.floors.index');
        Route::get('/buildings/{building}/floors/create', [FloorController::class, 'create'])->name('buildings.floors.create');
        Route::post('/buildings/{building}/floors', [FloorController::class, 'store'])->name('buildings.floors.store');
        Route::get('/buildings/{building}/floors/{floor}/edit', [FloorController::class, 'edit'])->name('buildings.floors.edit');
        Route::get('/buildings/{building}/floors/{floor}/editor', [FloorController::class, 'editor'])->name('buildings.floors.editor');
        Route::put('/buildings/{building}/floors/{floor}', [FloorController::class, 'update'])->name('buildings.floors.update');
        Route::put('/buildings/{building}/floors/{floor}/editor', [FloorController::class, 'saveMapData'])->name('buildings.floors.saveMapData');
        Route::delete('/buildings/{building}/floors/{floor}', [FloorController::class, 'destroy'])->name('buildings.floors.destroy');

        Route::prefix('internship')->name('internship.')->group(function () {
            Route::get('/', [InternshipCmsController::class, 'dashboard'])->name('index');
            Route::get('/applications', [InternshipCmsController::class, 'applications'])->name('applications');
            Route::get('/applications/{application}', [InternshipCmsController::class, 'application'])->name('applications.show');
            Route::patch('/applications/{application}/status', [InternshipApplicationReviewController::class, 'updateStatus'])->name('applications.status');
            Route::patch('/applications/{application}/notes', [InternshipApplicationReviewController::class, 'updateNotes'])->name('applications.notes');
            Route::delete('/applications/{application}', [InternshipApplicationReviewController::class, 'destroy'])->name('applications.destroy');

            Route::get('/documents/{document}', [InternshipDocumentController::class, 'show'])->name('documents.download');
            Route::get('/documents/{document}/preview', [InternshipDocumentController::class, 'preview'])->name('documents.preview');

            Route::get('/divisions', [InternshipCmsController::class, 'divisions'])->name('divisions');
            Route::post('/divisions', [InternshipDivisionController::class, 'store'])->name('divisions.store');
            Route::put('/divisions/{division}', [InternshipDivisionController::class, 'update'])->name('divisions.update');
            Route::patch('/divisions/{division}/toggle', [InternshipDivisionController::class, 'toggle'])->name('divisions.toggle');
            Route::post('/divisions/reorder', [InternshipDivisionController::class, 'reorder'])->name('divisions.reorder');
            Route::delete('/divisions/{division}', [InternshipDivisionController::class, 'destroy'])->name('divisions.destroy');

            Route::get('/participants', [InternshipCmsController::class, 'participants'])->name('participants');
            Route::post('/participants/{participant}/certificate', [InternshipCertificateController::class, 'store'])->name('participants.certificate.store');
            Route::post('/participants/{participant}/certificate/send', [InternshipCertificateController::class, 'send'])->name('participants.certificate.send');
            Route::delete('/participants/{participant}/certificate', [InternshipCertificateController::class, 'destroy'])->name('participants.certificate.destroy');
            Route::get('/certificates/{certificate}/preview', [InternshipCertificateDownloadController::class, 'preview'])->name('certificates.preview');
            Route::get('/certificates/{certificate}/download', [InternshipCertificateDownloadController::class, 'download'])->name('certificates.download');
            Route::put('/participants/{participant}', [InternshipParticipantController::class, 'update'])->name('participants.update');
            Route::delete('/participants/{participant}', [InternshipParticipantController::class, 'destroy'])->name('participants.destroy');

            Route::get('/settings', [InternshipCmsController::class, 'settings'])->name('settings');
        });

        Route::get('/floors/{floor}/places', [PlaceController::class, 'index'])->name('floors.places.index');
        Route::get('/floors/{floor}/places/create', [PlaceController::class, 'create'])->name('floors.places.create');
        Route::post('/floors/{floor}/places', [PlaceController::class, 'store'])->name('floors.places.store');
        Route::get('/floors/{floor}/places/{place}/edit', [PlaceController::class, 'edit'])->name('floors.places.edit');
        Route::put('/floors/{floor}/places/{place}', [PlaceController::class, 'update'])->name('floors.places.update');
        Route::delete('/floors/{floor}/places/{place}', [PlaceController::class, 'destroy'])->name('floors.places.destroy');

        Route::prefix('landing')->name('landing.')->group(function () {
            Route::get('/', [LandingCmsController::class, 'index'])->name('index');
            Route::get('/hero', [LandingCmsController::class, 'hero'])->name('hero');
            Route::get('/news', [LandingCmsController::class, 'news'])->name('news');
            Route::get('/programs', [LandingCmsController::class, 'programs'])->name('programs');
            Route::get('/schedule', [LandingCmsController::class, 'schedule'])->name('schedule');
            Route::get('/gallery', [LandingCmsController::class, 'gallery'])->name('gallery');
            Route::get('/live', [LandingCmsController::class, 'live'])->name('live');
            Route::get('/profile', [LandingCmsController::class, 'profile'])->name('profile');
            Route::get('/settings', [LandingCmsController::class, 'settings'])->name('settings');

            Route::post('/hero', [LandingHeroController::class, 'store'])->name('hero.store');
            Route::put('/hero/{slide}', [LandingHeroController::class, 'update'])->name('hero.update');
            Route::delete('/hero/{slide}', [LandingHeroController::class, 'destroy'])->name('hero.destroy');
            Route::post('/hero/{slide}/toggle', [LandingHeroController::class, 'toggle'])->name('hero.toggle');

            Route::post('/news', [LandingNewsController::class, 'store'])->name('news.store');
            Route::put('/news/{news}', [LandingNewsController::class, 'update'])->name('news.update');
            Route::delete('/news/{news}', [LandingNewsController::class, 'destroy'])->name('news.destroy');
            Route::post('/news/{news}/toggle', [LandingNewsController::class, 'toggle'])->name('news.toggle');
            Route::post('/news/reorder', [LandingNewsController::class, 'reorder'])->name('news.reorder');

            Route::post('/programs', [LandingProgramController::class, 'store'])->name('programs.store');
            Route::put('/programs/{program}', [LandingProgramController::class, 'update'])->name('programs.update');
            Route::delete('/programs/{program}', [LandingProgramController::class, 'destroy'])->name('programs.destroy');
            Route::post('/programs/{program}/toggle', [LandingProgramController::class, 'toggle'])->name('programs.toggle');
            Route::post('/programs/reorder', [LandingProgramController::class, 'reorder'])->name('programs.reorder');

            Route::post('/gallery', [LandingGalleryController::class, 'store'])->name('gallery.store');
            Route::put('/gallery/{item}', [LandingGalleryController::class, 'update'])->name('gallery.update');
            Route::delete('/gallery/{item}', [LandingGalleryController::class, 'destroy'])->name('gallery.destroy');
            Route::post('/gallery/{item}/toggle', [LandingGalleryController::class, 'toggle'])->name('gallery.toggle');
            Route::post('/gallery/reorder', [LandingGalleryController::class, 'reorder'])->name('gallery.reorder');

            Route::post('/schedule/days', [LandingScheduleController::class, 'storeDay'])->name('schedule.days.store');
            Route::put('/schedule/days/{day}', [LandingScheduleController::class, 'updateDay'])->name('schedule.days.update');
            Route::delete('/schedule/days/{day}', [LandingScheduleController::class, 'destroyDay'])->name('schedule.days.destroy');
            Route::post('/schedule/days/{day}/items', [LandingScheduleController::class, 'storeItem'])->name('schedule.items.store');
            Route::put('/schedule/items/{item}', [LandingScheduleController::class, 'updateItem'])->name('schedule.items.update');
            Route::delete('/schedule/items/{item}', [LandingScheduleController::class, 'destroyItem'])->name('schedule.items.destroy');
            Route::post('/schedule/days/{day}/reorder', [LandingScheduleController::class, 'reorderItems'])->name('schedule.items.reorder');

            Route::put('/sections/{section}', [LandingSectionController::class, 'update'])->name('sections.update');

            Route::put('/settings', [LandingSettingController::class, 'update'])->name('settings.update');
            Route::post('/settings/navigation', [LandingSettingController::class, 'storeNavigation'])->name('settings.navigation.store');
            Route::put('/settings/navigation/{item}', [LandingSettingController::class, 'updateNavigation'])->name('settings.navigation.update');
            Route::delete('/settings/navigation/{item}', [LandingSettingController::class, 'destroyNavigation'])->name('settings.navigation.destroy');
            Route::post('/settings/social', [LandingSettingController::class, 'storeSocial'])->name('settings.social.store');
            Route::put('/settings/social/{social}', [LandingSettingController::class, 'updateSocial'])->name('settings.social.update');
            Route::delete('/settings/social/{social}', [LandingSettingController::class, 'destroySocial'])->name('settings.social.destroy');
            Route::post('/profile/facts', [LandingSettingController::class, 'storeFact'])->name('profile.facts.store');
            Route::put('/profile/facts/{fact}', [LandingSettingController::class, 'updateFact'])->name('profile.facts.update');
            Route::delete('/profile/facts/{fact}', [LandingSettingController::class, 'destroyFact'])->name('profile.facts.destroy');
        });
    });
});

require __DIR__.'/auth.php';
