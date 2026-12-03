<?php

declare(strict_types=1);

namespace App\Core\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

final class MakeModuleCommand extends Command
{
    private const TYPES = ['entity', 'flow', 'aggregator', 'utility'];

    protected $signature = 'make:module
        {name : Nama modul StudlyCase, contoh: Order}
        {--type=entity : entity (CRUD + tabel) | flow | aggregator | utility}
        {--group=General : Grup modul}
        {--no-frontend : Jangan buat folder resources/js/modules/{key}}';

    protected $description = 'Scaffold modul baru di app/Modules (dan folder frontend resources/js/modules/{key}) sesuai tipe modul';

    /** Folder frontend per modul; diberi .gitkeep karena Git tidak melacak folder kosong. */
    private const FRONTEND_DIRECTORIES = ['pages', 'components'];

    public function handle(Filesystem $files): int
    {
        $type = (string) $this->option('type');

        if (! in_array($type, self::TYPES, true)) {
            $this->components->error('Tipe harus salah satu dari: '.implode(', ', self::TYPES));

            return self::FAILURE;
        }

        $studly = Str::studly((string) $this->argument('name'));
        $base = app_path("Modules/{$studly}");

        if ($files->isDirectory($base)) {
            $this->components->error("Modul [{$studly}] sudah ada di app/Modules/{$studly}.");

            return self::FAILURE;
        }

        $vars = [
            '{{Studly}}' => $studly,
            '{{key}}' => $key = Str::kebab($studly),
            '{{name}}' => Str::headline($studly),
            '{{table}}' => Str::snake(Str::pluralStudly($studly)),
            '{{group}}' => (string) $this->option('group'),
        ];

        $frontend = ! $this->option('no-frontend');
        $inertia = $frontend && $this->inertiaAvailable();

        foreach ($this->filesFor($type, $studly, $vars['{{table}}'], $inertia) as $path => $stub) {
            $files->ensureDirectoryExists(dirname("{$base}/{$path}"));
            $files->put("{$base}/{$path}", strtr($stub, $vars));
        }

        $this->components->info("Modul [{$studly}] ({$type}) dibuat di app/Modules/{$studly}");

        if ($frontend) {
            $this->scaffoldFrontend($files, $key, $type, $inertia, $vars);
        }

        $this->line('  Selanjutnya: <fg=cyan>php artisan module:sync-permissions</>'.($type === 'entity' ? ' dan <fg=cyan>php artisan migrate</>' : ''));

        return self::SUCCESS;
    }

    /** Add-on frontend (React + Inertia) terpasang: paket Inertia ada dan layout core tersedia. */
    private function inertiaAvailable(): bool
    {
        return class_exists(\Inertia\Inertia::class)
            && is_file(resource_path('js/core/layouts/authenticated-layout.tsx'));
    }

    /**
     * Folder frontend modul. Jika add-on React + Inertia terpasang, halaman Index ikut dibuat;
     * jika tidak, hanya kerangka folder (.gitkeep agar ikut Git).
     *
     * @param  array<string, string>  $vars
     */
    private function scaffoldFrontend(Filesystem $files, string $key, string $type, bool $inertia, array $vars): void
    {
        $root = resource_path("js/modules/{$key}");

        foreach (self::FRONTEND_DIRECTORIES as $directory) {
            $files->ensureDirectoryExists("{$root}/{$directory}");
        }

        $files->put("{$root}/components/.gitkeep", '');

        if ($inertia) {
            $page = $type === 'entity' ? $this->entityPageStub() : $this->plainPageStub();
            $files->put("{$root}/pages/Index.tsx", strtr($page, $vars));
        } else {
            $files->put("{$root}/pages/.gitkeep", '');
        }

        $this->line("  Frontend: resources/js/modules/{$key}/".($inertia ? ' (pages/Index.tsx, components/)' : ' (pages, components)'));
    }

    /** @return array<string, string> path relatif modul => isi stub */
    private function filesFor(string $type, string $studly, string $table, bool $inertia): array
    {
        $common = [
            'Module.php' => $this->moduleStub($type === 'entity'),
            'Routes/web.php' => $this->routesStub($type === 'entity'),
            "Http/Controllers/{$studly}Controller.php" => match (true) {
                $type === 'entity' && $inertia => $this->entityInertiaControllerStub(),
                $type === 'entity' => $this->entityControllerStub(),
                $inertia => $this->plainInertiaControllerStub(),
                default => $this->plainControllerStub(),
            },
            "Services/{$studly}Service.php" => $type === 'entity' ? $this->entityServiceStub() : $this->plainServiceStub(),
        ];

        if ($type !== 'entity') {
            return $common;
        }

        return $common + [
            "Models/{$studly}.php" => $this->modelStub(),
            "Policies/{$studly}Policy.php" => $this->policyStub(),
            "Database/Factories/{$studly}Factory.php" => $this->factoryStub(),
            "Http/Requests/Store{$studly}Request.php" => $this->requestStub(),
            'Database/Migrations/'.date('Y_m_d_His')."_create_{$table}_table.php" => $this->migrationStub(),
        ];
    }

