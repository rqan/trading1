<?php

namespace App\Filament\DataTables;

use App\Filament\Resources\CastingResource;
use App\Filament\Resources\ClubResource;
use App\Filament\Resources\CommentResource;
use App\Filament\Resources\InviteCodeResource;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\ReportResource;
use App\Filament\Resources\TradeResource;
use App\Filament\Resources\UserResource;
use App\Models\Casting;
use App\Models\Club;
use App\Models\Comment;
use App\Models\InviteCode;
use App\Models\Post;
use App\Models\Report;
use App\Models\Trade;
use App\Models\User;
use App\Services\StatsService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AdminDataTableRegistry
{
    /**
     * Get the configuration for a given admin DataTable resource key.
     *
     * @return array{
     *     model: class-string<Model>,
     *     resource: class-string,
     *     defaultOrder: array{0: int, 1: string},
     *     columns: array<int, array<string, mixed>>,
     *     searchable: array<int, string>,
     *     query: callable(): Builder,
     *     formatRow: callable(Model): array<string, mixed>,
     *     actions?: array<string, callable(Model): string>
     * }|null
     */
    public static function get(string $resourceKey): ?array
    {
        return match ($resourceKey) {
            'users' => self::usersConfig(),
            'castings' => self::castingsConfig(),
            'clubs' => self::clubsConfig(),
            'comments' => self::commentsConfig(),
            'invite-codes' => self::inviteCodesConfig(),
            'posts' => self::postsConfig(),
            'reports' => self::reportsConfig(),
            'trades' => self::tradesConfig(),
            default => null,
        };
    }

    /**
     * Get column definitions formatted for DataTables.net frontend initialization.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function frontendColumns(string $resourceKey): array
    {
        $config = self::get($resourceKey);
        if (! $config) {
            return [];
        }

        return $config['columns'];
    }

    /**
     * @return array<string, mixed>
     */
    private static function usersConfig(): array
    {
        return [
            'model' => User::class,
            'resource' => UserResource::class,
            'defaultOrder' => [1, 'asc'],
            'searchable' => ['name', 'email', 'platform_role'],
            'query' => fn (): Builder => User::query(),
            'columns' => [
                ['data' => 'name', 'title' => 'Name', 'orderable' => true, 'searchable' => true],
                ['data' => 'email', 'title' => 'Email', 'orderable' => true, 'searchable' => true],
                ['data' => 'platform_role_badge', 'name' => 'platform_role', 'title' => 'Role', 'orderable' => true, 'searchable' => true, 'type' => 'html'],
                ['data' => 'trust_score_badge', 'name' => 'trust_score', 'title' => 'Trust Score', 'orderable' => true, 'searchable' => false, 'type' => 'html'],
                ['data' => 'is_banned_badge', 'name' => 'is_banned', 'title' => 'Banned', 'orderable' => true, 'searchable' => false, 'type' => 'html'],
                ['data' => 'created_at', 'title' => 'Created At', 'orderable' => true, 'searchable' => false],
            ],
            'formatRow' => function (User $record): array {
                $roleColors = [
                    'superadmin' => 'danger',
                    'moderator' => 'warning',
                    'member' => 'success',
                ];

                $actions = [
                    [
                        'type' => 'link',
                        'label' => 'Edit',
                        'url' => UserResource::getUrl('edit', ['record' => $record]),
                        'variant' => 'primary',
                    ],
                ];

                if (! $record->is_banned) {
                    $actions[] = [
                        'type' => 'action',
                        'action' => 'ban',
                        'label' => 'Ban',
                        'confirm' => "Ban user {$record->name}?",
                        'variant' => 'danger',
                    ];
                } else {
                    $actions[] = [
                        'type' => 'action',
                        'action' => 'unban',
                        'label' => 'Unban',
                        'confirm' => "Unban user {$record->name}?",
                        'variant' => 'success',
                    ];
                }

                return [
                    'id' => $record->id,
                    'name' => $record->name,
                    'email' => $record->email,
                    'platform_role_badge' => self::badge(
                        ucfirst((string) $record->platform_role),
                        $roleColors[$record->platform_role] ?? 'gray'
                    ),
                    'trust_score_badge' => self::badge(
                        (string) $record->trust_score,
                        $record->trust_score < 60 ? 'danger' : 'success'
                    ),
                    'is_banned_badge' => self::booleanBadge((bool) $record->is_banned),
                    'created_at' => $record->created_at?->format('d M Y H:i') ?? '-',
                    '_actions' => $actions,
                ];
            },
            'actions' => [
                'ban' => function (User $record): string {
                    $record->forceFill(['is_banned' => true])->save();

                    return "User {$record->name} telah di-ban.";
                },
                'unban' => function (User $record): string {
                    $record->forceFill(['is_banned' => false])->save();

                    return "User {$record->name} telah di-unban.";
                },
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function castingsConfig(): array
    {
        return [
            'model' => Casting::class,
            'resource' => CastingResource::class,
            'defaultOrder' => [2, 'asc'],
            'searchable' => ['name', 'series', 'rarity_tier'],
            'query' => fn (): Builder => Casting::query(),
            'columns' => [
                ['data' => 'image_html', 'name' => 'image_url', 'title' => 'Gambar', 'orderable' => false, 'searchable' => false, 'type' => 'html'],
                ['data' => 'name', 'title' => 'Name', 'orderable' => true, 'searchable' => true],
                ['data' => 'series', 'title' => 'Series', 'orderable' => true, 'searchable' => true],
                ['data' => 'year', 'title' => 'Year', 'orderable' => true, 'searchable' => false],
                ['data' => 'rarity_label', 'name' => 'rarity_tier', 'title' => 'Rarity Tier', 'orderable' => true, 'searchable' => true],
                ['data' => 'base_value_formatted', 'name' => 'base_value', 'title' => 'Base Value', 'orderable' => true, 'searchable' => false],
                ['data' => 'demand_badge', 'name' => 'demand', 'title' => 'Demand', 'orderable' => true, 'searchable' => false, 'type' => 'html'],
                ['data' => 'trend_badge', 'name' => 'cached_trend_7d', 'title' => 'Tren 7H', 'orderable' => true, 'searchable' => false, 'type' => 'html'],
            ],
            'formatRow' => function (Casting $record): array {
                $imageSrc = $record->imageFullUrl();
                $imageHtml = $imageSrc
                    ? '<img src="'.e($imageSrc).'" alt="'.e($record->name).'" class="h-9 w-9 rounded-full object-cover border border-gray-200 dark:border-gray-700" />'
                    : '<span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 text-xs text-gray-400">-</span>';

                $grade = Casting::demandToGrade($record->demand);
                $gradeColor = match ($grade) {
                    'SS' => 'danger',
                    'S' => 'warning',
                    'A' => 'success',
                    'B' => 'info',
                    default => 'gray',
                };

                $trend = (float) ($record->cached_trend_7d ?? 0);
                $trendColor = $trend > 0 ? 'success' : ($trend < 0 ? 'danger' : 'gray');

                return [
                    'id' => $record->id,
                    'image_html' => $imageHtml,
                    'name' => $record->name,
                    'series' => $record->series ?? '-',
                    'year' => $record->year ?? '-',
                    'rarity_label' => Casting::rarityTierLabel($record->rarity_tier) ?? '-',
                    'base_value_formatted' => number_format((float) $record->base_value, 0, ',', '.'),
                    'demand_badge' => self::badge($grade, $gradeColor),
                    'trend_badge' => self::badge(($trend > 0 ? '+' : '').$trend.'%', $trendColor),
                    '_actions' => [
                        [
                            'type' => 'link',
                            'label' => 'Edit',
                            'url' => CastingResource::getUrl('edit', ['record' => $record]),
                            'variant' => 'primary',
                        ],
                        [
                            'type' => 'action',
                            'action' => 'snapshot',
                            'label' => 'Snapshot',
                            'variant' => 'gray',
                        ],
                    ],
                ];
            },
            'actions' => [
                'snapshot' => function (Casting $record): string {
                    $record->snapshots()->updateOrCreate(
                        ['recorded_on' => now()->format('Y-m-d')],
                        ['value' => $record->base_value, 'demand' => $record->demand]
                    );
                    app(StatsService::class)->updateCastingStats($record);

                    return "Snapshot untuk {$record->name} berhasil dicatat.";
                },
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function clubsConfig(): array
    {
        return [
            'model' => Club::class,
            'resource' => ClubResource::class,
            'defaultOrder' => [1, 'asc'],
            'searchable' => ['name', 'founder.name'],
            'query' => fn (): Builder => Club::query()->with('founder:id,name')->withCount('members'),
            'columns' => [
                ['data' => 'name', 'title' => 'Name', 'orderable' => true, 'searchable' => true],
                ['data' => 'founder_name', 'name' => 'founder_id', 'title' => 'Founder', 'orderable' => false, 'searchable' => true],
                ['data' => 'members_count', 'title' => 'Anggota', 'orderable' => true, 'searchable' => false],
                ['data' => 'is_private_badge', 'name' => 'is_private', 'title' => 'Privat', 'orderable' => true, 'searchable' => false, 'type' => 'html'],
                ['data' => 'created_at', 'title' => 'Created At', 'orderable' => true, 'searchable' => false],
            ],
            'formatRow' => function (Club $record): array {
                return [
                    'id' => $record->id,
                    'name' => $record->name,
                    'founder_name' => $record->founder?->name ?? '-',
                    'members_count' => $record->members_count ?? 0,
                    'is_private_badge' => self::booleanBadge((bool) $record->is_private),
                    'created_at' => $record->created_at?->format('d M Y H:i') ?? '-',
                    '_actions' => [
                        [
                            'type' => 'livewire',
                            'method' => 'mountTableAction',
                            'actionName' => 'edit',
                            'label' => 'Edit',
                            'variant' => 'primary',
                        ],
                        [
                            'type' => 'action',
                            'action' => 'delete',
                            'label' => 'Delete',
                            'confirm' => "Hapus club {$record->name}?",
                            'variant' => 'danger',
                        ],
                    ],
                ];
            },
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function commentsConfig(): array
    {
        return [
            'model' => Comment::class,
            'resource' => CommentResource::class,
            'defaultOrder' => [5, 'desc'],
            'searchable' => ['content', 'user.name'],
            'query' => fn (): Builder => Comment::query()->with('user:id,name'),
            'columns' => [
                ['data' => 'id', 'title' => 'ID', 'orderable' => true, 'searchable' => false],
                ['data' => 'author_name', 'name' => 'user_id', 'title' => 'Penulis', 'orderable' => false, 'searchable' => true],
                ['data' => 'post_id', 'title' => 'Post', 'orderable' => true, 'searchable' => false],
                ['data' => 'content_excerpt', 'name' => 'content', 'title' => 'Komentar', 'orderable' => false, 'searchable' => true],
                ['data' => 'created_at', 'title' => 'Waktu', 'orderable' => true, 'searchable' => false],
            ],
            'formatRow' => function (Comment $record): array {
                return [
                    'id' => $record->id,
                    'author_name' => $record->user?->name ?? '-',
                    'post_id' => $record->post_id,
                    'content_excerpt' => str($record->content)->limit(100)->toString(),
                    'created_at' => $record->created_at?->format('d M Y H:i') ?? '-',
                    '_actions' => [
                        [
                            'type' => 'action',
                            'action' => 'delete',
                            'label' => 'Hapus',
                            'confirm' => 'Hapus komentar ini?',
                            'variant' => 'danger',
                        ],
                    ],
                ];
            },
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function inviteCodesConfig(): array
    {
        return [
            'model' => InviteCode::class,
            'resource' => InviteCodeResource::class,
            'defaultOrder' => [1, 'asc'],
            'searchable' => ['code'],
            'query' => fn (): Builder => InviteCode::query(),
            'columns' => [
                ['data' => 'code', 'title' => 'Code', 'orderable' => true, 'searchable' => true],
                ['data' => 'used_by', 'title' => 'Used By (User ID)', 'orderable' => true, 'searchable' => false],
                ['data' => 'used_at', 'title' => 'Used At', 'orderable' => true, 'searchable' => false],
                ['data' => 'created_at', 'title' => 'Created At', 'orderable' => true, 'searchable' => false],
            ],
            'formatRow' => function (InviteCode $record): array {
                return [
                    'id' => $record->id,
                    'code' => $record->code,
                    'used_by' => $record->used_by ?? '-',
                    'used_at' => $record->used_at?->format('d M Y H:i') ?? '-',
                    'created_at' => $record->created_at?->format('d M Y H:i') ?? '-',
                    '_actions' => [
                        [
                            'type' => 'link',
                            'label' => 'Edit',
                            'url' => InviteCodeResource::getUrl('edit', ['record' => $record]),
                            'variant' => 'primary',
                        ],
                    ],
                ];
            },
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function postsConfig(): array
    {
        return [
            'model' => Post::class,
            'resource' => PostResource::class,
            'defaultOrder' => [6, 'desc'],
            'searchable' => ['content', 'user.name'],
            'query' => fn (): Builder => Post::query()->with('user:id,name')->withCount('comments'),
            'columns' => [
                ['data' => 'id', 'title' => 'ID', 'orderable' => true, 'searchable' => false],
                ['data' => 'author_name', 'name' => 'user_id', 'title' => 'Penulis', 'orderable' => false, 'searchable' => true],
                ['data' => 'content_excerpt', 'name' => 'content', 'title' => 'Konten', 'orderable' => false, 'searchable' => true],
                ['data' => 'has_image_badge', 'name' => 'image', 'title' => 'Gambar', 'orderable' => false, 'searchable' => false, 'type' => 'html'],
                ['data' => 'comments_count', 'title' => 'Komentar', 'orderable' => true, 'searchable' => false],
                ['data' => 'created_at', 'title' => 'Dibuat', 'orderable' => true, 'searchable' => false],
            ],
            'formatRow' => function (Post $record): array {
                return [
                    'id' => $record->id,
                    'author_name' => $record->user?->name ?? '-',
                    'content_excerpt' => str($record->content)->limit(80)->toString(),
                    'has_image_badge' => self::booleanBadge((bool) $record->image),
                    'comments_count' => $record->comments_count ?? 0,
                    'created_at' => $record->created_at?->format('d M Y H:i') ?? '-',
                    '_actions' => [
                        [
                            'type' => 'link',
                            'label' => 'View',
                            'url' => PostResource::getUrl('view', ['record' => $record]),
                            'variant' => 'gray',
                        ],
                        [
                            'type' => 'action',
                            'action' => 'delete',
                            'label' => 'Hapus',
                            'confirm' => 'Hapus post ini?',
                            'variant' => 'danger',
                        ],
                    ],
                ];
            },
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function reportsConfig(): array
    {
        return [
            'model' => Report::class,
            'resource' => ReportResource::class,
            'defaultOrder' => [5, 'desc'],
            'searchable' => ['reason', 'status'],
            'query' => fn (): Builder => Report::query()->with(['user:id,name', 'reportedUser:id,name']),
            'columns' => [
                ['data' => 'reporter_name', 'name' => 'user_id', 'title' => 'Reporter', 'orderable' => true, 'searchable' => false],
                ['data' => 'reported_name', 'name' => 'reported_user_id', 'title' => 'Reported User', 'orderable' => true, 'searchable' => false],
                ['data' => 'reason', 'title' => 'Reason', 'orderable' => false, 'searchable' => true],
                ['data' => 'status_badge', 'name' => 'status', 'title' => 'Status', 'orderable' => true, 'searchable' => true, 'type' => 'html'],
                ['data' => 'created_at', 'title' => 'Created At', 'orderable' => true, 'searchable' => false],
            ],
            'formatRow' => function (Report $record): array {
                $statusColor = match ($record->status) {
                    'pending' => 'warning',
                    'reviewed' => 'info',
                    'resolved' => 'success',
                    'dismissed' => 'danger',
                    default => 'gray',
                };

                return [
                    'id' => $record->id,
                    'reporter_name' => $record->user?->name ?? '-',
                    'reported_name' => $record->reportedUser?->name ?? '-',
                    'reason' => $record->reason,
                    'status_badge' => self::badge(ucfirst((string) $record->status), $statusColor),
                    'created_at' => $record->created_at?->format('d M Y H:i') ?? '-',
                    '_actions' => [
                        [
                            'type' => 'link',
                            'label' => 'Edit',
                            'url' => ReportResource::getUrl('edit', ['record' => $record]),
                            'variant' => 'primary',
                        ],
                    ],
                ];
            },
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function tradesConfig(): array
    {
        return [
            'model' => Trade::class,
            'resource' => TradeResource::class,
            'defaultOrder' => [1, 'desc'],
            'searchable' => ['status', 'initiator.name', 'receiver.name'],
            'query' => fn (): Builder => Trade::query()->with(['initiator:id,name', 'receiver:id,name'])->withCount('items'),
            'columns' => [
                ['data' => 'id', 'title' => 'ID', 'orderable' => true, 'searchable' => false],
                ['data' => 'initiator_name', 'name' => 'initiator_id', 'title' => 'Initiator', 'orderable' => true, 'searchable' => true],
                ['data' => 'receiver_name', 'name' => 'receiver_id', 'title' => 'Receiver', 'orderable' => true, 'searchable' => true],
                ['data' => 'status_badge', 'name' => 'status', 'title' => 'Status', 'orderable' => true, 'searchable' => true, 'type' => 'html'],
                ['data' => 'init_badge', 'name' => 'accepted_initiator', 'title' => 'Init ✓', 'orderable' => false, 'searchable' => false, 'type' => 'html'],
                ['data' => 'recv_badge', 'name' => 'accepted_receiver', 'title' => 'Recv ✓', 'orderable' => false, 'searchable' => false, 'type' => 'html'],
                ['data' => 'items_count', 'title' => 'Items', 'orderable' => false, 'searchable' => false],
            ],
            'formatRow' => function (Trade $record): array {
                $statusColor = match ($record->status) {
                    'proposed' => 'warning',
                    'accepted' => 'info',
                    'shipped' => 'primary',
                    'completed' => 'success',
                    'cancelled' => 'danger',
                    default => 'gray',
                };

                $actions = [
                    [
                        'type' => 'link',
                        'label' => 'View',
                        'url' => TradeResource::getUrl('view', ['record' => $record]),
                        'variant' => 'gray',
                    ],
                    [
                        'type' => 'link',
                        'label' => 'Edit',
                        'url' => TradeResource::getUrl('edit', ['record' => $record]),
                        'variant' => 'primary',
                    ],
                ];

                if (! in_array($record->status, ['completed', 'cancelled'], true)) {
                    $actions[] = [
                        'type' => 'action',
                        'action' => 'force_cancel',
                        'label' => 'Force Cancel',
                        'confirm' => "Force cancel trade #{$record->id}?",
                        'variant' => 'danger',
                    ];
                }

                return [
                    'id' => $record->id,
                    'initiator_name' => $record->initiator?->name ?? '-',
                    'receiver_name' => $record->receiver?->name ?? '-',
                    'status_badge' => self::badge(ucfirst((string) $record->status), $statusColor),
                    'init_badge' => self::booleanBadge((bool) $record->accepted_initiator),
                    'recv_badge' => self::booleanBadge((bool) $record->accepted_receiver),
                    'items_count' => $record->items_count ?? 0,
                    '_actions' => $actions,
                ];
            },
            'actions' => [
                'force_cancel' => function (Trade $record): string {
                    $record->update([
                        'status' => 'cancelled',
                        'accepted_initiator' => false,
                        'accepted_receiver' => false,
                    ]);

                    return "Trade #{$record->id} telah dibatalkan paksa.";
                },
            ],
        ];
    }

    private static function badge(string $text, string $color = 'gray'): string
    {
        $classes = match ($color) {
            'danger' => 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400',
            'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400',
            'success' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400',
            'info' => 'bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-400',
            'primary' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-400',
            default => 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-300',
        };

        return '<span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium '.$classes.'">'.e($text).'</span>';
    }

    private static function booleanBadge(bool $value): string
    {
        return $value
            ? self::badge('Yes', 'success')
            : self::badge('No', 'gray');
    }
}
