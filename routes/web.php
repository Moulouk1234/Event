<?php

use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\BadWordController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('index');
})->name('index');
Route::get('/index', function () {
    return view('index');
})->name('index');
Route::get('/index', function () {
    return view('index');
})->name('home');
Route::get('/news-single/{id}', [EventController::class, 'show'])->name('news.single');
Route::get('category/{id}', [CategoryController::class, 'show'])->name('category.show');
Route::post('/destroyeventt/{id}', [EventController::class, 'destroyevent'])->name('destroyeventt');
Route::post('/events/{event}/like', [LikeController::class, 'like'])->name('events.like');
Route::post('/events/{event}/unlike', [LikeController::class, 'unlike'])->name('events.unlike');
Route::delete('/destroyevent/{id}', [EventController::class, 'destroyevent'])->name('destroyevent');

Route::get('/comments', function () {
    return view('admin.comments');
})->name('comments');

Route::get('/addevent', function () {
    return view('addevent');
})->name('addevent');
Route::get('/upcoming-events', [EventController::class, 'upcomingEvents'])->name('events.upcoming');
Route::get('/liked-events', [EventController::class, 'likedevents'])->name('events.liked');
Route::get('/comment-events', [EventController::class, 'commentevents'])->name('events.comments');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::post('/speaker', [SpeakerController::class, 'store'])->name('speakers.store');

Route::get('/sponsors', function () {
    return view('sponsors');
})->name('sponsors');
Route::post('/events/{id}/comments', [CommentController::class, 'store'])->name('comments.store');

Route::get('/about-us', function () {
    return view('about-us');
})->name('about-us');
Route::get('/connexion', [UserController::class, 'create'])->name('connexion');

Route::post('register', [UserController::class, 'register']);
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::post('account/update', [UserController::class, 'update'])->name('account.update');
Route::put('Admin/updateAccount/{id}', [UserController::class, 'updateUser'])->name('updateUser');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('Resetpassword');
Route::get('/forgotPassword', [PasswordResetController::class, 'showForgotPasswordForm'])->name('forgotPassword');
Route::get('edit_profil/{id}', [UserController::class, 'editProfile'])->name('edit.profile');
Route::delete('account/destroy', [UserController::class, 'destroy'])->name('account.destroy');
Route::put('/user/block/{id}', [UserController::class, 'blockUser'])->name('user.block');
Route::put('/user/unblock/{id}', [UserController::class, 'unblockUser'])->name('user.unblock');
Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
Route::get('/users/filter', [UserController::class, 'filterUsers'])->name('users.filter');
Route::get('/bad-words', [BadWordController::class, 'showAddForm'])->name('bad.words');
Route::post('/add-bad-word', [BadWordController::class, 'addBadWord'])->name('add.bad.word');
Route::delete('/delete-bad-word/{id}', [BadWordController::class, 'deleteBadWord'])->name('delete.bad.word');
Route::post('/add-comment/{eventId}', [CommentController::class, 'store'])->name('add.comment');
Route::post('/detect-bad-words-in-comment/{eventId}', [CommentController::class, 'detectBadWordsInComment'])->name('detect.bad.words.comment');

Route::get('/FAQ', function () {
    return view('FAQ');
})->name('FAQ');
Route::get('/speakers/{id}', [SpeakerController::class, 'show'])->name('single-speaker');
Route::get('/testimonial', function () {
    return view('testimonial');
})->name('testimonial');



Route::get('addevent', [EventController::class, 'create'])->name('event.create');

Route::post('/events/store', [EventController::class, 'store'])->name('event.store');
Route::get('/eventsusers', [EventController::class, 'indexusers'])->name('users.events.news');
Route::get('/mynews', [EventController::class, 'mynews'])->name('users.events.mynews');
Route::get('/myevents/approved', [EventController::class, 'approvedEvents'])->name('events.approved');
Route::get('/myevents/not-approved', [EventController::class, 'notApprovedEvents'])->name('events.notApproved');
Route::get('/eventlikedcomment', [EventController::class, 'likedcomment'])->name('admin.events.likecomment');

