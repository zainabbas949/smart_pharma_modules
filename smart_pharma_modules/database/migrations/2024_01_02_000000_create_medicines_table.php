<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('medicines',function(Blueprint $t){
            $t->id();
            $t->string('name');
            $t->string('salt')->nullable();
            $t->double('price');
            $t->integer('stock');
            $t->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('medicines'); }
};
?>