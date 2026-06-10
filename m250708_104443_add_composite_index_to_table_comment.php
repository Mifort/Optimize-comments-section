<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Создание составных индексов для таблицы comment
 */
class m250708_104443_add_composite_index_to_table_comment extends Migration
{
    private const TABLE = 'comment';
    private const MAIN_COLUMN = 'component_id';

    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createIndex('inx-component_id_site-component_id-site', self::TABLE, [self::MAIN_COLUMN, 'site']);
        $this->createIndex('inx-component_id_flag_moderator-component_id-flag_moderator', self::TABLE, [self::MAIN_COLUMN, 'flag_moderator']);
        $this->createIndex('inx-component_id_show_in_review-component_id-show_in_review', self::TABLE, [self::MAIN_COLUMN, 'show_in_review']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropIndex('inx-component_id_site-component_id-site', self::TABLE);
        $this->dropIndex('inx-component_id_flag_moderator-component_id-flag_moderator', self::TABLE);
        $this->dropIndex('inx-component_id_show_in_review-component_id-show_in_review', self::TABLE);
    }
}
