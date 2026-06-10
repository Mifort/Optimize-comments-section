<?php

declare(strict_types=1);

namespace src\Component\Comment\Domain\Dto;

use src\Core\Domain\Dto\OrdersByDto;
use src\Core\Domain\Entity\BetweenEntity;

class CommentsFilterDto
{
    public function __construct(
        public ?string $component_id = null,
        public ?int $content_id = null,
        public ?int $content_category_id = null,
        public ?int $user_id = null,
        public ?int $parent_id = null,
        public ?string $site = null,
        public ?string $multiText = null,
        public ?array $ids = null,
        public ?bool $not_parent = null,
        public ?bool $is_popular = null,
        public ?bool $not_moderation = null,
        public ?bool $is_moderation = null,
        public ?bool $on_moderation = null,
        public ?bool $not_anonymous = null,
        public ?bool $is_anonymous = null,
        public ?bool $is_active = null,
        public ?bool $show_in_review = null,
        public bool $not_deleted = true,
        public ?int $limit = null,
        public ?int $offset = null,
        public ?OrdersByDto $order_by = null,
        public ?BetweenEntity $created_interval = null,
    ) {
    }
}
