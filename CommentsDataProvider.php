<?php

declare(strict_types=1);

namespace cp\modules\adm\data;

use Exception;
use src\Component\Comment\CommentApp;
use src\Component\Comment\Domain\Dto\CommentCountDto;
use src\Component\Comment\Domain\Dto\CommentsFilterDto;
use src\Core\Domain\Dto\OrderByDto;
use src\Core\Domain\Dto\OrdersByDto;
use src\Core\Domain\Entity\BetweenEntity;
use yii\data\BaseDataProvider;

class CommentsDataProvider extends BaseDataProvider
{
    public string $componentId = 'webinar';
    public ?int $contentId = null;
    public ?string $site = null;
    public ?string $search = null;
    public ?int $status = null;
    public ?int $commentType = null;
    public ?string $showInReview = null;
    public string $createdAfter = '';
    public string $createdBefore = '';
    public ?int $userId = null;
    public ?int $numberPage = null;
    public array $pagination = [
        'pageSize' => 50,
    ];

    /**
     * @return array
     * @throws Exception
     */
    protected function prepareModels(): array
    {
        $pagination = $this->getPagination();
        $pagination->setPage($this->numberPage - 1);
        $pagination->setPageSize($this->pagination['pageSize']);
        $pagination->totalCount = $this->prepareTotalCount();
        $filter = new CommentsFilterDto(
            component_id: $this->componentId,
            content_id: $this->contentId,
            site: $this->site,
            multiText: $this->search,
            not_moderation: $this->status == 2 ?: null,
            is_moderation: $this->status == 1 ?: null,
            on_moderation: $this->status == 3 ?: null,
            not_anonymous: $this->commentType == 1 ?: null,
            is_anonymous: $this->commentType == 2 ?: null,
            show_in_review: ($this->showInReview == "") ? null : (bool)$this->showInReview,
            limit: $pagination->getLimit(),
            offset: $pagination->getOffset(),
            order_by: new OrdersByDto(new OrderByDto(field: 'created_at', sort: 'DESC')),
            created_interval: ($this->createdAfter || $this->createdBefore)
                ? new BetweenEntity(
                    start: $this->createdAfter,
                    end: $this->createdBefore
                )
                : null,
        );

        return CommentApp::getComments($filter)->list ?? [];
    }

    /**
     * @param $models
     * @return array
     */
    protected function prepareKeys($models): array
    {
        return array_map(function ($model) {
            return $model->id ?? null;
        }, $models);
    }

    /**
     * @inheritDoc
     * @throws Exception
     */
    protected function prepareTotalCount(): int|array|null
    {
        return CommentApp::countComment(
            new CommentCountDto(
                component_id: $this->componentId,
                content_id: $this->contentId,
                site: $this->site,
                multiText: $this->search,
                not_moderation: $this->status == 2 ?: null,
                is_moderation: $this->status == 1 ?: null,
                on_moderation: $this->status == 3 ?: null,
                not_anonymous: $this->commentType == 1 ?: null,
                is_anonymous: $this->commentType == 2 ?: null,
                show_in_review: ($this->showInReview == "") ? null : (bool)$this->showInReview,
                order_by: new OrdersByDto(new OrderByDto(field: 'created_at', sort: 'DESC')),
                created_interval: ($this->createdAfter || $this->createdBefore)
                    ? new BetweenEntity(
                        start: $this->createdAfter,
                        end: $this->createdBefore
                    )
                    : null,
            )
        );
    }
}
