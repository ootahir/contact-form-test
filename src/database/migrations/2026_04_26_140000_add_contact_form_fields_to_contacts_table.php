<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContactFormFieldsToContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('last_name')->nullable()->after('id');
            $table->string('first_name')->nullable()->after('last_name');
            $table->string('gender')->nullable()->after('name');
            $table->string('tel1')->nullable()->after('email');
            $table->string('tel2')->nullable()->after('tel1');
            $table->string('tel3')->nullable()->after('tel2');
            $table->string('address')->nullable()->after('tel');
            $table->string('building')->nullable()->after('address');
            $table->unsignedBigInteger('category_id')->nullable()->after('building');
            $table->text('detail')->nullable()->after('category_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn([
                'last_name',
                'first_name',
                'gender',
                'tel1',
                'tel2',
                'tel3',
                'address',
                'building',
                'category_id',
                'detail',
            ]);
        });
    }
}
