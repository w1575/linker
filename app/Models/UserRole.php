<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserRoleFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static Builder<static>|UserRole newModelQuery()
 * @method static Builder<static>|UserRole newQuery()
 * @method static Builder<static>|UserRole query()
 * @method static UserRoleFactory factory($count = null, $state = [])
 * @mixin Eloquent
 */
#[WithoutIncrementing()]
#[WithoutTimestamps()]
class UserRole extends Model
{
    use HasFactory;
}
