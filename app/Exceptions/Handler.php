

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Inertia\Inertia;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     */
    public function report(Throwable $e): void
    {
        parent::report($e);
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        // Jika request datang dari Inertia (frontend SPA)
        if ($request->inertia()) {
            if ($this->isHttpException($e)) {
                $status = $e->getStatusCode();

                // Tangani error 404 dan 500 dengan Vue page khusus
                if (in_array($status, [404, 500])) {
                    return Inertia::render("Error/{$status}", [
                        'status' => $status,
                        'message' => $e->getMessage(),
                    ])->toResponse($request);
                }
            }

            // Tangani error umum dengan GenericError.vue
            return Inertia::render("Error/GenericError", [
                'status' => method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500,
                'message' => $e->getMessage(),
            ])->toResponse($request);
        }

        // Default Laravel (Blade error pages)
        return parent::render($request, $e);
    }
}
