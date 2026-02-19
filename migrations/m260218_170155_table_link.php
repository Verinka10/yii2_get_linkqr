<?php

use yii\db\Migration;

class m260218_170155_table_link extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        
        $this->createTable('link', [
           'id'                   => $this->primaryKey(),
           'is_active'            => $this->boolean()->notNull()->defaultValue(true),
           'url'                  => $this->string()->notNull(),
           'short'                => $this->string()->notNull(),
           'created_at' => $this->timestamp()->notNull(),
           'updated_at' => $this->timestamp()->notNull(),
        ]);
        $this->createIndex('idx-link-url', 'link', 'short');

        $this->createTable('link_log', [
            'id'                  => $this->primaryKey(),
            'ip'                  => $this->string(45)->notNull(),
            'link_id'             => $this->integer()->notNull(),
            'count'               => $this->integer()->notNull(),
            'created_at' => $this->timestamp()->notNull(),
            'updated_at' => $this->timestamp()->notNull(),
        ]);
        $this->addForeignKey('fk_link_log__link_id', 'link_log', 'link_id', 'link', 'id', "CASCADE");
        $this->createIndex('idx-link-log--ip-link', 'link_log', ['ip', 'link_id'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('link_log');
        $this->dropTable('link');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260218_170155_table_link cannot be reverted.\n";

        return false;
    }
    */
}