Route::get('news/category/{name}', [CategoryController::class, 'showCategory'])->name('news.category');
Route::get('/event/{eventId}/pricing', [TicketController::class, 'showEventPricing'])->name('users.tickets.pricing');



Route::get('/news-single', function () {
    return view('news-single');
})->name('news-single');
Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('/events/edit/{id}', [EventController::class, 'update'])->name('updateevent');
Route::put('/ticket/edit/{id}', [TicketController::class, 'updateTicket'])->name('editticket');
Route::put('/speaker/edit/{id}', [SpeakerController::class, 'updatespeaker'])->name('updatespeaker');

Route::delete('/destroyticket/{id}', [TicketController::class, 'destroyticket'])->name('destroyticket');
Route::delete('/destroy/{id}', [EventController::class, 'destroy'])->name('destroy');
Route::delete('/destroySpeaker/{id}', [SpeakerController::class, 'destroySpeaker'])->name('destroySpeaker');

Route::post('/ticket/{ticketId}/add-to-cart', [PanierController::class, 'addToCart'])->name('ticket.addToCart');
Route::get('/ticket/{ticketId}/check-availability', [PanierController::class, 'checkAvailability']);

Route::get('/cart', [PanierController::class, 'showCart'])->name('cart.index');
Route::post('/checkout', [PanierController::class, 'checkout'])->name('cart.checkout');

// Show the contact form
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');

// Handle the contact form submission
Route::post('/contact', [ContactController::class, 'submitForm'])->name('contact.submit');

///////////////////////Admin
Route::get('/profile', [AdminController::class, 'show'])->name('profile.show');
Route::put('/profile/{id}', [AdminController::class, 'update'])->name('profile.update');
Route::post('/profile/change-password', [AdminController::class, 'changePassword'])->name('profile.change-password');
Route::post('/admin/add', [AdminController::class, 'addAdmin'])->name('admin.add');

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');
Route::get('/admins', [AdminController::class, 'listadmin'])->name('admin.listadmin');
Route::get('/admin/profile', [AdminController::class, 'showProfile'])->name('admin.profile');
Route::get('/settingsevents', [EventController::class, 'index'])->name('settingsevents');
Route::get('/event/{idevent}/speakers', [SpeakerController::class, 'showSpeakers'])->name('admin.speakers');
Route::get('/event/{id}/available-tickets', [SpeakerController::class, 'getAvailableTickets'])->name('event.available-tickets');
Route::delete('/speakers/{id}', [SpeakerController::class, 'destroy'])->name('speakers.destroy');

Route::delete( '/settingsevents', [EventController::class, 'destroy'])->name('settingsevents');
Route::get('/upcommingevents/admin', [EventController::class, 'upcomingEventsAdmin'])->name('upcomingEventsAdmin');
Route::post('/categories/add', [CategoryController::class, 'addCategory'])->name('categories.add');
Route::get('/events/category/{categoryId}', [CategoryController::class, 'getEventsByCategory'])->name('events.category');
Route::get('/categories/all', [CategoryController::class, 'showall'])->name('categories.all');
Route::post('/categories/add', [CategoryController::class, 'addCategory'])->name('categories.add');
Route::put('/categories/{id}/update', [CategoryController::class, 'updateCategory'])->name('categories.update');
Route::delete('/categories/{id}/destroy', [CategoryController::class, 'destroyCategory'])->name('categories.destroy');
Route::resource('speakers', SpeakerController::class);
Route::get('listspeakers',[SpeakerController::class, 'index'])->name('speakers.index');

Route::get('/events/approved', [EventController::class, 'approved'])->name('approved');
Route::get('/events/not-approved', [EventController::class, 'notApproved'])->name('notapproved');
Route::post('/approveevent/{id}', [EventController::class, 'approve'])->name('approveevent');
Route::get('/navigation-menu', [AdminController::class, 'showNavigationMenu'])->name('navigation-menu');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/comments/{event}', [CommentController::class, 'showEventComments'])->name('comments.event');
Route::delete('/comments/{id}', [CommentController::class, 'destroy'])->name('comments.destroy');
Route::fallback(function () {
    return view('Erreur_404_page');
});
?>

