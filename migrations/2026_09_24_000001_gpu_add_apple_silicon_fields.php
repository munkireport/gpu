<?php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Capsule\Manager as Capsule;

class GpuAddAppleSiliconFields extends Migration
{
    private $tableName = 'gpu';

    private $integerColumns = ['hardware_raytracing', 'neural_accelerators', 'neural_engine_cores'];

    public function up()
    {
        $capsule = new Capsule();
        $schema = $capsule::schema();

        $schema->table($this->tableName, function (Blueprint $table) use ($schema) {
            if (! $schema->hasColumn($this->tableName, 'metal_family')) {
                $table->string('metal_family')->nullable();
                $table->index('metal_family');
            }
            foreach ($this->integerColumns as $column) {
                if (! $schema->hasColumn($this->tableName, $column)) {
                    $table->integer($column)->nullable();
                    $table->index($column);
                }
            }
            if (! $schema->hasColumn($this->tableName, 'max_working_set')) {
                $table->bigInteger('max_working_set')->nullable();
            }
        });
    }

    public function down()
    {
        $capsule = new Capsule();
        $schema = $capsule::schema();

        $schema->table($this->tableName, function (Blueprint $table) use ($schema) {
            foreach (array_merge(['metal_family'], $this->integerColumns) as $column) {
                if ($schema->hasColumn($this->tableName, $column)) {
                    $table->dropIndex([$column]);
                }
            }
        });

        $schema->table($this->tableName, function (Blueprint $table) use ($schema) {
            foreach (array_merge(['metal_family', 'max_working_set'], $this->integerColumns) as $column) {
                if ($schema->hasColumn($this->tableName, $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
