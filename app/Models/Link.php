<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Traits\Timestamp;
use Database\Factories\LinkFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Throwable;

/**
 * @property string $uuid
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property string $origin Оригинальная ссылка
 * @property string $short Сокращенная ссылка
 * @property int $user_id
 * @property int $clicks_count Число перешедших людей
 * @property-read User $user
 * @method static LinkFactory factory($count = null, $state = [])
 * @method static Builder<static>|Link newModelQuery()
 * @method static Builder<static>|Link newQuery()
 * @method static Builder<static>|Link onlyTrashed()
 * @method static Builder<static>|Link query()
 * @method static Builder<static>|Link whereClicksCount($value)
 * @method static Builder<static>|Link whereCreatedAt($value)
 * @method static Builder<static>|Link whereDeletedAt($value)
 * @method static Builder<static>|Link whereOrigin($value)
 * @method static Builder<static>|Link whereShort($value)
 * @method static Builder<static>|Link whereUpdatedAt($value)
 * @method static Builder<static>|Link whereUserId($value)
 * @method static Builder<static>|Link whereUuid($value)
 * @method static Builder<static>|Link withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Link withoutTrashed()
 * @property string $id
 * @method static Builder<static>|Link whereId($value)
 * @mixin Eloquent
 */
#[Fillable(['origin'])]
#[WithoutIncrementing]
class Link extends Model
{
    /** @use HasFactory<LinkFactory> */
    use HasFactory;

    use HasUuids;
    use SoftDeletes;
    use Timestamp;

    /**
     * @throws Throwable
     */
    public static function createFor(User $user, string $origin): self
    {
        return retry(5, function () use ($user, $origin): self {
            $link = new self(['origin' => $origin]);
            $link->short = Str::random(8);
            $link->user()->associate($user);

            return $link->newQuery()->withSavepointIfNeeded(function () use ($link): self {
                $link->save();

                return $link;
            });
        }, 0, fn (Throwable $exception): bool => $exception instanceof UniqueConstraintViolationException);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function incrementClick(): void
    {
        $this->increment('clicks_count');
    }

    public function isActive(): bool
    {
        return $this->deleted_at === null;
    }
}
