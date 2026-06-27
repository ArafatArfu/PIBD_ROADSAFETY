<?php

use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])
    ->name('home');

Route::view('/about', 'public.placeholder', [
    'title' => 'About PI-BD',
    'description' => 'Learn about Progress through Innovation Society.',
])->name('about');

Route::view('/programs', 'public.placeholder', [
    'title' => 'Our Programs',
    'description' => 'Explore the education and development programs of PI-BD.',
])->name('programs.index');

Route::view('/projects', 'public.placeholder', [
    'title' => 'Our Projects',
    'description' => 'Explore the projects implemented by PI-BD.',
])->name('projects.index');

Route::get(
    '/road-safety',
    [PublicPageController::class, 'roadSafety']
)->name('road-safety');

Route::view('/news-events', 'public.placeholder', [
    'title' => 'News and Events',
    'description' => 'Recent activities, news and events from PI-BD.',
])->name('news.index');

Route::view('/gallery', 'public.placeholder', [
    'title' => 'Gallery',
    'description' => 'Photos and highlights from our activities.',
])->name('gallery.index');

Route::view('/contact', 'public.placeholder', [
    'title' => 'Contact Us',
    'description' => 'Contact Progress through Innovation Society.',
])->name('contact');

Route::view('/download-certificate', 'public.placeholder', [
    'title' => 'Download Certificate',
    'description' => 'Verify your mobile number and download available certificates.',
])->name('certificates.download');

Route::view('/verify-certificate', 'public.placeholder', [
    'title' => 'Verify Certificate',
    'description' => 'Verify the authenticity of a PI-BD certificate.',
])->name('certificates.verify');

require __DIR__.'/volunteer.php';
require __DIR__.'/admin.php';