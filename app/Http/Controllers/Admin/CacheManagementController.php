<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class CacheManagementController extends Controller
{
    private function authorizeCacheClear(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user && (
                $user->hasPermission('cache.clear')
                || $user->roles()
                    ->where('slug', 'super-admin')
                    ->exists()
            ),
            403,
            'You are not authorized to manage application cache.'
        );
    }

    public function index(Request $request): View
    {
        $this->authorizeCacheClear($request);

        return view('admin.system.cache');
    }

    public function clear(Request $request): JsonResponse
    {
        $this->authorizeCacheClear($request);

        try {
            $exitCode = Artisan::call('optimize:clear');

            $output = trim(Artisan::output());

            if ($exitCode !== 0) {
                Log::error('Application cache clearing command failed.', [
                    'user_id' => $request->user()->id,
                    'exit_code' => $exitCode,
                    'output' => $output,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Cache clearing command failed. Check application logs.',
                ], 500);
            }

            Log::info('Application cache cleared successfully.', [
                'user_id' => $request->user()->id,
                'output' => $output,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Application cache cleared successfully.',
                'output' => $output,
            ]);
        } catch (Throwable $exception) {
            Log::error('Application cache clearing failed.', [
                'user_id' => $request->user()->id,
                'error' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Cache clear failed. Please check the application logs.',
            ], 500);
        }
    }
}
