<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

/*
| MongoDB is schemaless: collections and fields appear when the first document
| is saved. A migration here only declares the indexes that keep lookups fast
| and enforce uniqueness.
*/
return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::connection('mongodb')->create('users', function (Blueprint $collection) {
            $collection->unique('email');
        });

        Schema::connection('mongodb')->create('accounts', function (Blueprint $collection) {
            $collection->index('user_id');
        });

        Schema::connection('mongodb')->create('categories', function (Blueprint $collection) {
            $collection->unique(['user_id', 'name']);
        });

        Schema::connection('mongodb')->create('transactions', function (Blueprint $collection) {
            $collection->unique('reference');
            $collection->index(['user_id' => 1, 'occurred_on' => -1]);
            $collection->index('account_id');
            $collection->index('to_account_id');
            $collection->index('category_id');
        });
    }

    public function down(): void
    {
        foreach (['transactions', 'categories', 'accounts', 'users'] as $collection) {
            Schema::connection('mongodb')->dropIfExists($collection);
        }
    }
};