    private function moduleStub(bool $withPolicy): string
    {
        $policies = $withPolicy ? <<<'PHP'


    public function policies(): array
    {
        return [Models\{{Studly}}::class => Policies\{{Studly}}Policy::class];
    }
PHP : '';

        return <<<PHP
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}};

use App\Core\Module\Module as BaseModule;

final class Module extends BaseModule
{
    public function key(): string
    {
        return '{{key}}';
    }

    public function name(): string
    {
        return '{{name}}';
    }

    public function group(): string
    {
        return '{{group}}';
    }

    public function navigation(): ?string
    {
        return '/{{key}}';
    }

    public function abilities(): array
    {
        return [
            'view' => 'Lihat {{name}}',
            'create' => 'Tambah {{name}}',
            'update' => 'Ubah {{name}}',
            'delete' => 'Hapus {{name}}',
        ];
    }{$policies}
}

PHP;
    }

    private function routesStub(bool $entity): string
    {
        $routes = $entity
            ? "    Route::get('/', [{{Studly}}Controller::class, 'index'])->name('index');\n    Route::post('/', [{{Studly}}Controller::class, 'store'])->name('store');"
            : "    Route::get('/', {{Studly}}Controller::class)->name('index');";

        return <<<PHP
<?php

declare(strict_types=1);

use App\Modules\{{Studly}}\Http\Controllers\{{Studly}}Controller;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('{{key}}')->name('{{key}}.')->group(function (): void {
{$routes}
});

PHP;
    }

    private function entityControllerStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Http\Controllers;

use App\Modules\{{Studly}}\Http\Requests\Store{{Studly}}Request;
use App\Modules\{{Studly}}\Models\{{Studly}};
use App\Modules\{{Studly}}\Services\{{Studly}}Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final class {{Studly}}Controller
{
    public function __construct(private readonly {{Studly}}Service $service) {}

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', {{Studly}}::class);

        return response()->json($this->service->paginate($request->query()));
    }

    public function store(Store{{Studly}}Request $request): JsonResponse
    {
        Gate::authorize('create', {{Studly}}::class);

        return response()->json($this->service->create($request->validated()), 201);
    }
}

PHP;
    }

    private function entityInertiaControllerStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Http\Controllers;

use App\Modules\{{Studly}}\Http\Requests\Store{{Studly}}Request;
use App\Modules\{{Studly}}\Models\{{Studly}};
use App\Modules\{{Studly}}\Services\{{Studly}}Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class {{Studly}}Controller
{
    public function __construct(private readonly {{Studly}}Service $service) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', {{Studly}}::class);

        return Inertia::render('{{Studly}}/Index', [
            'items' => $this->service->paginate($request->query()),
            'filters' => $request->only(['search', 'sort', 'direction', 'per_page']),
            'can' => ['create' => Gate::allows('create', {{Studly}}::class)],
        ]);
    }

    public function store(Store{{Studly}}Request $request): RedirectResponse
    {
        Gate::authorize('create', {{Studly}}::class);

        $this->service->create($request->validated());

        return back()->with('success', 'Data berhasil disimpan.');
    }
}

PHP;
    }

    private function plainInertiaControllerStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Http\Controllers;

use App\Modules\{{Studly}}\Services\{{Studly}}Service;
use Inertia\Inertia;
use Inertia\Response;

final class {{Studly}}Controller
{
    public function __construct(private readonly {{Studly}}Service $service) {}

    public function __invoke(): Response
    {
        return Inertia::render('{{Studly}}/Index', ['data' => $this->service->get()]);
    }
}

