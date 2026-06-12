<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('fivegate:setup-db {--drop-test-collection : Hapus collection penggunas yang dibuat saat test awal}', function () {
    $database = DB::connection('mongodb')->getDatabase();
    $collections = iterator_to_array($database->listCollectionNames());

    if ($this->option('drop-test-collection') && in_array('penggunas', $collections, true)) {
        $database->dropCollection('penggunas');
        $this->info('Collection penggunas lama sudah dihapus.');
    }

    foreach (['pengguna', 'history_akses'] as $collection) {
        if (! in_array($collection, iterator_to_array($database->listCollectionNames()), true)) {
            $database->createCollection($collection);
            $this->info("Collection {$collection} dibuat.");
        }
    }

    $database->selectCollection('pengguna')->createIndex(
        ['uid' => 1],
        ['unique' => true, 'name' => 'pengguna_uid_unique']
    );

    $database->selectCollection('history_akses')->createIndex(
        ['uid' => 1],
        ['name' => 'history_akses_uid_index']
    );

    $database->selectCollection('history_akses')->createIndex(
        ['timestamp' => -1],
        ['name' => 'history_akses_timestamp_index']
    );

    $this->info('Database fivegate siap digunakan.');
})->purpose('Create MongoDB collections and indexes for Fivegate');
