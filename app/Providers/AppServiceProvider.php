use Illuminate\Support\Facades\Gate;
use App\Models\User;

public function boot(): void
{
    Gate::define('manage-sources', function (User $user) {
        return $user->role === 'admin';
    });
} 