<?php

namespace App\Http\Controllers\Admin;

use App\Filament\DataTables\AdminDataTableRegistry;
use App\Http\Controllers\Controller;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DataTableController extends Controller
{
    public function data(Request $request, string $resource): JsonResponse
    {
        $this->authorizeAdmin($request);

        $config = AdminDataTableRegistry::get($resource);
        abort_if($config === null, 404);

        /** @var Builder $baseQuery */
        $baseQuery = ($config['query'])();
        $recordsTotal = (clone $baseQuery)->count();

        $searchValue = trim((string) $request->input('search.value', ''));
        if ($searchValue !== '' && ! empty($config['searchable'])) {
            $baseQuery->where(function (Builder $query) use ($config, $searchValue): void {
                foreach ($config['searchable'] as $index => $column) {
                    $method = $index === 0 ? 'where' : 'orWhere';

                    if (str_contains($column, '.')) {
                        [$relation, $relColumn] = explode('.', $column, 2);
                        $relMethod = $index === 0 ? 'whereHas' : 'orWhereHas';
                        $query->{$relMethod}($relation, function (Builder $relQuery) use ($relColumn, $searchValue): void {
                            $relQuery->where($relColumn, 'like', "%{$searchValue}%");
                        });
                    } else {
                        $query->{$method}($column, 'like', "%{$searchValue}%");
                    }
                }
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();

        $sortableMap = [];
        foreach ($config['columns'] as $col) {
            if (! empty($col['orderable'])) {
                $dbCol = $col['name'] ?? $col['data'];
                $sortableMap[$col['data']] = $dbCol;
                $sortableMap[$dbCol] = $dbCol;
            }
        }

        $orderColIdx = $request->input('order.0.column');
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $ordered = false;

        if ($orderColIdx !== null) {
            $requestedCol = $request->input("columns.{$orderColIdx}.name")
                ?: $request->input("columns.{$orderColIdx}.data");

            if (is_string($requestedCol) && isset($sortableMap[$requestedCol])) {
                $baseQuery->orderBy($sortableMap[$requestedCol], $orderDir);
                $ordered = true;
            }
        }

        if (! $ordered) {
            $baseQuery->latest('id');
        }

        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);

        if ($length > 0) {
            $baseQuery->skip($start)->take(min($length, 100));
        }

        $records = $baseQuery->get()->map($config['formatRow'])->values();

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $records,
        ]);
    }

    public function action(Request $request, string $resource, string $id, string $action): JsonResponse
    {
        $this->authorizeAdmin($request);

        $config = AdminDataTableRegistry::get($resource);
        abort_if($config === null, 404);

        $modelClass = $config['model'];
        $record = $modelClass::findOrFail($id);

        if ($action === 'delete') {
            $record->delete();

            return response()->json([
                'message' => 'Data berhasil dihapus.',
            ]);
        }

        $customActions = $config['actions'] ?? [];
        abort_if(! isset($customActions[$action]), 404);

        $message = ($customActions[$action])($record);

        return response()->json([
            'message' => $message,
        ]);
    }

    public function bulkDelete(Request $request, string $resource): JsonResponse
    {
        $this->authorizeAdmin($request);

        $config = AdminDataTableRegistry::get($resource);
        abort_if($config === null, 404);

        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required'],
        ])['ids'];

        $modelClass = $config['model'];
        $deleted = $modelClass::whereIn('id', $ids)->delete();

        return response()->json([
            'message' => "{$deleted} data berhasil dihapus.",
            'deleted' => $deleted,
        ]);
    }

    private function authorizeAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user && $user->canAccessPanel(Filament::getPanel('admin')), 403);
    }
}
