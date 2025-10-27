<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\ProfileController;
use App\Models\Announcement;
use App\Models\Brand;
use App\Models\Outlet;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $announcements = Announcement::active()->latest()->limit(3)->get();
    $brands = Brand::active()->ordered()->limit(8)->get();
    $outlets = Outlet::active()->ordered()->get();
    return view('index', compact('announcements', 'brands', 'outlets'));
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Contact form routes
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
Route::get('/contact/send', function() {
    return response()->json(['message' => 'Contact endpoint is reachable via GET', 'timestamp' => now()]);
});

// Debug route to test POST to contact
Route::post('/contact/debug', function(\Illuminate\Http\Request $request) {
    \Log::info('Debug contact route hit', $request->all());
    return response()->json([
        'success' => true,
        'message' => 'Debug endpoint working',
        'data_received' => $request->all(),
        'timestamp' => now()
    ]);
});

// Test route to check if contact functionality works  
Route::get('/test-contact', function() {
    try {
        \Log::info('Test contact route accessed - Testing SSL email configuration');
        
        // Test mail configuration with proper SSL settings
        \Mail::raw('This is a test email from Redwave contact form system using SSL/TLS configuration. If you receive this, the email system is working correctly!', function ($message) {
            $message->to('alinaail28@gmail.com')
                    ->subject('✅ Email Test SUCCESS - Redwave Contact System')
                    ->from('support@redwavemaldives.com', 'Redwave Maldives');
        });
        
        \Log::info('Email sent successfully using SSL configuration');
        return '<h2>✅ Email Test Completed!</h2><p>Email sent successfully using SSL/TLS configuration (Port 465).</p><p>Check your inbox at alinaail28@gmail.com</p><p>If you don\'t receive it, check the Laravel logs for details.</p>';
        
    } catch (\Exception $e) {
        \Log::error('Email test failed with SSL: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return '<h2>❌ Email Test Failed</h2><p><strong>Error:</strong> ' . $e->getMessage() . '</p><p>Check Laravel logs for more details.</p><p><a href="/test-contact-tls">Try TLS Configuration (Port 587)</a></p>';
    }
});

// Alternative TLS test route (Port 587)
Route::get('/test-contact-tls', function() {
    // Temporarily test with TLS settings
    config(['mail.mailers.smtp.port' => 587]);
    config(['mail.mailers.smtp.encryption' => 'tls']);
    
    try {
        \Log::info('Testing TLS email configuration (Port 587)');
        
        \Mail::raw('This is a test email using TLS configuration (Port 587). If you receive this, TLS is working!', function ($message) {
            $message->to('alinaail28@gmail.com')
                    ->subject('✅ TLS Email Test - Redwave Contact System')
                    ->from('support@redwavemaldives.com', 'Redwave Maldives');
        });
        
        \Log::info('Email sent successfully using TLS configuration');
        return '<h2>✅ TLS Email Test Completed!</h2><p>Email sent successfully using TLS configuration (Port 587).</p><p>Check your inbox at alinaail28@gmail.com</p><p><strong>Recommendation:</strong> Update .env to use TLS with port 587</p>';
        
    } catch (\Exception $e) {
        \Log::error('Email test failed with TLS: ' . $e->getMessage());
        return '<h2>❌ Both SSL and TLS Failed</h2><p><strong>TLS Error:</strong> ' . $e->getMessage() . '</p><p>Please check your email provider settings and credentials.</p>';
    }
});

// Simple contact form test page
Route::get('/contact-test', function() {
    return '
        <html>
        <head><title>Contact Form Test</title></head>
        <body>
            <h2>Simple Contact Form Test</h2>
            <form method="POST" action="/contact/send">
                <input type="hidden" name="_token" value="' . csrf_token() . '">
                <p><input type="text" name="name" placeholder="Name" required></p>
                <p><input type="email" name="email" placeholder="Email" required></p>
                <p><input type="text" name="subject" placeholder="Subject" required></p>
                <p><textarea name="comments" placeholder="Message" required></textarea></p>
                <p><button type="submit">Send</button></p>
            </form>
        </body>
        </html>
    ';
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Announcement management routes
    Route::resource('announcements', AnnouncementController::class);
    
    // Brand management routes
    Route::resource('brands', BrandController::class);
    
    // Outlet management routes
    Route::resource('outlets', OutletController::class);
    
    // User management routes
    Route::resource('users', App\Http\Controllers\UserController::class);
});

require __DIR__.'/auth.php';
