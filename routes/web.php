<?php

use App\Http\Controllers\GreetingController;
use App\Http\Controllers\WelcomeController;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class,'index']);

Route::get('/sqltest', function () {
    echo "<b>1. Using raw SQL</b>";
    $rawUsers=DB::select('select * from users');
    echo '<br>';
    foreach ($rawUsers as $user){
        echo $user->id.' '.$user->name.' '.$user->email.'<br>';
    }
    echo '<br>';
    echo '2. Query builder';
    echo '<br>';
    $qryBuildUsers=DB::table('users')->select(['name','email'])->whereNotNull('email')->get();
    foreach ($qryBuildUsers as $user){
        echo $user->name.' '.$user->email.'<br>';
    }
    
    echo '<br>';
    echo '3. Eloquent ORM';
    echo '<br>';
    $students=Student::select(['name','email'])->whereNotNull('email')->get();
    foreach ($students as $user){
        echo $user->name.' '.$user->email.'<br>';
    }

    // $james=new Student();
    // $james->name="James";
    // $james->email="james@example.com";
    // $james->save();

});

Route::get('/challenge2', function () {
    $john=Student::where('email','john@example.com')->first();
    $john->status="active";
    $john->save();
    dd($john);
});

Route::get('/home', function () {
    return view('home', ['name'=>"John"]);
});

Route::get('/about', function () {
    return view('about', ['name'=>"John"]);
});

Route::get('/hello', [GreetingController::class,'index']);
