<?php

return [
    'class' => 'yii\db\Connection',
    // Use Yii path aliases for portability
    'dsn' => 'sqlite:' . dirname(__DIR__) . '/database/database.sqlite',
    // Or using a Yii alias:
    // 'dsn' => 'sqlite:@app/runtime/database.sqlite',
    'charset' => 'utf8',

    // Optional: Enable foreign keys and WAL mode for better concurrency
    'on afterOpen' => function ($event) {
        $event->sender->createCommand('PRAGMA foreign_keys = ON;')->execute();
        $event->sender->createCommand('PRAGMA journal_mode = WAL;')->execute();
    },
];