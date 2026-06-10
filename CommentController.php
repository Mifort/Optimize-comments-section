<?php

declare(strict_types=1);

namespace cp\modules\adm\controllers;

use cp\modules\adm\data\CommentsDataProvider;
use cp\modules\adm\models\content\CpComment;
use cp\modules\cc\models\fm\CpFmMessage;
use Exception;
use src\Component\Comment\CommentApp;
use src\Component\Comment\Domain\Dto\CommentDto;
use src\Component\Comment\Domain\Dto\CommentFilterDto;
use src\Component\Comment\Domain\Dto\CommentsFilterDto;
use src\Component\Content\Config\ContentParams;
use src\Component\User\Config\UserBanParams;
use src\Component\User\Domain\Dto\UserBanDto;
use src\Component\User\Domain\Dto\UserBansFilterDto;
use src\Component\User\UserApp;
use src\Core\Domain\Dto\OrdersByDto;
use src\Core\Domain\Entity\BetweenEntity;
use src\Core\Exception\NotFoundException;
use Throwable;
use yii\caching\TagDependency;
use yii\data\ArrayDataProvider;

class CommentController extends BaseController
{
    /**
     * @return string
     * @throws Exception
     */
    public function actionIndex(): string
    {
        $componentId = Yii::$app->request->get('type') ?? 'webinar';
        $contentId = (int)Yii::$app->request->get('content_id') ?: null;
        $site = (string)Yii::$app->request->get('site') ?: null;
        $useId = (int)Yii::$app->user->id ?: null;
        $arDate = explode(' - ', Yii::$app->request->get('created_at') ?: null);

        $User = new User();
        $User->get($useId);

        $CpUtil = new CpUtil();
        $contentList = $CpUtil->getContentList($componentId);

        $dataProvider = new CommentsDataProvider([
            'componentId' => $componentId,
            'contentId' => $contentId,
            'site' => $site,
            'showInReview' => Yii::$app->request->get('show_in_review') ?? null,
            'userId' => $useId,
            'status' => Yii::$app->request->get('status') ?: null,
            'commentType' => Yii::$app->request->get('comment_type') ?: null,
            'search' => Yii::$app->request->get('search') ?: null,
            'numberPage' => Yii::$app->request->get('page') ?: null,
            'createdAfter' => $arDate[0] ?? '',
            'createdBefore' => isset($arDate[1]) ? $arDate[1] . ' 23:59:59' : '',
        ]);

        $User->page_size = 1000;
        $userLst = $User->search([])->getModels();
        return $this->render(
            'index',
            [
                'User' => $User,
                'userLst' => $userLst,
                'provider' => $dataProvider,
                'contentId' => $contentId,
                'site' => $site,
                'componentId' => $componentId,
                'contentList' => $contentList
            ]
        );
    }
}
