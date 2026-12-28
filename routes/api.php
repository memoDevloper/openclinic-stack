&lt;?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| OpenClinic Stack API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by OpenClinic\Stack\ClinicStackServiceProvider.
| The prefix and middleware come from config/openclinic.php.
|
*/

$prefix = config('openclinic.route_prefix', 'api/openclinic');
$middleware = config('openclinic.middleware', 'api');

Route::prefix($prefix)
    ->middleware($middleware)
    ->group(function () {
        Route::get('/health', function () {
            return response()->json([
                'name' => 'OpenClinic Stack',
                'status' => 'ok',
                'version' => '0.1.0-dev',
            ]);
        });
    });
