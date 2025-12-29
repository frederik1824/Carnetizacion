<?php

use App\Http\Controllers\CarnetController;
use App\Models\Carnet;
use App\Models\Messenger;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

// Authenticate User
$user = User::first();
if (!$user) {
    echo "No user found. Creating one.\n";
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
    ]);
}
Auth::login($user);
echo "Logged in as: " . $user->name . "\n";

// Ensure a messenger exists
$messenger = Messenger::first();
if (!$messenger) {
    $messenger = Messenger::create(['name' => 'Test Messenger', 'active' => true]);
}

// Create a carnet to duplicate
$cedula = '999-9999999-9';
// Clean up previous test
Carnet::where('recipient_cedula', $cedula)->delete();

echo "Creating initial carnet...\n";
try {
    $carnet = Carnet::create([
        'recipient_name' => 'Original',
        'recipient_cedula' => $cedula,
        'tracking_code' => 'TEST001',
        'messenger_id' => $messenger->id,
        'address_full' => 'Test Address',
        'carnet_count' => 1,
        'status' => 'PENDING',
        'created_by' => $user->id, // Manual set just in case, though controller does it
    ]);
} catch (\Exception $e) {
    die("Setup failed: " . $e->getMessage() . "\n");
}

// Create Request
// We need to simulate the form data that CarnetController expects
$request = Request::create('/carnets', 'POST', [
    'recipient_name' => 'Duplicate',
    'recipient_cedula' => $cedula, // The duplicate!
    'recipient_phone' => '123456',
    'address_full' => 'Test Address 2',
    'carnet_count' => 1,
    'messenger_id' => $messenger->id,
    'notes' => 'Testing duplicate',
]);

// Set session for errors
$session = $app['session']->driver();
$session->start();
$request->setLaravelSession($session);

echo "Testing duplicate cedula: $cedula\n";

try {
    $controller = new CarnetController();
    $response = $controller->store($request);

    // Check if response is a redirect (which implies validation failed or success)
    if ($response->isRedirection()) {
        $errors = $session->get('errors');
        if ($errors) {
            echo "Validation Errors found:\n";
            foreach ($errors->all() as $error) {
                echo "- $error\n";
            }
        } else {
            echo "Redirected but NO errors found (Success?). Location: " . $response->getTargetUrl() . "\n";
        }
    } else {
        echo "Response returned (View?): " . get_class($response) . "\n";
    }

} catch (\Exception $e) {
    echo "Exception Caught: " . $e->getMessage() . "\n";
    echo "Class: " . get_class($e) . "\n";
}