PHP;
    }

    private function entityPageStub(): string
    {
        return <<<'TSX'
import { useForm } from '@inertiajs/react';
import type { ColumnDef } from '@tanstack/react-table';
import { Field } from '@/core/components/form/field';
import { DataTable } from '@/core/components/table/data-table';
import type { Paginated } from '@/core/components/table/data-table-pagination';
import { Button } from '@/core/components/ui/button';
import { Input } from '@/core/components/ui/input';
import AuthenticatedLayout from '@/core/layouts/authenticated-layout';

type Item = { id: number; name: string; created_at: string };

type Props = {
    items: Paginated<Item>;
    filters: Record<string, string>;
    can: { create: boolean };
};

const columns: ColumnDef<Item, unknown>[] = [
    { accessorKey: 'name', header: 'Nama' },
    { accessorKey: 'created_at', header: 'Dibuat', cell: ({ row }) => new Date(row.original.created_at).toLocaleDateString('id-ID') },
];

export default function Index({ items, filters, can }: Props) {
    const form = useForm({ name: '' });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.post('/{{key}}', { preserveScroll: true, onSuccess: () => form.reset() });
    };

    return (
        <AuthenticatedLayout title="{{name}}">
            <div className="space-y-6">
                {can.create && (
                    <form onSubmit={submit} className="flex max-w-md items-end gap-3">
                        <div className="flex-1">
                            <Field label="Nama" htmlFor="name" error={form.errors.name}>
                                <Input id="name" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} />
                            </Field>
                        </div>
                        <Button type="submit" disabled={form.processing}>
                            Tambah
                        </Button>
                    </form>
                )}

                <DataTable columns={columns} data={items} filters={filters} />
            </div>
        </AuthenticatedLayout>
    );
}

TSX;
    }

    private function plainPageStub(): string
    {
        return <<<'TSX'
import AuthenticatedLayout from '@/core/layouts/authenticated-layout';

export default function Index({ data }: { data: Record<string, unknown> }) {
    return (
        <AuthenticatedLayout title="{{name}}">
            <pre className="text-sm text-muted-foreground">{JSON.stringify(data, null, 2)}</pre>
        </AuthenticatedLayout>
    );
}

TSX;
    }

    private function plainControllerStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Http\Controllers;

use App\Modules\{{Studly}}\Services\{{Studly}}Service;
use Illuminate\Http\JsonResponse;

final class {{Studly}}Controller
{
    public function __construct(private readonly {{Studly}}Service $service) {}

    public function __invoke(): JsonResponse
    {
        return response()->json($this->service->get());
    }
}

PHP;
    }

    private function entityServiceStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Services;

use App\Modules\{{Studly}}\Models\{{Studly}};
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class {{Studly}}Service
{
    /** Kolom yang boleh dipakai untuk pengurutan (whitelist). */
    private const SORTABLE = ['id', 'name', 'created_at'];

    /**
     * Query: tanpa side-effect. Filter: search, sort, direction, per_page.
     *
     * @param  array<string, mixed>  $filters
     */
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $sort = in_array($filters['sort'] ?? null, self::SORTABLE, true) ? $filters['sort'] : 'id';
        $direction = ($filters['direction'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $perPage = min(max((int) ($filters['per_page'] ?? 10), 1), 100);

        return {{Studly}}::query()
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Command: mutasi dibungkus transaksi.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): {{Studly}}
    {
        return DB::transaction(fn (): {{Studly}} => {{Studly}}::query()->create($data));
    }
}

PHP;
    }

    private function plainServiceStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Services;

final class {{Studly}}Service
{
    /** @return array<string, mixed> */
    public function get(): array
    {
        return ['module' => '{{key}}'];
    }
}

PHP;
    }

    private function modelStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Models;

use App\Modules\{{Studly}}\Database\Factories\{{Studly}}Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

final class {{Studly}} extends Model
{
    /** @use HasFactory<{{Studly}}Factory> */
    use HasFactory, SoftDeletes;

    protected $table = '{{table}}';

    protected $fillable = ['name'];

    protected static function newFactory(): {{Studly}}Factory
    {
        return {{Studly}}Factory::new();
    }
}

PHP;
    }

    private function policyStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Policies;

use App\Modules\{{Studly}}\Models\{{Studly}};
use Illuminate\Contracts\Auth\Authenticatable;

final class {{Studly}}Policy
{
    public function viewAny(Authenticatable $user): bool
    {
        return $user->can('{{key}}.view');
    }

    public function view(Authenticatable $user, {{Studly}} $model): bool
    {
        return $user->can('{{key}}.view');
    }

    public function create(Authenticatable $user): bool
    {
        return $user->can('{{key}}.create');
    }

    public function update(Authenticatable $user, {{Studly}} $model): bool
    {
        return $user->can('{{key}}.update');
    }

    public function delete(Authenticatable $user, {{Studly}} $model): bool
    {
        return $user->can('{{key}}.delete');
    }
}

PHP;
    }

    private function factoryStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Database\Factories;

use App\Modules\{{Studly}}\Models\{{Studly}};
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<{{Studly}}> */
final class {{Studly}}Factory extends Factory
{
    protected $model = {{Studly}}::class;

    public function definition(): array
    {
        return ['name' => fake()->words(2, true)];
    }
}

PHP;
    }

    private function requestStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace App\Modules\{{Studly}}\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class Store{{Studly}}Request extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi dilakukan di Controller via Policy
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:255']];
    }
}

PHP;
    }

    private function migrationStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{{table}}', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{{table}}');
    }
};

PHP;
    }
}
